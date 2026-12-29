<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    // Afficher la liste
    public function index()
    {
        $categories = Categorie::withCount('livres')->orderBy('nom')->get();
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
            'nom' => 'required|max:255|unique:categories,nom',
            'duree_pret_jours' => 'required|integer|between:1,90',
        ]);

        $categorie = new Categorie();
        $categorie->nom = $request->input('nom');
        $categorie->duree_pret_jours = $request->input('duree_pret_jours');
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
            'nom' => 'required|max:255|unique:categories,nom,' . $id,
            'duree_pret_jours' => 'required|integer|between:1,90',
        ]);

        $categorie = Categorie::findOrFail($id);
        $categorie->nom = $request->input('nom');
        $categorie->duree_pret_jours = $request->input('duree_pret_jours');
        $categorie->save();

        return redirect('/categories')->with('successMsg', 'Catégorie modifiée.');
    }

    // Supprimer
    public function destroy($id)
    {
        $categorie = Categorie::findOrFail($id);

        if ($categorie->livres()->exists()) {
            return redirect('/categories')->with('errorMsg', 'Impossible : cette catégorie contient des livres.');
        }

        $categorie->delete();

        return redirect('/categories')->with('successMsg', 'Catégorie supprimée.');
    }
}
