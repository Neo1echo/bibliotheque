<?php

namespace App\Console\Commands;

use App\Models\Reservation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpirerReservations extends Command
{
    protected $signature = 'bibliotheque:reservations';
    protected $description = 'Terminer les réservations non retirées à temps (RM8)';

    public function handle()
    {
        $reservations = Reservation::where('statut', 'notifiee')
            ->where('date_limite_retrait', '<', now())
            ->get();

        foreach ($reservations as $reservation) {
            DB::transaction(function () use ($reservation) {
                $reservation->terminer('expiree');
            });
        }

        $this->info($reservations->count() . ' réservation(s) expirée(s).');
    }
}
