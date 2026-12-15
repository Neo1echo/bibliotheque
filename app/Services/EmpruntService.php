<?php

namespace App\Services;

use App\Exceptions\RegleMetierException;
use App\Models\Adherent;
use App\Models\Emprunt;
use App\Models\Exemplaire;
use App\Models\Reservation;
use App\Models\Sanction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Prêts, restitutions, prolongations et pertes (module Emprunts).
 * Toutes les écritures se font dans une transaction avec verrouillage de l'exemplaire (RM15, D14).
 */
class EmpruntService
{
    public function __construct(
        private ParametreService $parametres,
        private ReservationService $reservations,
        private SanctionService $sanctions,
        private JournalService $journal,
    ) {
    }

    /** RM1, RM2, RM12 : l'adhérent peut-il emprunter ? Lève une exception avec le motif sinon. */
    public function verifierEligibilite(Adherent $adherent): void
    {
        if (! $adherent->estActif()) {
            throw new RegleMetierException('RM1', 'L’adhérent n’est pas actif.');
        }
        if ($adherent->estExclu()) {
            $fin = $adherent->exclusionEnCours()?->date_fin;
            throw new RegleMetierException('RM12', 'L’adhérent est exclu'.($fin ? ' jusqu’au '.$fin->format('d/m/Y') : '').'.');
        }
        $max = $this->parametres->lire('max_emprunts');
        if ($adherent->empruntsEnCours()->count() >= $max) {
            throw new RegleMetierException('RM2', "Nombre maximum d’emprunts atteint ($max).");
        }
    }

    /** Séquence 1 (prêt au guichet) et séquence 2 (prêt issu d'une réservation). */
    public function emprunter(Adherent $adherent, Exemplaire $exemplaire, User $agent, bool $adherentPresent): Emprunt
    {
        if (! $adherentPresent) {
            throw new RegleMetierException('RM4', 'La présence de l’adhérent au guichet doit être confirmée.');
        }
        $this->verifierEligibilite($adherent);

        return DB::transaction(function () use ($adherent, $exemplaire, $agent) {
            $ex = Exemplaire::with('livre.categorie')->whereKey($exemplaire->id)->lockForUpdate()->firstOrFail();
            // Revérification dans la transaction (deux guichets en même temps)
            $this->verifierEligibilite($adherent);

            $type = 'guichet';
            $reservationHonoree = null;
            switch ($ex->statut) {
                case Exemplaire::EMPRUNTE:
                    throw new RegleMetierException('RM5', 'Cet exemplaire est déjà emprunté.');
                case Exemplaire::PERDU:
                    throw new RegleMetierException('RM5', 'Cet exemplaire est déclaré perdu.');
                case Exemplaire::RESERVE:
                    $reservationHonoree = Reservation::where('exemplaire_id', $ex->id)
                        ->where('statut', Reservation::NOTIFIEE)->lockForUpdate()->first();
                    if (! $reservationHonoree || $reservationHonoree->adherent_id !== $adherent->id) {
                        throw new RegleMetierException('RM16', 'Cet exemplaire est mis de côté pour un autre adhérent.');
                    }
                    $type = 'reservation';
                    break;
                default:
                    // Exemplaire disponible : si l'adhérent avait une réservation en attente sur ce livre, elle est honorée
                    $reservationHonoree = Reservation::actives()->where('adherent_id', $adherent->id)
                        ->where('livre_id', $ex->livre_id)->lockForUpdate()->first();
            }

            $e = new Emprunt();
            $e->adherent_id = $adherent->id;
            $e->exemplaire_id = $ex->id;
            $e->type = $type;
            $e->date_emprunt = now();
            $e->date_retour_prevue = Emprunt::calculerDateRetour(now(), $ex->livre->categorie->dureeDePret());
            $e->statut = Emprunt::EN_COURS;
            $e->nb_prolongations = 0;
            $e->pret_par = $agent->id;
            $e->save();

            $ex->statut = Exemplaire::EMPRUNTE;
            $ex->save();

            if ($reservationHonoree) {
                // Si l'adhérent prend un autre exemplaire que celui mis de côté pour lui, ce dernier est libéré
                $autre = $reservationHonoree->exemplaire_id && $reservationHonoree->exemplaire_id !== $ex->id
                    ? Exemplaire::whereKey($reservationHonoree->exemplaire_id)->lockForUpdate()->first() : null;
                $reservationHonoree->statut = Reservation::HONOREE;
                $reservationHonoree->exemplaire_id = $ex->id;
                $reservationHonoree->save();
                if ($autre && $autre->statut === Exemplaire::RESERVE) {
                    $this->reservations->attribuerExemplaire($autre);
                }
            }

            $this->journal->enregistrer('pret', 'emprunts', $e->id,
                "Exemplaire {$ex->code_barre} prêté à l’adhérent {$adherent->numero_adherent} ($type), retour le {$e->date_retour_prevue->format('d/m/Y')}");

            return $e;
        });
    }

