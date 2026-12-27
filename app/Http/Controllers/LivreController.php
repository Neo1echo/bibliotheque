<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use Illuminate\Http\Request;
use App\Models\Auteur;
use App\Models\Categorie;
use App\Models\Exemplaire;
use App\Models\Reservation;

class LivreController extends Controller
{
    public function index()
    {
        $livres = Livre::all();
        return view('livres.index', compact('livres'));
    }


    public function create(){
         $auteurs = Auteur::all();
         $categories = Categorie::all();
         return view('livres.create', compact('auteurs', 'categories'));
    }


    public function store(Request $request){
    $request->validate([
        'titre' => 'required|max:255',
        'auteur_id' => 'required|exists:auteurs,id',
        'categorie_id' => 'required|exists:categories,id',
        ]);
        $livre = new Livre();
        $livre->titre = $request->titre;
        $livre->auteur_id = $request->auteur_id;
        $livre->categorie_id = $request->categorie_id;
        $livre->save();
        return redirect('/livres')->with('successMsg', 'Livre ajouté avec succès.');
    }


    public function edit($id){
    $livre = Livre::findOrFail($id);
    $auteurs = Auteur::all();
    $categories = Categorie::all();

    return view('livres.edit', compact('livre', 'auteurs', 'categories'));
    }
    
    public function update(Request $request, $id){
    $request->validate([
        'titre' => 'required|max:255',
        'auteur_id' => 'required|exists:auteurs,id',
        'categorie_id' => 'required|exists:categories,id',
    ]);

    $livre = Livre::findOrFail($id);

    $livre->titre = $request->titre;
    $livre->auteur_id = $request->auteur_id;
    $livre->categorie_id = $request->categorie_id;

    $livre->save();

    return redirect('/livres')->with('successMsg', 'Livre modifié avec succès.');}


    
    public function destroy($id){
    $livre = Livre::findOrFail($id);

    if (Exemplaire::where('livre_id', $id)->exists() ||
        Reservation::where('livre_id', $id)->exists()) {

        return redirect('/livres')->with('errorMsg', 'Impossible de supprimer ce livre.');
    }

    $livre->delete();

    return redirect('/livres')->with('successMsg', 'Livre supprimé avec succès.');
    }


    

    

   

    
}
