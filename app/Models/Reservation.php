<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected function casts(): array
    {
        return [
            'date_reservation' => 'datetime',
            'date_notification' => 'datetime',
            'date_limite_retrait' => 'datetime',
        ];
    }

    public function adherent()
    {
        return $this->belongsTo(Adherent::class);
    }

    public function livre()
    {
        return $this->belongsTo(Livre::class);
    }

    public function exemplaire()
    {
        return $this->belongsTo(Exemplaire::class);
    }

    public function estActive()
    {
        return in_array($this->statut, ['en_attente', 'notifiee']);
    }

    // Les réservations en attente ou prêtes à être retirées
    public static function actives()
    {
        return Reservation::whereIn('statut', ['en_attente', 'notifiee']);
    }

    // Place dans la file d'attente : 1 = le prochain
    public function place()
    {
        return Reservation::where('livre_id', $this->livre_id)
            ->where('statut', 'en_attente')
            ->where('rang', '<=', $this->rang)
            ->count();
    }

    // Pourquoi refuser cette réservation ? null = acceptée
    public static function motifRefus($adherent, $livre)
    {
        if ($adherent->motifBlocage()) {
            return $adherent->motifBlocage();
        }

        $dejaReserve = Reservation::actives()
            ->where('adherent_id', $adherent->id)
            ->where('livre_id', $livre->id)
            ->exists();

        if ($dejaReserve) {
            return 'Ce livre est déjà réservé par cet adhérent.';
        }

        return null;
    }

    // Créer la réservation : exemplaire mis de côté, ou inscription dans la file
    public static function reserver($adherent, $livre)
    {
        $reservation = new Reservation();
        $reservation->adherent_id = $adherent->id;
        $reservation->livre_id = $livre->id;
        $reservation->date_reservation = now();
        $reservation->rang = Reservation::where('livre_id', $livre->id)->max('rang') + 1;
        $reservation->statut = 'en_attente';
        $reservation->save();

        $exemplaire = Exemplaire::where('livre_id', $livre->id)->where('statut', 'disponible')->first();
        if ($exemplaire) {
            $reservation->mettreDeCote($exemplaire);
        }

        JournalActivite::noter('reservation', 'reservations', $reservation->id, $livre->titre);

        return $reservation;
    }

    // RM7 et RM8 : garder l'exemplaire pour cet adhérent et le prévenir
    public function mettreDeCote($exemplaire)
    {
        $this->statut = 'notifiee';
        $this->exemplaire_id = $exemplaire->id;
        $this->date_notification = now();
        $this->date_limite_retrait = now()->addHours(Parametre::valeur('delai_retrait_heures'));
        $this->save();

        $exemplaire->statut = 'reserve';
        $exemplaire->save();

        $limite = $this->date_limite_retrait->format('d/m/Y à H:i');
        Notification::envoyer($this->adherent_id, 'disponible', '« ' . $this->livre->titre . " » vous attend au guichet jusqu'au $limite.");
    }

    // Terminer la réservation (annulee ou expiree) et donner l'exemplaire au suivant
    public function terminer($statut)
    {
        $etaitNotifiee = $this->statut === 'notifiee';

        $this->statut = $statut;
        $this->save();

        if ($etaitNotifiee) {
            $this->exemplaire->liberer();
        }

        JournalActivite::noter('reservation_' . $statut, 'reservations', $this->id, $this->livre->titre);
    }
}