    /**
     * RM6 / F-PRT-06 : une prolongation si pas de retard, adhérent non exclu et aucune réservation en attente.
     */
    public function prolonger(Emprunt $emprunt): Emprunt
    {
        return DB::transaction(function () use ($emprunt) {
            $e = Emprunt::with('adherent', 'exemplaire')->whereKey($emprunt->id)->lockForUpdate()->firstOrFail();
            if ($e->statut !== Emprunt::EN_COURS) {
                throw new RegleMetierException('RM6', 'Cet emprunt n’est plus en cours.');
            }
            if (! $e->adherent->estActif()) {
                throw new RegleMetierException('RM1', 'L’adhérent n’est pas actif.');
            }
            if ($e->adherent->estExclu()) {
                throw new RegleMetierException('RM12', 'Prolongation refusée : l’adhérent est exclu.');
            }
            if ($e->joursDeRetard() > 0) {
                throw new RegleMetierException('RM6', 'Prolongation refusée : l’emprunt est en retard.');
            }
            $max = $this->parametres->lire('nb_prolongations');
            if ($e->nb_prolongations >= $max) {
                throw new RegleMetierException('RM6', "Prolongation refusée : nombre maximum de prolongations atteint ($max).");
            }
            $enAttente = Reservation::where('livre_id', $e->exemplaire->livre_id)
                ->where('statut', Reservation::EN_ATTENTE)->exists();
            if ($enAttente) {
                throw new RegleMetierException('RM6', 'Prolongation refusée : une réservation est en attente sur cet ouvrage.');
            }
            $e->date_retour_prevue = $e->date_retour_prevue->copy()->addDays($this->parametres->lire('duree_prolongation_jours'));
            $e->nb_prolongations++;
            $e->save();
            $this->journal->enregistrer('prolongation', 'emprunts', $e->id, 'Nouvelle date de retour : '.$e->date_retour_prevue->format('d/m/Y'));

            return $e;
        });
    }

    /**
     * Séquence 4 : restitution et sanction. Retourne [emprunt, joursRetard, sanction|null, reservation|null].
     */
    public function restituer(Emprunt $emprunt, User $agent, bool $adherentPresent): array
    {
        if (! $adherentPresent) {
            throw new RegleMetierException('RM4', 'La présence de l’adhérent au guichet doit être confirmée.');
        }

        return DB::transaction(function () use ($emprunt, $agent) {
            $e = Emprunt::with('adherent', 'exemplaire.livre', 'sanctions')->whereKey($emprunt->id)->lockForUpdate()->firstOrFail();
            if ($e->statut !== Emprunt::EN_COURS) {
                throw new RegleMetierException('F-PRT-04', 'Cet emprunt est déjà clôturé.');
            }
            $ex = Exemplaire::whereKey($e->exemplaire_id)->lockForUpdate()->first();
            $maintenant = now();
            $retard = $e->joursDeRetard($maintenant);

            $e->statut = Emprunt::RENDU;
            $e->date_retour_effective = $maintenant;
            $e->retour_par = $agent->id;
            $e->save();

            $reservation = $this->reservations->attribuerExemplaire($ex);
            $this->journal->enregistrer('restitution', 'emprunts', $e->id,
                "Exemplaire {$ex->code_barre} rendu".($retard > 0 ? " avec $retard jour(s) de retard" : ' à temps'));

            $sanction = null;
            if ($retard > 0) {
                $seuil = $this->parametres->lire('seuil_retard_leger_jours');
                $sanction = $retard <= $seuil
                    ? $this->sanctions->avertir($e, $retard)                 // RM9
                    : $this->sanctions->exclure($e, $retard, $maintenant);   // RM10
            }

            return [$e, $retard, $sanction, $reservation];
        });
    }

    /** Séquence 8 / RM11 : déclaration de perte. */
    public function declarerPerte(Emprunt $emprunt, User $agent): Sanction
    {
        return DB::transaction(function () use ($emprunt, $agent) {
            $e = Emprunt::with('adherent', 'exemplaire.livre')->whereKey($emprunt->id)->lockForUpdate()->firstOrFail();
            if ($e->statut !== Emprunt::EN_COURS) {
                throw new RegleMetierException('RM11', 'Cet emprunt est déjà clôturé.');
            }
            $ex = Exemplaire::whereKey($e->exemplaire_id)->lockForUpdate()->first();
            $maintenant = now();

            $e->statut = Emprunt::PERDU;
            $e->date_retour_effective = $maintenant;
            $e->retour_par = $agent->id;
            $e->save();

            $ex->statut = Exemplaire::PERDU;
            $ex->save();

            $this->journal->enregistrer('perte', 'emprunts', $e->id, "Exemplaire {$ex->code_barre} déclaré perdu");

            return $this->sanctions->exclurePourPerte($e, $maintenant);
        });
    }
}
