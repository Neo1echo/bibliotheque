<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Livre;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    // Afficher la liste
    public function index()
    {
        $categories = Categorie::all();
        return view('categories.index', compact('categories'));
    }

    // Ouvrir le formulaire vide
    public function create()
    {
        return view('categories.create');
    }

    // Enregistrer
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|max:255',
        ]);

        $categorie = new Categorie();
        $categorie->nom = $request->input('nom');
        $categorie->save();

        return redirect('/categories')->with('successMsg', 'Catégorie ajoutée.');
    }

    // Ouvrir le formulaire rempli
    public function edit($id)
    {
        $categorie = Categorie::findOrFail($id);
        return view('categories.edit', compact('categorie'));
    }

    // Enregistrer la modification
    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|max:255',
        ]);

        $categorie = Categorie::findOrFail($id);
        $categorie->nom = $request->input('nom');
        $categorie->save();

        return redirect('/categories')->with('successMsg', 'Catégorie modifiée.');
    }

    // Supprimer
    public function destroy($id)
    {
        $categorie = Categorie::findOrFail($id);

        if (Livre::where('categorie_id', $id)->exists()) {
            return redirect('/categories')->with('errorMsg', 'Impossible : cette catégorie contient des livres.');
        }

        $categorie->delete();

        return redirect('/categories')->with('successMsg', 'Catégorie supprimée.');
    }
}
