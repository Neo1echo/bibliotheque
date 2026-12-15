<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * SEC-10 : contrôle du rôle selon la matrice des droits (section 3.1). Refus par défaut : 403.
 * Usage : ->middleware('role:administrateur,bibliothecaire') ou ->middleware('role:adherent')
 */
class VerifierRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $personnel = Auth::guard('personnel')->user();
        $autorise = $personnel instanceof User
            ? in_array($personnel->role, $roles, true)
            : in_array('adherent', $roles, true) && Auth::guard('adherent')->check();
        if (! $autorise) {
            abort(403);
        }
        // Les policies et Auth::user() utilisent la garde du rôle autorisé
        Auth::shouldUse($personnel ? 'personnel' : 'adherent');

        return $next($request);
    }
}
