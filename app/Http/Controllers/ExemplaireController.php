<?php

namespace App\Http\Controllers;

use App\Models\Emprunt;
use App\Models\Exemplaire;
use App\Models\Livre;
use Illuminate\Http\Request;

class ExemplaireController extends Controller
{
    // Afficher la liste des exemplaires
    public function index()
    {
        $exemplaires = Exemplaire::all();
        return view('exemplaires.index', compact('exemplaires'));
    }

    // Ouvrir le formulaire de création
    public function create()
    {
        $livres = Livre::all();
        return view('exemplaires.create', compact('livres'));
    }

    // Enregistrer un nouvel exemplaire
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|max:50|unique:exemplaires,code',
            'livre_id' => 'required|exists:livres,id',
        ], [
            'code.unique' => 'Ce code existe déjà.',
        ]);

        $exemplaire = new Exemplaire();
        $exemplaire->code = $request->input('code');
        $exemplaire->livre_id = $request->input('livre_id');
        $exemplaire->statut = 'disponible';
        $exemplaire->save();

        return redirect('/exemplaires')->with('successMsg', 'Exemplaire ajouté.');
    }

    // Ouvrir le formulaire d'édition
    public function edit($id)
    {
        $exemplaire = Exemplaire::findOrFail($id);
        $livres = Livre::all();
        return view('exemplaires.edit', compact('exemplaire', 'livres'));
    }

    // Enregistrer la modification
    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|max:50|unique:exemplaires,code,' . $id,
            'livre_id' => 'required|exists:livres,id',
        ], [
            'code.unique' => 'Ce code existe déjà.',
        ]);

        $exemplaire = Exemplaire::findOrFail($id);
        $exemplaire->code = $request->input('code');
        $exemplaire->livre_id = $request->input('livre_id');
        $exemplaire->save();

        return redirect('/exemplaires')->with('successMsg', 'Exemplaire modifié.');
    }

    // Supprimer un exemplaire
    public function destroy($id)
    {
        $exemplaire = Exemplaire::findOrFail($id);

        if ($exemplaire->statut === 'emprunte') {
            return redirect('/exemplaires')->with('errorMsg', 'Impossible : cet exemplaire est emprunté.');
        }

        if (Emprunt::where('exemplaire_id', $id)->exists()) {
            return redirect('/exemplaires')->with('errorMsg', 'Impossible : cet exemplaire a déjà des emprunts.');
        }

        $exemplaire->delete();

        return redirect('/exemplaires')->with('successMsg', 'Exemplaire supprimé.');
    }
}
