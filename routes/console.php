<?php

use Illuminate\Support\Facades\Schedule;

/*
| Planificateur (acteur secondaire, T14). À lancer chaque minute par le système :
|   * * * * * cd /chemin/du/projet && php artisan schedule:run
| (sous Windows/XAMPP : Planificateur de tâches, ou « php artisan schedule:work » pendant la démonstration).
| withoutOverlapping() protège contre les exécutions en double (besoin « Disponibilité »).
*/
Schedule::command('bibliotheque:detecter-retards')->dailyAt('00:30')->withoutOverlapping();
Schedule::command('bibliotheque:expirer-reservations')->hourly()->withoutOverlapping();
Schedule::command('bibliotheque:sauvegarder')->dailyAt('02:00')->withoutOverlapping();
