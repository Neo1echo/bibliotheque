<?php

namespace App\Http\Controllers;

use App\Models\Exemplaire;
use App\Models\JournalActivite;
use App\Models\Livre;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ExemplaireController extends Controller
{
    // Afficher la liste
    public function index()
    {
        $exemplaires = Exemplaire::with('livre')->orderBy('code_barre')->get();
        return view('exemplaires.index', compact('exemplaires'));
    }

    // Ouvrir le formulaire vide
    public function create()
    {
        $livres = Livre::orderBy('titre')->get();
        return view('exemplaires.create', compact('livres'));
    }

    // Enregistrer
    public function store(Request $request)
    {
        $request->validate([
            'code_barre' => 'required|max:50|unique:exemplaires,code_barre',
            'livre_id' => 'required|exists:livres,id',
            'etat' => 'required|in:neuf,bon,abime',
        ]);

        $exemplaire = new Exemplaire();
        $exemplaire->code_barre = $request->input('code_barre');
        $exemplaire->livre_id = $request->input('livre_id');
        $exemplaire->etat = $request->input('etat');
        $exemplaire->save();

        // Si quelqu'un attend ce livre, le nouvel exemplaire est pour lui
        $exemplaire->liberer();
        JournalActivite::noter('ajout_exemplaire', 'exemplaires', $exemplaire->id, $exemplaire->code_barre);

        return redirect('/exemplaires')->with('successMsg', 'Exemplaire ajouté.');
    }

    // Ouvrir le formulaire rempli
    public function edit($id)
    {
        $exemplaire = Exemplaire::findOrFail($id);
        return view('exemplaires.edit', compact('exemplaire'));
    }

    // Enregistrer la modification : le livre ne change pas
    public function update(Request $request, $id)
    {
        $request->validate([
            'code_barre' => 'required|max:50|unique:exemplaires,code_barre,' . $id,
            'etat' => 'required|in:neuf,bon,abime',
        ]);

        $exemplaire = Exemplaire::findOrFail($id);
        $exemplaire->code_barre = $request->input('code_barre');
        $exemplaire->etat = $request->input('etat');
        $exemplaire->save();
        JournalActivite::noter('modification_exemplaire', 'exemplaires', $exemplaire->id, $exemplaire->code_barre);

        return redirect('/exemplaires')->with('successMsg', 'Exemplaire modifié.');
    }

    // Supprimer (RM14)
    public function destroy($id)
    {
        $exemplaire = Exemplaire::findOrFail($id);

        if ($exemplaire->emprunts()->exists() || Reservation::where('exemplaire_id', $id)->exists()) {
            return redirect('/exemplaires')->with('errorMsg', 'Impossible : cet exemplaire a des emprunts ou des réservations.');
        }

        $exemplaire->delete();
        JournalActivite::noter('suppression_exemplaire', 'exemplaires', $id, $exemplaire->code_barre);

        return redirect('/exemplaires')->with('successMsg', 'Exemplaire supprimé.');
    }
}
