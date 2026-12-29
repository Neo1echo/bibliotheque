<?php

namespace App\Http\Controllers;

use App\Models\JournalActivite;
use App\Models\Parametre;
use Illuminate\Http\Request;

// Les règles de la bibliothèque. On les modifie, on n'en ajoute pas : le code les utilise.
class ParametreController extends Controller
{
    // Afficher la liste
    public function index()
    {
        $parametres = Parametre::all();
        return view('parametres.index', compact('parametres'));
    }

    // Ouvrir le formulaire rempli
    public function edit($cle)
    {
        $parametre = Parametre::findOrFail($cle);
        return view('parametres.edit', compact('parametre'));
    }

    // Enregistrer la modification
    public function update(Request $request, $cle)
    {
        // On peut interdire les prolongations (0), mais les autres règles valent au moins 1
        $minimum = $cle === 'nombre_prolongations' ? 0 : 1;
        $request->validate(['valeur' => "required|integer|between:$minimum,365"]);

        $parametre = Parametre::findOrFail($cle);
        $ancienne = $parametre->valeur;
        $parametre->valeur = $request->input('valeur');
        $parametre->save();

        JournalActivite::noter('parametre', 'parametres', null, "$cle : $ancienne -> {$parametre->valeur}");

        return redirect('/parametres')->with('successMsg', 'Paramètre modifié.');
    }
}
