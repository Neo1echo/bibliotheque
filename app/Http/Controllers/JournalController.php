<?php

namespace App\Http\Controllers;

use App\Http\Requests\JournalFiltreRequest;
use App\Models\JournalActivite;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** F-JRN-02 / F-JRN-03 : consultation en lecture seule, filtres par utilisateur, action et période. */
class JournalController extends Controller
{
    public function index(JournalFiltreRequest $request): View
    {
        $q = JournalActivite::with('user', 'adherent')->latest('created_at')->latest('id');
        if ($request->filled('user_id')) {
            $q->where('user_id', $request->integer('user_id'));
        }
        if ($request->filled('action')) {
            $q->where('action', $request->input('action'));
        }
        if ($request->filled('du')) {
            $q->where('created_at', '>=', $request->date('du')->startOfDay());
        }
        if ($request->filled('au')) {
            $q->where('created_at', '<=', $request->date('au')->endOfDay());
        }

        return view('admin.journal', [
            'lignes' => $q->paginate(30)->withQueryString(),
            'utilisateurs' => User::orderBy('nom')->get(),
            'actions' => JournalActivite::query()->distinct()->orderBy('action')->pluck('action'),
        ]);
    }

    /** F-JRN-01 : enregistrement d'une ligne de journal (écriture seule, RM17). */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'adherent_id' => ['nullable', 'exists:adherents,id'],
            'action' => ['required', 'string', 'max:50'],
            'table_cible' => ['nullable', 'string', 'max:50'],
            'cible_id' => ['nullable', 'integer'],
            'details' => ['nullable', 'string'],
            'adresse_ip' => ['nullable', 'string', 'max:45'],
        ]);

        JournalActivite::create($request->only([
            'user_id', 'adherent_id', 'action', 'table_cible', 'cible_id', 'details', 'adresse_ip',
        ]));

        return back()->with('succes', 'Ligne de journal enregistrée.');
    }
}
