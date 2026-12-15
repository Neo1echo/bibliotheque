<?php

namespace App\Http\Middleware;

use App\Models\Adherent;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * SEC-08 / F-AUTH-10 : à chaque requête, le compte doit être toujours actif ;
 * sinon la session est fermée. SEC-06 / F-AUTH-04 : expiration après 30 minutes d'inactivité.
 */
class VerifierCompteActif
{
    public function handle(Request $request, Closure $next): Response
    {
        foreach (['personnel', 'adherent'] as $garde) {
            $compte = Auth::guard($garde)->user();
            if (! $compte) {
                continue;
            }
            $actif = $compte instanceof User ? $compte->actif : ($compte instanceof Adherent && $compte->estActif());
            $derniere = (int) $request->session()->get('derniere_activite', now()->getTimestamp());
            $expiree = now()->getTimestamp() - $derniere > (int) config('session.lifetime') * 60;

            if (! $actif || $expiree) {
                Auth::guard($garde)->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'email' => $expiree ? 'Votre session a expiré après 30 minutes d’inactivité.' : 'Identifiants incorrects.',
                ]);
            }
        }
        $request->session()->put('derniere_activite', now()->getTimestamp());

        return $next($request);
    }
}
