<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sanction extends Model
{
    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
            'date_levee' => 'datetime',
            'levee' => 'boolean',
        ];
    }

    public function adherent()
    {
        return $this->belongsTo(Adherent::class);
    }

    public function emprunt()
    {
        return $this->belongsTo(Emprunt::class);
    }

    // RM9 : retard léger = avertissement. RM10 : retard grave = exclusion.
    public static function pourRetard($emprunt)
    {
        $jours = $emprunt->joursRetard();

        if ($jours === 0) {
            return;
        }

        if ($jours <= Parametre::valeur('seuil_retard_jours')) {
            Sanction::avertir($emprunt, $jours);
        } else {
            Sanction::exclure($emprunt, "Retard de $jours jour(s)");
        }
    }

    // Un seul avertissement par emprunt
    private static function avertir($emprunt, $jours)
    {
        if ($emprunt->sanctions()->where('type', 'avertissement')->exists()) {
            return;
        }

        $sanction = new Sanction();
        $sanction->type = 'avertissement';
        $sanction->date_debut = today();
        $sanction->motif = "Retard de $jours jour(s)";
        $sanction->adherent_id = $emprunt->adherent_id;
        $sanction->emprunt_id = $emprunt->id;
        $sanction->save();

        Notification::envoyer($emprunt->adherent_id, 'retard', 'Avertissement : « ' . $emprunt->exemplaire->livre->titre . " » a $jours jour(s) de retard.");
        JournalActivite::noter('avertissement', 'sanctions', $sanction->id, $sanction->motif);
    }

    // RM10 et RM11 : une seule exclusion par emprunt, complétée quand l'emprunt est terminé
    public static function exclure($emprunt, $motif)
    {
        $termine = $emprunt->statut !== 'en_cours';
        $sanction = $emprunt->sanctions()->where('type', 'exclusion')->where('levee', false)->first();

        // Rien de nouveau : l'exclusion existe déjà et le livre n'est pas encore rendu
        if ($sanction && ! $termine) {
            return;
        }

        // Une exclusion levée pour ce retard ne revient pas. Une perte crée une nouvelle exclusion.
        $dejaLevee = $emprunt->sanctions()->where('type', 'exclusion')->where('levee', true)->exists();
        if (! $sanction && $dejaLevee && $emprunt->statut !== 'perdu') {
            return;
        }

        if (! $sanction) {
            $sanction = new Sanction();
            $sanction->type = 'exclusion';
            $sanction->date_debut = today();
            $sanction->adherent_id = $emprunt->adherent_id;
            $sanction->emprunt_id = $emprunt->id;
        }

        $sanction->motif = $motif;
        if ($termine) {
            $sanction->date_fin = today()->addDays(Parametre::valeur('duree_exclusion_jours'));
        }
        $sanction->save();

        $fin = $termine ? "jusqu'au " . $sanction->date_fin->format('d/m/Y') : "jusqu'au retour du livre, puis " . Parametre::valeur('duree_exclusion_jours') . ' jours';
        Notification::envoyer($emprunt->adherent_id, 'exclusion', "Vous êtes exclu $fin. Motif : $motif.");
        JournalActivite::noter('exclusion', 'sanctions', $sanction->id, $motif);
    }
}
