<?php

namespace App\Policies;

use App\Models\Adherent;
use App\Models\Notification;
use App\Models\User;

/**
 * SEC-11 : un adhérent n'accède qu'à ses propres données. L'identité vient de la session,
 * jamais d'un champ de formulaire ou de l'adresse de la page.
 */
class NotificationPolicy
{
    public function view($user, Notification $objet): bool
    {
        return $user instanceof Adherent && $objet->adherent_id === $user->id;
    }

    /** F-ESP-03 : marquage comme lue, réservé au destinataire. */
    public function update($user, Notification $notification): bool
    {
        return $user instanceof Adherent && $notification->adherent_id === $user->id;
    }
}
