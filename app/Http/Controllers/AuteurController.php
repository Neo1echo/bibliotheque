<?php

namespace App\Http\Controllers;

use App\Models\Auteur;
use App\Models\Livre;
use Illuminate\Http\Request;

class AuteurController extends Controller
{
    // Afficher la liste
    public function index()
    {
        $auteurs = Auteur::all();
        return view('auteurs.index', compact('auteurs'));
    }

    // Ouvrir le formulaire vide
    public function create()
    {
        return view('auteurs.create');
    }

    // Enregistrer
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|max:255',
        ]);

        $auteur = new Auteur();
        $auteur->nom = $request->input('nom');
        $auteur->save();

        return redirect('/auteurs')->with('successMsg', 'Auteur ajouté.');
    }

    // Ouvrir le formulaire rempli
    public function edit($id)
    {
        $auteur = Auteur::findOrFail($id);
        return view('auteurs.edit', compact('auteur'));
    }

    // Enregistrer la modification
    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|max:255',
        ]);

        $auteur = Auteur::findOrFail($id);
        $auteur->nom = $request->input('nom');
        $auteur->save();

        return redirect('/auteurs')->with('successMsg', 'Auteur modifié.');
    }

    // Supprimer
    public function destroy($id)
    {
        $auteur = Auteur::findOrFail($id);

        if (Livre::where('auteur_id', $id)->exists()) {
            return redirect('/auteurs')->with('errorMsg', 'Impossible : cet auteur a des livres.');
        }

        $auteur->delete();

        return redirect('/auteurs')->with('successMsg', 'Auteur supprimé.');
    }
}
