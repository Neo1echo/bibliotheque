<?php

namespace App\Http\Controllers;

use App\Models\JournalActivite;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

// Les comptes du personnel, gérés seulement par l'administrateur
class UserController extends Controller
{
    // Afficher la liste
    public function index()
    {
        $users = User::orderBy('nom')->get();
        return view('personnel.index', compact('users'));
    }

    // Ouvrir le formulaire vide
    public function create()
    {
        return view('personnel.create');
    }

    // Enregistrer
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email|unique:adherents,email',
            'role' => 'required|in:administrateur,bibliothecaire',
        ]);

        $provisoire = Str::password(10, symbols: false);

        $user = new User();
        $user->nom = $request->input('nom');
        $user->email = strtolower($request->input('email'));
        $user->role = $request->input('role');
        $user->password = $provisoire;
        $user->save();

        JournalActivite::noter('ajout_compte', 'users', $user->id, $user->email);

        return redirect('/personnel')->with('successMsg', "Compte créé. Mot de passe provisoire de {$user->nom} : $provisoire");
    }

    // Activer ou désactiver un compte
    public function changerStatut($id)
    {
        if ($id == Auth::id()) {
            return redirect('/personnel')->with('errorMsg', 'Vous ne pouvez pas désactiver votre propre compte.');
        }

        $user = User::findOrFail($id);
        $user->actif = ! $user->actif;
        $user->save();

        JournalActivite::noter('statut_compte', 'users', $id, $user->actif ? 'actif' : 'désactivé');

        return redirect('/personnel')->with('successMsg', 'Statut modifié.');
    }

    // Donner un nouveau mot de passe provisoire
    public function motDePasse($id)
    {
        $provisoire = Str::password(10, symbols: false);

        $user = User::findOrFail($id);
        $user->password = $provisoire;
        $user->doit_changer_mdp = true;
        $user->save();

        JournalActivite::noter('mot_de_passe_provisoire', 'users', $id);

        return redirect('/personnel')->with('successMsg', "Mot de passe provisoire de {$user->nom} : $provisoire");
    }
}
