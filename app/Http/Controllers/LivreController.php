<?php

namespace App\Http\Controllers;

use App\Models\Auteur;
use App\Models\Categorie;
use App\Models\JournalActivite;
use App\Models\Livre;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    // Afficher la liste, avec recherche
    public function index(Request $request)
    {
        $mot = $request->input('q');
        $livres = Livre::rechercher($mot);
        return view('livres.index', compact('livres', 'mot'));
    }

    // Ouvrir le formulaire vide
    public function create()
    {
        $auteurs = Auteur::orderBy('nom')->get();
        $categories = Categorie::orderBy('nom')->get();
        return view('livres.create', compact('auteurs', 'categories'));
    }

    // Enregistrer
    public function store(Request $request)
    {
        $request->validate([
            'cote' => 'required|max:30|unique:livres,cote',
            'isbn' => ['nullable', 'regex:/^([0-9]{13}|[0-9]{9}[0-9X])$/', 'unique:livres,isbn'],
            'titre' => 'required|max:255',
            'editeur' => 'nullable|max:255',
            'annee' => 'nullable|integer|between:1450,' . (date('Y') + 1),
            'categorie_id' => 'required|exists:categories,id',
            'auteurs' => 'required|array',
            'auteurs.*' => 'exists:auteurs,id',
        ], ['isbn.regex' => "L'ISBN contient 10 ou 13 chiffres, sans tirets."]);

        $livre = new Livre();
        $this->remplir($livre, $request);
        JournalActivite::noter('ajout_livre', 'livres', $livre->id, $livre->titre);

        return redirect('/livres')->with('successMsg', 'Livre ajouté.');
    }

    // Ouvrir le formulaire rempli
    public function edit($id)
    {
        $livre = Livre::findOrFail($id);
        $auteurs = Auteur::orderBy('nom')->get();
        $categories = Categorie::orderBy('nom')->get();
        return view('livres.edit', compact('livre', 'auteurs', 'categories'));
    }

    // Enregistrer la modification
    public function update(Request $request, $id)
    {
        $request->validate([
            'cote' => 'required|max:30|unique:livres,cote,' . $id,
            'isbn' => ['nullable', 'regex:/^([0-9]{13}|[0-9]{9}[0-9X])$/', 'unique:livres,isbn,' . $id],
            'titre' => 'required|max:255',
            'editeur' => 'nullable|max:255',
            'annee' => 'nullable|integer|between:1450,' . (date('Y') + 1),
            'categorie_id' => 'required|exists:categories,id',
            'auteurs' => 'required|array',
            'auteurs.*' => 'exists:auteurs,id',
        ], ['isbn.regex' => "L'ISBN contient 10 ou 13 chiffres, sans tirets."]);

        $livre = Livre::findOrFail($id);
        $this->remplir($livre, $request);
        JournalActivite::noter('modification_livre', 'livres', $livre->id, $livre->titre);

        return redirect('/livres')->with('successMsg', 'Livre modifié.');
    }

    // Supprimer (RM14)
    public function destroy($id)
    {
        $livre = Livre::findOrFail($id);

        if ($livre->exemplaires()->exists() || $livre->reservations()->exists()) {
            return redirect('/livres')->with('errorMsg', 'Impossible : ce livre a des exemplaires ou des réservations.');
        }

        $livre->delete();
        JournalActivite::noter('suppression_livre', 'livres', $id, $livre->titre);

        return redirect('/livres')->with('successMsg', 'Livre supprimé.');
    }

    // Les champs du formulaire, utilisés par store et update
    private function remplir($livre, $request)
    {
        $livre->cote = $request->input('cote');
        $livre->isbn = $request->input('isbn');
        $livre->titre = $request->input('titre');
        $livre->editeur = $request->input('editeur');
        $livre->annee = $request->input('annee');
        $livre->categorie_id = $request->input('categorie_id');
        $livre->save();

        // sync remplit la table livre_auteur avec les auteurs cochés
        $livre->auteurs()->sync($request->input('auteurs'));
    }
}
