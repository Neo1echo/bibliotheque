<?php

namespace App\Services;

use App\Exceptions\RegleMetierException;
use App\Models\Emprunt;
use App\Models\Sanction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Sanctions graduées (D9) : avertissement (RM9), exclusion pour retard (RM10),
 * exclusion pour perte (RM11), levée (RM13), contrôles quotidiens (F-SAN-01, F-SAN-06).
 */
class SanctionService
{
    public function __construct(
        private ParametreService $parametres,
        private NotificationService $notifications,
        private JournalService $journal,
    ) {
    }

    /** RM9 : retard léger, un seul avertissement par emprunt. */
    public function avertir(Emprunt $emprunt, int $joursRetard): Sanction
    {
        $existante = $emprunt->sanctions()->where('type', Sanction::AVERTISSEMENT)->first();
        if ($existante) {
            return $existante;
        }
        $s = new Sanction();
        $s->adherent_id = $emprunt->adherent_id;
        $s->emprunt_id = $emprunt->id;
        $s->type = Sanction::AVERTISSEMENT;
        $s->date_debut = today();
        $s->motif = "Retard de $joursRetard jour(s)";
        $s->save();

        $titre = $emprunt->exemplaire->livre->titre;
        $this->notifications->notifier($emprunt->adherent, NotificationService::RETARD,
            "Avertissement : « $titre » a $joursRetard jour(s) de retard.");
        $this->journal->enregistrer('sanction', 'sanctions', $s->id, "Avertissement, emprunt #{$emprunt->id}, $joursRetard j de retard");

        return $s;
    }

    /**
     * RM10 : exclusion pour retard grave. Une seule par emprunt (index unique emprunt_id, type).
     * Sans date de restitution, la date de fin reste vide (D16) ; à la restitution, elle est
     * fixée à date de restitution + duree_exclusion_jours.
     */
    public function exclure(Emprunt $emprunt, int $joursRetard, ?Carbon $dateRestitution = null): Sanction
    {
        $duree = $this->parametres->lire('duree_exclusion_jours');
        $s = $emprunt->sanctions()->where('type', Sanction::EXCLUSION)->first();
        $nouvelle = $s === null;
        if ($nouvelle) {
            $s = new Sanction();
            $s->adherent_id = $emprunt->adherent_id;
            $s->emprunt_id = $emprunt->id;
            $s->type = Sanction::EXCLUSION;
            $s->date_debut = today();
        }
        $s->motif = "Retard de $joursRetard jour(s)";
        if ($dateRestitution !== null && ! $s->levee) {
            $s->date_fin = Sanction::calculerDateFin($dateRestitution, $duree);
        }
        $s->save();

        $titre = $emprunt->exemplaire->livre->titre;
        $message = $s->date_fin
            ? "Exclusion jusqu’au {$s->date_fin->format('d/m/Y')} pour le retard de « $titre »."
            : "Exclusion pour le retard de « $titre » : elle durera $duree jours à compter de la restitution.";
        $this->notifications->notifier($emprunt->adherent, NotificationService::EXCLUSION, $message);
        $this->journal->enregistrer('sanction', 'sanctions', $s->id,
            ($nouvelle ? 'Exclusion créée' : 'Exclusion complétée').", emprunt #{$emprunt->id}, $joursRetard j de retard");

        return $s;
    }

    /** RM11 : exclusion pour perte, à partir de la date de déclaration. */
    public function exclurePourPerte(Emprunt $emprunt, Carbon $dateDeclaration): Sanction
    {
        $duree = $this->parametres->lire('duree_exclusion_jours');
        // Si la tâche quotidienne a déjà créé une exclusion pour retard sur cet emprunt,
        // elle est complétée (une seule exclusion par emprunt).
        $s = $emprunt->sanctions()->where('type', Sanction::EXCLUSION)->first() ?? new Sanction();
        $s->adherent_id = $emprunt->adherent_id;
        $s->emprunt_id = $emprunt->id;
        $s->type = Sanction::EXCLUSION;
        $s->date_debut ??= $dateDeclaration->copy()->startOfDay();
        $s->date_fin = Sanction::calculerDateFin($dateDeclaration, $duree);
        $s->motif = 'Perte de l’exemplaire '.$emprunt->exemplaire->code_barre;
        $s->save();

        $this->notifications->notifier($emprunt->adherent, NotificationService::EXCLUSION,
            "Exclusion jusqu’au {$s->date_fin->format('d/m/Y')} suite à la perte de « {$emprunt->exemplaire->livre->titre} ».");
        $this->journal->enregistrer('sanction', 'sanctions', $s->id, "Exclusion pour perte, emprunt #{$emprunt->id}");

        return $s;
    }

    /** RM13 : levée avec motif, date et agent. */
    public function lever(Sanction $sanction, string $motif, User $agent): Sanction
    {
        $motif = trim($motif);
        if ($motif === '') {
            throw new RegleMetierException('RM13', 'Le motif de la levée est obligatoire.');
        }
        if ($sanction->levee) {
            throw new RegleMetierException('RM13', 'Cette sanction est déjà levée.');
        }
        $sanction->levee = true;
        $sanction->levee_par = $agent->id;
        $sanction->date_levee = now();
        $sanction->motif_levee = mb_substr($motif, 0, 255);
        $sanction->save();
        $this->journal->enregistrer('levee_sanction', 'sanctions', $sanction->id, 'Motif : '.$sanction->motif_levee);

        return $sanction;
    }

    /**
     * F-SAN-01 : détection quotidienne des emprunts en retard.
     * Retard léger : avertissement. Retard grave : exclusion sans date de fin (complétée à la restitution).
     * Retourne le nombre de sanctions créées.
     */
    public function detecterRetards(): int
    {
        $seuil = $this->parametres->lire('seuil_retard_leger_jours');
        $crees = 0;
        Emprunt::enRetard()->with('exemplaire.livre', 'adherent', 'sanctions')->chunkById(200, function ($emprunts) use ($seuil, &$crees) {
            foreach ($emprunts as $e) {
                $retard = $e->joursDeRetard();
                DB::transaction(function () use ($e, $retard, $seuil, &$crees) {
                    if ($retard > $seuil) {
                        if (! $e->sanctions->contains('type', Sanction::EXCLUSION)) {
                            $this->exclure($e, $retard);
                            $crees++;
                        }
                    } elseif (! $e->sanctions->contains('type', Sanction::AVERTISSEMENT)) {
                        $this->avertir($e, $retard);
                        $crees++;
                    }
                });
            }
        });

        return $crees;
    }

    /** F-SAN-06 : notification des exclusions arrivées à leur fin (date_fin = hier). */
    public function notifierFinsExclusion(): int
    {
        $fins = Sanction::with('adherent')->where('type', Sanction::EXCLUSION)->where('levee', false)
            ->whereDate('date_fin', today()->subDay())->get();
        foreach ($fins as $s) {
            $this->notifications->notifier($s->adherent, NotificationService::FIN_EXCLUSION,
                'Votre exclusion est terminée : vous pouvez de nouveau emprunter et réserver.');
        }
        if ($fins->isNotEmpty()) {
            $this->journal->enregistrer('fin_exclusion', 'sanctions', null, $fins->count().' fin(s) d’exclusion notifiée(s)');
        }

        return $fins->count();
    }
}
