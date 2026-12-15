<?php

namespace App\Services;

use App\Models\Adherent;
use App\Models\Notification;

/** Notifications internes affichées dans l'espace adhérent (D19, F-ESP-03). */
class NotificationService
{
    public const DISPONIBLE = 'disponible';
    public const RETARD = 'retard';
    public const EXCLUSION = 'exclusion';
    public const FIN_EXCLUSION = 'fin_exclusion';

    public function notifier(Adherent $adherent, string $type, string $message): Notification
    {
        return Notification::create([
            'adherent_id' => $adherent->id,
            'type' => $type,
            'message' => mb_substr($message, 0, 255),
        ]);
    }

    public function nonLues(Adherent $adherent): int
    {
        return $adherent->notifications()->where('lue', false)->count();
    }
}
