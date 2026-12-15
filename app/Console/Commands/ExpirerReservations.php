<?php

namespace App\Console\Commands;

use App\Services\ReservationService;
use Illuminate\Console\Command;

/** F-RES-03 : expiration horaire des réservations non retirées (RM8). */
class ExpirerReservations extends Command
{
    protected $signature = 'bibliotheque:expirer-reservations';

    protected $description = 'Expire les réservations dont le délai de retrait est dépassé et notifie le suivant';

    public function handle(ReservationService $reservations): int
    {
        $n = $reservations->expirerReservations();
        $this->info("$n réservation(s) expirée(s).");

        return self::SUCCESS;
    }
}
