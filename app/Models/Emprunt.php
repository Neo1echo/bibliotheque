<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emprunt extends Model
{
    protected function casts(): array
    {
        return [
            'date_emprunt' => 'datetime',
            'date_retour_prevue' => 'date',
            'date_retour_effective' => 'datetime',
        ];
    }

    public function adherent()
    {
        return $this->belongsTo(Adherent::class);
    }

    public function exemplaire()
    {
        return $this->belongsTo(Exemplaire::class);
    }

    public function sanctions()
    {
        return $this->hasMany(Sanction::class);
    }

    // Nombre de jours de retard (0 = pas de retard)
    public function joursRetard()
    {
        $fin = $this->date_retour_effective ?? now();
        $jours = $this->date_retour_prevue->diffInDays($fin->copy()->startOfDay(), false);

        return max(0, (int) $jours);
    }

    // Les emprunts en cours dont la date de retour est dépassée
    public static function enRetard()
    {
        return Emprunt::where('statut', 'en_cours')->whereDate('date_retour_prevue', '<', today());
    }

    // Pourquoi refuser ce prêt ? null = prêt accepté
    public static function motifRefus($adherent, $exemplaire)
    {
        // RM1 et RM12
        if ($adherent->motifBlocage()) {
            return $adherent->motifBlocage();
        }

        // RM2
        $max = Parametre::valeur('max_emprunts');
        if ($adherent->emprunts()->where('statut', 'en_cours')->count() >= $max) {
            return "Nombre maximum d'emprunts atteint ($max).";
        }

        // RM5
        if ($exemplaire->statut === 'emprunte') {
            return 'Cet exemplaire est déjà emprunté.';
        }
        if ($exemplaire->statut === 'perdu') {
            return 'Cet exemplaire est perdu.';
        }

        // RM16
        if ($exemplaire->statut === 'reserve') {
            $pourLui = Reservation::where('exemplaire_id', $exemplaire->id)
                ->where('statut', 'notifiee')
                ->where('adherent_id', $adherent->id)
                ->exists();

            if (! $pourLui) {
                return 'Cet exemplaire est mis de côté pour un autre adhérent.';
            }
        }

        return null;
    }

    // RM6 : prolonger. Retourne le motif du refus, ou null si c'est fait.
    public function prolonger()
    {
        if ($this->statut !== 'en_cours') {
            return "Cet emprunt n'est plus en cours.";
        }
        if ($this->adherent->motifBlocage()) {
            return $this->adherent->motifBlocage();
        }
        if ($this->joursRetard() > 0) {
            return 'Prolongation refusée : le livre est en retard.';
        }
        if ($this->nb_prolongations >= Parametre::valeur('nombre_prolongations')) {
            return 'Prolongation refusée : nombre maximum de prolongations atteint.';
        }

        $attente = Reservation::where('livre_id', $this->exemplaire->livre_id)
            ->where('statut', 'en_attente')
            ->exists();
        if ($attente) {
            return 'Prolongation refusée : un autre adhérent attend ce livre.';
        }

        $this->date_retour_prevue = $this->date_retour_prevue->addDays(Parametre::valeur('duree_prolongation_jours'));
        $this->nb_prolongations = $this->nb_prolongations + 1;
        $this->save();

        JournalActivite::noter('prolongation', 'emprunts', $this->id, 'Retour prévu le ' . $this->date_retour_prevue->format('d/m/Y'));

        return null;
    }
}
