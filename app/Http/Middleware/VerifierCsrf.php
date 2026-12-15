<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;

/**
 * SEC-18 : jeton CSRF sur tous les formulaires et appels fetch (en-tête X-CSRF-TOKEN).
 * Laravel désactive ce contrôle pendant les tests ; la clé de configuration
 * app.tester_csrf permet de le réactiver pour le cas de test TC-17.
 */
class VerifierCsrf extends ValidateCsrfToken
{
    protected function runningUnitTests()
    {
        return parent::runningUnitTests() && ! config('app.tester_csrf', false);
    }
}
