<?php

namespace App\Policies;

use App\Models\Adherent;
use App\Models\Reservation;
use App\Models\User;

/**
 * SEC-11 : un adhérent n'accède qu'à ses propres données. L'identité vient de la session,
 * jamais d'un champ de formulaire ou de l'adresse de la page.
 */
class ReservationPolicy
{
    public function view($user, Reservation $objet): bool
    {
        if ($user instanceof User) {
            return true;
        }

        return $user instanceof Adherent && $objet->adherent_id === $user->id;
    }

    /** F-RES-04 : l’adhérent n’annule que ses propres réservations. */
    public function annuler($user, Reservation $reservation): bool
    {
        return $this->view($user, $reservation);
    }
}
