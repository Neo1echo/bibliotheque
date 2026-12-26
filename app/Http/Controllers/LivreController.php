<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    // Affiche la liste de tous les livres
    public function index()
    {
        $livres = Livre::all();
        return view('livres.index', compact('livres'));
    }

    // Affiche le formulaire d'ajout
    public function create()
    {
        return view('livres.create');
    }

    // Enregistre un nouveau livre
    public function store(Request $request)
    {
        $livre = new Livre();
        $livre->titre = $request->titre;
        $livre->auteur = $request->auteur;
        $livre->save();

        return redirect('/livres')->with('succes', 'Livre ajoute.');
    }

    // Affiche le formulaire de modification
    public function edit($id)
    {
        $livre = Livre::find($id);
        return view('livres.edit', compact('livre'));
    }

    // Met à jour le livre
    public function update(Request $request, $id)
    {
        $livre = Livre::find($id);
        $livre->titre = $request->titre;
        $livre->auteur = $request->auteur;
        $livre->save();

        return redirect('/livres')->with('succes', 'Livre modifie.');
    }

    // Supprime le livre
    public function destroy($id)
    {
        $livre = Livre::find($id);
        $livre->delete();

        return redirect('/livres')->with('succes', 'Livre supprime.');
    }
}
