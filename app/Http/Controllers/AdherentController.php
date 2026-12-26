<?php

namespace App\Http\Controllers;

use App\Models\Adherent;
use App\Models\Emprunt;
use App\Models\Notification;
use App\Models\Reservation;
use App\Models\Sanction;
use Illuminate\Http\Request;

class AdherentController extends Controller
{
    // Afficher la liste
    public function index()
    {
        $adherents = Adherent::all();
        return view('adherents.index', compact('adherents'));
    }

    // Ouvrir le formulaire vide
    public function create()
    {
        return view('adherents.create');
    }

    // Enregistrer
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|max:255',
            'prenom' => 'required|max:255',
            'email' => 'required|email|max:255|unique:adherents,email',
        ], ['email.unique' => 'Cet email existe déjà.']);

        $adherent = new Adherent();
        $adherent->nom = $request->input('nom');
        $adherent->prenom = $request->input('prenom');
        $adherent->email = $request->input('email');
        $adherent->save();

        return redirect('/adherents')->with('successMsg', 'Adhérent ajouté.');
    }

    // Ouvrir le formulaire rempli
    public function edit($id)
    {
        $adherent = Adherent::findOrFail($id);
        return view('adherents.edit', compact('adherent'));
    }

    // Enregistrer la modification
    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|max:255',
            'prenom' => 'required|max:255',
            'email' => 'required|email|max:255|unique:adherents,email,' . $id,
        ], ['email.unique' => 'Cet email existe déjà.']);

        $adherent = Adherent::findOrFail($id);
        $adherent->nom = $request->input('nom');
        $adherent->prenom = $request->input('prenom');
        $adherent->email = $request->input('email');
        $adherent->save();

        return redirect('/adherents')->with('successMsg', 'Adhérent modifié.');
    }

    // Supprimer
    public function destroy($id)
    {
        $adherent = Adherent::findOrFail($id);

        if (Emprunt::where('adherent_id', $id)->exists()
            || Reservation::where('adherent_id', $id)->exists()
            || Sanction::where('adherent_id', $id)->exists()
            || Notification::where('adherent_id', $id)->exists()) {
            return redirect('/adherents')->with('errorMsg', 'Impossible : cet adhérent est utilisé ailleurs.');
        }

        $adherent->delete();

        return redirect('/adherents')->with('successMsg', 'Adhérent supprimé.');
    }
}
