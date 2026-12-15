<?php

namespace App\Policies;

use App\Models\Adherent;
use App\Models\User;

/** SEC-11 : un adhérent ne consulte et ne modifie que son propre profil ; le personnel gère tous les adhérents. */
class AdherentPolicy
{
    public function view($user, Adherent $adherent): bool
    {
        return $user instanceof User || ($user instanceof Adherent && $user->id === $adherent->id);
    }

    public function update($user, Adherent $adherent): bool
    {
        return $this->view($user, $adherent);
    }

    /** F-ADH-03 : suppression définitive seulement pour le personnel et sans aucun emprunt. */
    public function delete($user, Adherent $adherent): bool
    {
        return $user instanceof User && ! $adherent->emprunts()->exists();
    }
}
