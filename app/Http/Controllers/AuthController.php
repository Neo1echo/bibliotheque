<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangerMotDePasseRequest;
use App\Http\Requests\ConnexionRequest;
use App\Models\Adherent;
use App\Models\User;
use App\Services\JournalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Module Authentification (F-AUTH-01 à F-AUTH-10, séquence 5).
 */
class AuthController extends Controller
{
    private const MAX_TENTATIVES = 5;

    public function __construct(private JournalService $journal)
    {
    }

    public function formulaire(): View
    {
        return view('auth.login');
    }

    public function connecter(ConnexionRequest $request): RedirectResponse
    {
        $email = Str::lower($request->validated('email'));
        $motDePasse = $request->validated('mot_de_passe');
        $cle = 'connexion|'.$email.'|'.$request->ip();

        // SEC-04 : 5 échecs par minute pour un même e-mail et une même IP, puis 429
        if (RateLimiter::tooManyAttempts($cle, self::MAX_TENTATIVES)) {
            $this->journal->enregistrer('connexion_bloquee', null, null, "E-mail saisi : $email");
            abort(429, 'Trop de tentatives. Réessayez dans '.RateLimiter::availableIn($cle).' secondes.');
        }

        // Séquence 5 : garde personnel puis garde adherent
        $user = User::where('email', $email)->first();
        if ($user && $user->actif && Hash::check($motDePasse, $user->mot_de_passe)) {
            return $this->ouvrirSession($request, 'personnel', $user, $cle);
        }
        $adherent = Adherent::where('email', $email)->whereNotNull('mot_de_passe')->first();
        if (! $user && $adherent && $adherent->estActif() && Hash::check($motDePasse, $adherent->mot_de_passe)) {
            return $this->ouvrirSession($request, 'adherent', $adherent, $cle);
        }

        // F-AUTH-06 : message générique, même pour un compte désactivé (F-AUTH-10)
        RateLimiter::hit($cle, 60);
        $this->journal->enregistrer('connexion_echouee', null, null, "E-mail saisi : $email");

        return back()->withInput($request->only('email'))->withErrors(['email' => 'Identifiants incorrects.']);
    }

    private function ouvrirSession(Request $request, string $garde, User|Adherent $compte, string $cle): RedirectResponse
    {
        RateLimiter::clear($cle);
        Auth::guard($garde)->login($compte);   // pas de « se souvenir de moi » (SEC-06)
        $request->session()->regenerate();     // SEC-05
        $request->session()->put('derniere_activite', now()->getTimestamp());
        $this->journal->enregistrer('connexion', $garde === 'personnel' ? 'users' : 'adherents', $compte->id);

        if ($compte->doit_changer_mdp) {       // SEC-07
            return redirect()->route('mot-de-passe.edit');
        }

        return redirect()->route('accueil');
    }

    /** F-AUTH-02 : redirection selon le rôle. */
    public function accueil(): RedirectResponse
    {
        if (Auth::guard('personnel')->check()) {
            return redirect()->route('gestion.dashboard');
        }

        return redirect()->route('espace.accueil');
    }

    /** F-AUTH-03 / SEC-05 : déconnexion et invalidation de la session. */
    public function deconnecter(Request $request): RedirectResponse
    {
        $this->journal->enregistrer('deconnexion');
        Auth::guard('personnel')->logout();
        Auth::guard('adherent')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('succes', 'Vous êtes déconnecté.');
    }

    public function formulaireMotDePasse(): View
    {
        return view('auth.mot-de-passe');
    }

    /** F-AUTH-09 : changement du mot de passe ; le mot de passe actuel est exigé. */
    public function changerMotDePasse(ChangerMotDePasseRequest $request): RedirectResponse
    {
        $compte = Auth::guard('personnel')->user() ?? Auth::guard('adherent')->user();
        if (! Hash::check($request->validated('mot_de_passe_actuel'), $compte->mot_de_passe)) {
            return back()->withErrors(['mot_de_passe_actuel' => 'Le mot de passe actuel est incorrect.']);
        }
        $compte->mot_de_passe = Hash::make($request->validated('nouveau_mot_de_passe'));
        $compte->doit_changer_mdp = false;
        $compte->save();
        $request->session()->regenerate();
        $this->journal->enregistrer('changement_mdp', $compte instanceof User ? 'users' : 'adherents', $compte->id);

        return redirect()->route('accueil')->with('succes', 'Mot de passe modifié.');
    }
}
