<?php

namespace App\Http\Controllers;

use App\Models\JournalActivite;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    // Afficher le journal d'activité
    public function index()
    {
        $journal = JournalActivite::all();
        return view('journal.index', compact('journal'));
    }

    // Enregistrer une entrée dans le journal
    public function store(Request $request)
    {
        $request->validate([
            'action' => 'required|max:50',
        ]);

        JournalActivite::create([
            'action' => $request->input('action'),
        ]);

        return redirect('/journal')->with('successMsg', 'Entrée du journal enregistrée.');
    }
}
