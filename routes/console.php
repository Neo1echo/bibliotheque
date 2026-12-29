<?php

use Illuminate\Support\Facades\Schedule;

// Les tâches automatiques. Pour les lancer : php artisan schedule:work
Schedule::command('bibliotheque:retards')->dailyAt('00:30');
Schedule::command('bibliotheque:reservations')->hourly();
Schedule::command('bibliotheque:sauvegarder')->dailyAt('02:00');
