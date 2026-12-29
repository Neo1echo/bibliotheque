<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Utilisation dans web.php : ->middleware('role:administrateur,bibliothecaire')
class VerifierRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = Auth::guard('web')->user();
        $adherent = Auth::guard('adherent')->user();

        // 1. Personne n'est connecté
        if (! $user && ! $adherent) {
            return redirect('/login');
        }

        // 2. Le compte a été désactivé pendant la session
        $actif = $user ? $user->actif : $adherent->statut === 'actif';
        if (! $actif) {
            Auth::guard('web')->logout();
            Auth::guard('adherent')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect('/login');
        }

        // 3. Le mot de passe provisoire doit être changé avant tout
        $compte = $user ?? $adherent;
        if ($compte->doit_changer_mdp && ! $request->is('mot-de-passe')) {
            return redirect('/mot-de-passe');
        }

        // 4. Le rôle n'a pas le droit d'ouvrir cette page
        $role = $user ? $user->role : 'adherent';
        if ($role === 'adherent' && $request->is('/')) {
            return redirect('/espace'); // l'accueil d'un adhérent est son espace
        }
        if (! in_array($role, $roles)) {
            abort(403);
        }

        return $next($request);
    }
}
