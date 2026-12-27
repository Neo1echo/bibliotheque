<?php

namespace App\Http\Controllers;

use App\Models\Adherent;
use App\Models\Sanction;
use Illuminate\Http\Request;

class SanctionController extends Controller
{
    // Afficher la liste
    public function index()
    {
        $sanctions = Sanction::all();
        return view('sanctions.index', compact('sanctions'));
    }

    // Ouvrir le formulaire vide
    public function create()
    {
        $adherents = Adherent::all();
        return view('sanctions.create', compact('adherents'));
    }

    // Enregistrer
    public function store(Request $request)
    {
        $request->validate([
            'adherent_id' => 'required|exists:adherents,id',
            'motif' => 'required|max:255',
            'date_fin' => 'required|date',
        ]);

        $sanction = new Sanction();
        $sanction->adherent_id = $request->input('adherent_id');
        $sanction->motif = $request->input('motif');
        $sanction->date_fin = $request->input('date_fin');
        $sanction->save();

        return redirect('/sanctions')->with('successMsg', 'Sanction ajoutée.');
    }

    // Ouvrir le formulaire rempli
    public function edit($id)
    {
        $sanction = Sanction::findOrFail($id);
        $adherents = Adherent::all();
        return view('sanctions.edit', compact('sanction', 'adherents'));
    }

    // Enregistrer la modification
    public function update(Request $request, $id)
    {
        $request->validate([
            'adherent_id' => 'required|exists:adherents,id',
            'motif' => 'required|max:255',
            'date_fin' => 'required|date',
        ]);

        $sanction = Sanction::findOrFail($id);
        $sanction->adherent_id = $request->input('adherent_id');
        $sanction->motif = $request->input('motif');
        $sanction->date_fin = $request->input('date_fin');
        $sanction->save();

        return redirect('/sanctions')->with('successMsg', 'Sanction modifiée.');
    }

    // Supprimer
    public function destroy($id)
    {
        $sanction = Sanction::findOrFail($id);
        $sanction->delete();

        return redirect('/sanctions')->with('successMsg', 'Sanction supprimée.');
    }
}
