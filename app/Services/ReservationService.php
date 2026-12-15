<?php

namespace App\Services;

use App\Exceptions\RegleMetierException;
use App\Models\Adherent;
use App\Models\Exemplaire;
use App\Models\Livre;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;

/**
 * File d'attente des réservations (RM7, RM8, RM16, F-RES-01 à F-RES-05).
 */
class ReservationService
{
    public function __construct(
        private ParametreService $parametres,
        private NotificationService $notifications,
        private JournalService $journal,
    ) {
    }

    /** Séquence 3 : réservation par l'adhérent. */
    public function reserver(Adherent $adherent, Livre $livre): Reservation
    {
        if (! $adherent->estActif()) {
            throw new RegleMetierException('RM1', 'Votre compte n’est pas actif.');
        }
        if ($adherent->estExclu()) {
            throw new RegleMetierException('RM12', 'Vous êtes exclu : la réservation est impossible.');
        }

        return DB::transaction(function () use ($adherent, $livre) {
            // Verrou sur le livre : sérialise les réservations concurrentes du même ouvrage
            Livre::whereKey($livre->id)->lockForUpdate()->first();

            if (Reservation::actives()->where('adherent_id', $adherent->id)->where('livre_id', $livre->id)->exists()) {
                throw new RegleMetierException('F-RES-05', 'Vous avez déjà une réservation active sur cet ouvrage.');
            }

            $r = new Reservation();
            $r->adherent_id = $adherent->id;
            $r->livre_id = $livre->id;
            $r->date_reservation = now();
            $r->rang = $this->prochainRang($livre);

            $exemplaire = $livre->exemplaires()->where('statut', Exemplaire::DISPONIBLE)->lockForUpdate()->first();
            if ($exemplaire) {
                $this->mettreDeCote($r, $exemplaire);
            } else {
                $r->statut = Reservation::EN_ATTENTE;
                $r->save();
            }
            $this->journal->enregistrer('reservation', 'reservations', $r->id,
                "Livre #{$livre->id}, ".($r->statut === Reservation::NOTIFIEE ? 'exemplaire mis de côté' : "en file d’attente"));

            return $r;
        });
    }

    /**
     * Séquence 2 : un exemplaire redevient libre (restitution, expiration, annulation).
     * Il est mis de côté pour le premier de la file, sinon il redevient disponible.
     * Doit être appelé à l'intérieur d'une transaction.
     */
    public function attribuerExemplaire(Exemplaire $exemplaire): ?Reservation
    {
        $premier = Reservation::where('livre_id', $exemplaire->livre_id)
            ->where('statut', Reservation::EN_ATTENTE)
            ->orderBy('rang')->lockForUpdate()->first();

        if ($premier === null) {
            $exemplaire->statut = Exemplaire::DISPONIBLE;
            $exemplaire->save();

            return null;
        }
        $this->mettreDeCote($premier, $exemplaire);

        return $premier;
    }

    /** F-RES-03 : expiration horaire des réservations non retirées. */
    public function expirerReservations(): int
    {
        $expirees = Reservation::where('statut', Reservation::NOTIFIEE)
            ->where('date_limite_retrait', '<', now())->pluck('id');

        foreach ($expirees as $id) {
            DB::transaction(function () use ($id) {
                $r = Reservation::whereKey($id)->lockForUpdate()->first();
                if ($r->statut !== Reservation::NOTIFIEE) {
                    return;
                }
                $r->statut = Reservation::EXPIREE;
                $r->save();
                $this->journal->enregistrer('expiration_reservation', 'reservations', $r->id, 'Délai de retrait dépassé');
                if ($r->exemplaire_id) {
                    $ex = Exemplaire::whereKey($r->exemplaire_id)->lockForUpdate()->first();
                    if ($ex && $ex->statut === Exemplaire::RESERVE) {
                        $this->attribuerExemplaire($ex);
                    }
                }
            });
        }

        return $expirees->count();
    }

    /** F-RES-02 / F-RES-04 : annulation par l'adhérent ou le personnel. */
    public function annuler(Reservation $reservation): void
    {
        if (! $reservation->estActive()) {
            throw new RegleMetierException('F-RES-04', 'Cette réservation n’est plus active.');
        }
        DB::transaction(function () use ($reservation) {
            $r = Reservation::whereKey($reservation->id)->lockForUpdate()->first();
            $etaitNotifiee = $r->statut === Reservation::NOTIFIEE;
            $r->statut = Reservation::ANNULEE;
            $r->save();
            $this->journal->enregistrer('annulation_reservation', 'reservations', $r->id);
            if ($etaitNotifiee && $r->exemplaire_id) {
                $ex = Exemplaire::whereKey($r->exemplaire_id)->lockForUpdate()->first();
                if ($ex && $ex->statut === Exemplaire::RESERVE) {
                    $this->attribuerExemplaire($ex);
                }
            }
        });
    }

    /** F-RES-02 : réordonner la file (échange avec la réservation voisine). */
    public function deplacer(Reservation $reservation, string $sens): void
    {
        if ($reservation->statut !== Reservation::EN_ATTENTE) {
            throw new RegleMetierException('F-RES-02', 'Seule une réservation en attente peut être déplacée.');
        }
        DB::transaction(function () use ($reservation, $sens) {
            $q = Reservation::where('livre_id', $reservation->livre_id)->where('statut', Reservation::EN_ATTENTE);
            $voisine = $sens === 'haut'
                ? $q->where('rang', '<', $reservation->rang)->orderByDesc('rang')->lockForUpdate()->first()
                : $q->where('rang', '>', $reservation->rang)->orderBy('rang')->lockForUpdate()->first();
            if (! $voisine) {
                return;
            }
            [$reservation->rang, $voisine->rang] = [$voisine->rang, $reservation->rang];
            $reservation->save();
            $voisine->save();
            $this->journal->enregistrer('reordonner_reservation', 'reservations', $reservation->id, "Déplacée vers le $sens");
        });
    }

    /** Rang suivant dans la file de l'ouvrage (RM7). */
    public function prochainRang(Livre $livre): int
    {
        return (int) Reservation::where('livre_id', $livre->id)->max('rang') + 1;
    }

    private function mettreDeCote(Reservation $r, Exemplaire $exemplaire): void
    {
        $r->statut = Reservation::NOTIFIEE;
        $r->exemplaire_id = $exemplaire->id;
        $r->date_notification = now();
        $r->date_limite_retrait = now()->addHours($this->parametres->lire('delai_retrait_heures'));
        $r->save();

        $exemplaire->statut = Exemplaire::RESERVE;
        $exemplaire->save();

        $livre = $exemplaire->livre ?? Livre::find($exemplaire->livre_id);
        $this->notifications->notifier($r->adherent ?? Adherent::find($r->adherent_id), NotificationService::DISPONIBLE,
            "« {$livre->titre} » est disponible au guichet jusqu’au {$r->date_limite_retrait->format('d/m/Y à H:i')}.");
    }
}
