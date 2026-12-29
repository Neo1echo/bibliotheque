<?php

namespace App\Http\Controllers;

use App\Models\JournalActivite;
use App\Models\Sanction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Les sanctions sont créées automatiquement (retard ou perte). Ici on les consulte et on les lève.
class SanctionController extends Controller
{
    // Afficher la liste
    public function index()
    {
        $sanctions = Sanction::with('adherent', 'emprunt.exemplaire.livre')->latest()->get();
        return view('sanctions.index', compact('sanctions'));
    }

    // Ouvrir le formulaire de levée
    public function edit($id)
    {
        $sanction = Sanction::findOrFail($id);
        return view('sanctions.edit', compact('sanction'));
    }

    // Lever la sanction : le motif est obligatoire (RM13)
    public function lever(Request $request, $id)
    {
        $request->validate(['motif_levee' => 'required|max:255']);

        $sanction = Sanction::findOrFail($id);

        if ($sanction->levee) {
            return redirect('/sanctions')->with('errorMsg', 'Cette sanction est déjà levée.');
        }

        $sanction->levee = true;
        $sanction->date_levee = now();
        $sanction->motif_levee = $request->input('motif_levee');
        $sanction->levee_par = Auth::id();
        $sanction->save();

        JournalActivite::noter('levee_sanction', 'sanctions', $id, $sanction->motif_levee);

        return redirect('/sanctions')->with('successMsg', 'Sanction levée.');
    }
}
