<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use App\Models\Categorie;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    // Affiche la liste de tous les livres
    public function index()
    {
        $livres = Livre::with('categorie')->get();
        return view('livres.index', compact('livres'));
    }

    // Affiche le formulaire d'ajout
    public function create()
    {
        $categories = Categorie::all();
        return view('livres.create', compact('categories'));
    }

    // Enregistre un nouveau livre
    public function store(Request $request)
    {
        $request->validate([
            'cote' => 'required|unique:livres,cote',
            'titre' => 'required',
        ]);

        $livre = new Livre();
        $livre->cote = $request->cote;
        $livre->isbn = $request->isbn;
        $livre->titre = $request->titre;
        $livre->editeur = $request->editeur;
        $livre->annee = $request->annee;
        $livre->categorie_id = $request->categorie_id;
        $livre->save();

        return redirect('/livres')->with('succes', 'Livre ajoute.');
    }

    // Affiche le formulaire de modification
    public function edit($id)
    {
        $livre = Livre::find($id);
        $categories = Categorie::all();
        return view('livres.edit', compact('livre', 'categories'));
    }

    // Met à jour le livre
    public function update(Request $request, $id)
    {
        $request->validate([
            'cote' => 'required|unique:livres,cote,'.$id,
            'titre' => 'required',
        ]);

        $livre = Livre::find($id);
        $livre->cote = $request->cote;
        $livre->isbn = $request->isbn;
        $livre->titre = $request->titre;
        $livre->editeur = $request->editeur;
        $livre->annee = $request->annee;
        $livre->categorie_id = $request->categorie_id;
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
