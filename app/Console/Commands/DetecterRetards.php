<?php

namespace App\Console\Commands;

use App\Services\SanctionService;
use Illuminate\Console\Command;

/** T14 / F-SAN-01 / F-SAN-06 : contrôle quotidien des retards et des fins d'exclusion. */
class DetecterRetards extends Command
{
    protected $signature = 'bibliotheque:detecter-retards';

    protected $description = 'Détecte les emprunts en retard, crée avertissements et exclusions, notifie les fins d’exclusion';

    public function handle(SanctionService $sanctions): int
    {
        $crees = $sanctions->detecterRetards();
        $fins = $sanctions->notifierFinsExclusion();
        $this->info("$crees sanction(s) créée(s), $fins fin(s) d’exclusion notifiée(s).");

        return self::SUCCESS;
    }
}
