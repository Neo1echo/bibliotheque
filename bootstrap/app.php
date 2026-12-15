<?php

use App\Http\Middleware\ChangementMotDePasseObligatoire;
use App\Http\Middleware\VerifierCompteActif;
use App\Http\Middleware\VerifierCsrf;
use App\Http\Middleware\VerifierRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(replace: [ValidateCsrfToken::class => VerifierCsrf::class]);
        $middleware->alias([
            'role' => VerifierRole::class,
            'compte.actif' => VerifierCompteActif::class,
            'mdp.obligatoire' => ChangementMotDePasseObligatoire::class,
        ]);
        // SEC-09 : un visiteur non connecté est renvoyé vers la connexion
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('accueil'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
