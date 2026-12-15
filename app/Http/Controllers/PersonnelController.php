<?php

namespace App\Http\Controllers;

use App\Http\Requests\PersonnelRequest;
use App\Models\User;
use App\Services\JournalService;
use App\Support\MotDePasse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/** F-PAR-02 / SEC-12 : comptes du personnel, gérés uniquement par l'administrateur. */
class PersonnelController extends Controller
{
    public function __construct(private JournalService $journal)
    {
    }

    public function index(): View
    {
        return view('admin.personnel', ['comptes' => User::orderBy('role')->orderBy('nom')->get()]);
    }

    public function store(PersonnelRequest $request): RedirectResponse
    {
        $mdp = MotDePasse::provisoire();
        $u = new User($request->safe()->only('nom', 'email'));
        $u->role = $request->validated('role');
        $u->mot_de_passe = Hash::make($mdp);
        $u->doit_changer_mdp = true;
        $u->actif = true;
        $u->save();
        $this->journal->enregistrer('creation_compte', 'users', $u->id, "{$u->email} ({$u->role})");

        return back()->with('succes', "Compte créé pour {$u->nom}.")->with('mdp_provisoire', $mdp);
    }

    /** Un administrateur ne peut désactiver ni son propre compte ni le dernier administrateur actif. */
    public function desactiver(User $user): RedirectResponse
    {
        if ($user->id === Auth::guard('personnel')->id()) {
            return back()->with('erreur', 'Vous ne pouvez pas désactiver votre propre compte.');
        }
        if ($user->estAdministrateur() && User::where('role', User::ADMIN)->where('actif', true)->count() <= 1) {
            return back()->with('erreur', 'Impossible de désactiver le dernier administrateur actif.');
        }
        $user->actif = false;
        $user->save();
        $this->journal->enregistrer('desactivation_compte', 'users', $user->id, $user->email);

        return back()->with('succes', 'Compte désactivé.');
    }

    public function reactiver(User $user): RedirectResponse
    {
        $user->actif = true;
        $user->save();
        $this->journal->enregistrer('reactivation_compte', 'users', $user->id, $user->email);

        return back()->with('succes', 'Compte réactivé.');
    }

    public function motDePasseProvisoire(User $user): RedirectResponse
    {
        $mdp = MotDePasse::provisoire();
        $user->mot_de_passe = Hash::make($mdp);
        $user->doit_changer_mdp = true;
        $user->save();
        $this->journal->enregistrer('mdp_provisoire', 'users', $user->id);

        return back()->with('succes', "Mot de passe provisoire généré pour {$user->nom}.")->with('mdp_provisoire', $mdp);
    }
}
