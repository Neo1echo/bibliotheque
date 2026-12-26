<?php

namespace App\Http\Controllers;

use App\Models\Exemplaire;
use App\Models\Livre;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Module Exemplaires : gestion des exemplaires physiques (F-CAT-04, RM14). */
class ExemplaireController extends Controller
{
    public function index(Request $request): View
    {
        $exemplaires = Exemplaire::with('livre')->latest()->paginate(10)->withQueryString();

        return view('gestion.exemplaires.index', compact('exemplaires'));
    }

    public function create(): View
    {
        $livres = Livre::orderBy('titre')->get();

        return view('gestion.exemplaires.create', compact('livres'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'livre_id' => 'required|exists:livres,id',
            'code_barre' => 'required|string|max:50|unique:exemplaires,code_barre',
            'etat' => 'required|in:neuf,bon,abime',
        ]);

        Exemplaire::create($request->only(['livre_id', 'code_barre', 'etat']));

        return redirect()->route('gestion.exemplaires.index')->with('succes', 'Exemplaire ajouté.');
    }

    public function edit(Exemplaire $exemplaire): View
    {
        $livres = Livre::orderBy('titre')->get();

        return view('gestion.exemplaires.edit', compact('exemplaire', 'livres'));
    }

    public function update(Request $request, Exemplaire $exemplaire): RedirectResponse
    {
        $request->validate([
            'livre_id' => 'required|exists:livres,id',
            'code_barre' => 'required|string|max:50|unique:exemplaires,code_barre,'.$exemplaire->id,
            'etat' => 'required|in:neuf,bon,abime',
        ]);

        $exemplaire->update($request->only(['livre_id', 'code_barre', 'etat']));

        return redirect()->route('gestion.exemplaires.index')->with('succes', 'Exemplaire modifié.');
    }

    public function destroy(Exemplaire $exemplaire): RedirectResponse
    {
        try {
            $exemplaire->delete();

            return redirect()->route('gestion.exemplaires.index')->with('succes', 'Exemplaire supprimé.');
        } catch (QueryException $e) {
            return back()->with('erreur', 'Suppression refusée : cet exemplaire est lié à des prêts existants.');
        }
    }
}
