<?php

namespace App\Policies;

use App\Models\Adherent;
use App\Models\Sanction;
use App\Models\User;

/**
 * SEC-11 : un adhérent n'accède qu'à ses propres données. L'identité vient de la session,
 * jamais d'un champ de formulaire ou de l'adresse de la page.
 */
class SanctionPolicy
{
    public function view($user, Sanction $objet): bool
    {
        if ($user instanceof User) {
            return true;
        }

        return $user instanceof Adherent && $objet->adherent_id === $user->id;
    }

}
