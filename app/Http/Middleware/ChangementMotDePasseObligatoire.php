<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * SEC-07 / F-AUTH-09 : tant que le mot de passe provisoire n'est pas changé,
 * seules la page de changement de mot de passe et la déconnexion sont accessibles.
 */
class ChangementMotDePasseObligatoire
{
    private const AUTORISEES = ['mot-de-passe.edit', 'mot-de-passe.update', 'logout'];

    public function handle(Request $request, Closure $next): Response
    {
        $compte = Auth::guard('personnel')->user() ?? Auth::guard('adherent')->user();
        if ($compte && $compte->doit_changer_mdp && ! in_array($request->route()?->getName(), self::AUTORISEES, true)) {
            return redirect()->route('mot-de-passe.edit')
                ->with('avertissement', 'Vous devez remplacer votre mot de passe provisoire avant de continuer.');
        }

        return $next($request);
    }
}
