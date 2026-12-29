<?php

namespace App\Console\Commands;

use App\Models\Emprunt;
use App\Models\Notification;
use App\Models\Sanction;
use Illuminate\Console\Command;

class DetecterRetards extends Command
{
    protected $signature = 'bibliotheque:retards';
    protected $description = 'Sanctionner les retards et annoncer les fins d\'exclusion';

    public function handle()
    {
        // 1. Les emprunts en retard : avertissement ou exclusion
        $emprunts = Emprunt::enRetard()->get();
        foreach ($emprunts as $emprunt) {
            Sanction::pourRetard($emprunt);
        }

        // 2. Les exclusions terminées hier
        $terminees = Sanction::where('type', 'exclusion')
            ->where('levee', false)
            ->whereDate('date_fin', today()->subDay())
            ->get();
        foreach ($terminees as $sanction) {
            $dejaPrevenu = Notification::where('adherent_id', $sanction->adherent_id)
                ->where('type', 'fin_exclusion')
                ->whereDate('created_at', today())
                ->exists();

            if (! $dejaPrevenu) {
                Notification::envoyer($sanction->adherent_id, 'fin_exclusion', 'Votre exclusion est terminée. Vous pouvez de nouveau emprunter.');
            }
        }

        $this->info($emprunts->count() . ' emprunt(s) en retard, ' . $terminees->count() . ' exclusion(s) terminée(s).');
    }
}
