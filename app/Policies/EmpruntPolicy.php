<?php

namespace App\Policies;

use App\Models\Adherent;
use App\Models\Emprunt;
use App\Models\User;

/**
 * SEC-11 : un adhérent n'accède qu'à ses propres données. L'identité vient de la session,
 * jamais d'un champ de formulaire ou de l'adresse de la page.
 */
class EmpruntPolicy
{
    public function view($user, Emprunt $objet): bool
    {
        if ($user instanceof User) {
            return true;
        }

        return $user instanceof Adherent && $objet->adherent_id === $user->id;
    }

    /** RM6 / matrice : l’adhérent ne prolonge que ses emprunts ; le personnel prolonge tout. */
    public function prolonger($user, Emprunt $emprunt): bool
    {
        return $this->view($user, $emprunt);
    }
}
