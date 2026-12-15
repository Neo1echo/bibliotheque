<?php

namespace App\Services;

use App\Models\JournalActivite;
use Illuminate\Support\Facades\Auth;

/**
 * Journal d'activité (RM17, F-JRN-01, SEC-20, SEC-21).
 * L'auteur est lu dans la session : personnel, adhérent, ou aucun (planificateur).
 * Ne jamais passer de mot de passe dans $details.
 */
class JournalService
{
    public function enregistrer(string $action, ?string $tableCible = null, ?int $cibleId = null, ?string $details = null): JournalActivite
    {
        $userId = Auth::guard('personnel')->id();
        $adherentId = $userId ? null : Auth::guard('adherent')->id();
        $ip = app()->runningInConsole() && ! app()->runningUnitTests() ? null : request()?->ip();

        return JournalActivite::create([
            'user_id' => $userId,
            'adherent_id' => $adherentId,
            'action' => $action,
            'table_cible' => $tableCible,
            'cible_id' => $cibleId,
            'details' => $details !== null ? mb_substr($details, 0, 1000) : null,
            'adresse_ip' => $ip,
        ]);
    }
}
