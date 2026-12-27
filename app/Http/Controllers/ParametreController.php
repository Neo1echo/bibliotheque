<?php

namespace App\Http\Controllers;

use App\Models\Parametre;
use Illuminate\Http\Request;

class ParametreController extends Controller
{
    // Afficher la liste
    public function index()
    {
        $parametres = Parametre::all();

        return view('parametres.index', compact('parametres'));
    }

    // Ouvrir le formulaire vide
    public function create()
    {
        return view('parametres.create');
    }

    // Enregistrer
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|max:255|unique:parametres,nom',
            'valeur' => 'required|max:255',
        ]);

        $parametre = new Parametre();
        $parametre->nom = $request->nom;
        $parametre->valeur = $request->valeur;
        $parametre->save();

        return redirect('/parametres')
            ->with('successMsg', 'Parametre ajoute avec succes.');
    }

    // Ouvrir le formulaire rempli
    public function edit($id)
    {
        $parametre = Parametre::findOrFail($id);

        return view('parametres.edit', compact('parametre'));
    }

    // Enregistrer la modification
    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|max:255|unique:parametres,nom,' . $id,
            'valeur' => 'required|max:255',
        ]);

        $parametre = Parametre::findOrFail($id);

        $parametre->nom = $request->nom;
        $parametre->valeur = $request->valeur;
        $parametre->save();

        return redirect('/parametres')
            ->with('successMsg', 'Parametre modifie avec succes.');
    }

    // Supprimer
    public function destroy($id)
    {
        $parametre = Parametre::findOrFail($id);
        $parametre->delete();

        return redirect('/parametres')
            ->with('successMsg', 'Parametre supprime avec succes.');
    }
}
