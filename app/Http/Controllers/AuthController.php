<?php

namespace App\Http\Controllers;

use App\Models\JournalActivite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // Ouvrir la page de connexion
    public function create()
    {
        if (Auth::guard('web')->check() || Auth::guard('adherent')->check()) {
            return redirect($this->accueil());
        }

        return view('auth.login');
    }

    // Se connecter : on essaie le personnel, puis les adhérents
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $email = strtolower($request->input('email'));
        $password = $request->input('password');
        $cle = 'connexion|' . $email . '|' . $request->ip();

        // Après 5 échecs, on attend une minute
        if (RateLimiter::tooManyAttempts($cle, 5)) {
            JournalActivite::noter('connexion_bloquee', null, null, $email);
            abort(429);
        }

        $connecte = Auth::guard('web')->attempt(['email' => $email, 'password' => $password, 'actif' => true])
            || Auth::guard('adherent')->attempt(['email' => $email, 'password' => $password, 'statut' => 'actif']);

        if (! $connecte) {
            RateLimiter::hit($cle, 60);
            JournalActivite::noter('connexion_echouee', null, null, $email);
            return redirect('/login')->with('errorMsg', 'Email ou mot de passe incorrect.')->withInput($request->only('email'));
        }

        RateLimiter::clear($cle);
        $request->session()->regenerate();
        JournalActivite::noter('connexion');

        return redirect($this->accueil())->with('successMsg', 'Bienvenue !');
    }

    // Se déconnecter
    public function destroy(Request $request)
    {
        JournalActivite::noter('deconnexion');

        Auth::guard('web')->logout();
        Auth::guard('adherent')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    // Ouvrir la page pour changer son mot de passe
    public function editPassword()
    {
        return view('auth.mot-de-passe');
    }

    // Changer son mot de passe
    public function updatePassword(Request $request)
    {
        $request->validate([
            'actuel' => 'required',
            'nouveau' => ['required', 'confirmed', 'different:actuel', Password::min(8)->letters()->numbers()],
        ]);

        $compte = Auth::guard('web')->user() ?? Auth::guard('adherent')->user();

        if (! Hash::check($request->input('actuel'), $compte->password)) {
            return redirect('/mot-de-passe')->with('errorMsg', 'Le mot de passe actuel est incorrect.');
        }

        $compte->password = $request->input('nouveau');
        $compte->doit_changer_mdp = false;
        $compte->save();

        $request->session()->regenerate();
        JournalActivite::noter('changement_mot_de_passe');

        return redirect($this->accueil())->with('successMsg', 'Mot de passe modifié.');
    }

    // La première page dépend du compte
    private function accueil()
    {
        return Auth::guard('web')->check() ? '/' : '/espace';
    }
}
