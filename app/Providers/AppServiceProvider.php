<?php

namespace App\Providers;

use App\Services\ParametreService;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Un seul ParametreService par requête (cache des valeurs lues)
        $this->app->scoped(ParametreService::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Carbon::setLocale('fr');

        // Compteur de notifications non lues dans le menu (F-ESP-03)
        View::composer('layouts.app', function ($view) {
            $adherent = Auth::guard('adherent')->user();
            $view->with('notificationsNonLues', $adherent ? $adherent->notifications()->where('lue', false)->count() : 0);
        });
    }
}
