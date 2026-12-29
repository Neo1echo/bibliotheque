<?php

namespace App\Http\Controllers;

use App\Models\JournalActivite;
use App\Models\User;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    // Consulter le journal, avec des filtres. Personne ne peut le modifier.
    public function index(Request $request)
    {
        $request->validate([
            'du' => 'nullable|date',
            'au' => 'nullable|date',
        ]);

        $requete = JournalActivite::with('user', 'adherent')->orderByDesc('id');

        if ($request->input('user_id')) {
            $requete->where('user_id', $request->input('user_id'));
        }
        if ($request->input('action')) {
            $requete->where('action', $request->input('action'));
        }
        if ($request->input('du')) {
            $requete->whereDate('created_at', '>=', $request->input('du'));
        }
        if ($request->input('au')) {
            $requete->whereDate('created_at', '<=', $request->input('au'));
        }

        $lignes = $requete->paginate(30)->withQueryString();
        $users = User::orderBy('nom')->get();
        $actions = JournalActivite::distinct()->orderBy('action')->pluck('action');

        return view('journal.index', compact('lignes', 'users', 'actions'));
    }
}
