<?php

namespace App\Http\Controllers;

use App\Exceptions\RegleMetierException;
use App\Http\Requests\LeveeSanctionRequest;
use App\Models\Adherent;
use App\Models\Sanction;
use App\Services\SanctionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/** Module Sanctions : liste et levée (F-SAN-05, RM13). */
class SanctionController extends Controller
{
    public function __construct(private SanctionService $service)
    {
    }

    public function index(Request $request): View
    {
        $request->validate(['vue' => ['nullable', 'in:actives,toutes']]);
        $vue = $request->input('vue', 'actives');
        $q = Sanction::with('adherent', 'emprunt.exemplaire.livre', 'agentLevee')->latest('date_debut')->latest('id');
        if ($vue === 'actives') {
            $q->actives();
        }

        return view('gestion.sanctions.index', ['sanctions' => $q->paginate(20)->withQueryString(), 'vue' => $vue]);
    }

    public function lever(LeveeSanctionRequest $request, Sanction $sanction): RedirectResponse
    {
        try {
            $this->service->lever($sanction, $request->validated('motif_levee'), Auth::guard('personnel')->user());
        } catch (RegleMetierException $ex) {
            return back()->with('erreur', $ex->getMessage());
        }

        return back()->with('succes', 'Sanction levée.');
    }

    // ---------- CRUD simple ----------

    public function create(): View
    {
        $adherents = Adherent::orderBy('nom')->orderBy('prenom')->get();
        return view('gestion.sanctions.form', compact('adherents'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'adherent_id' => 'required|exists:adherents,id',
            'type' => 'required|in:avertissement,exclusion',
            'motif' => 'required|max:255',
            'date_fin' => 'required|date|after_or_equal:today',
        ]);

        $sanction = new Sanction();
        $sanction->adherent_id = $request->adherent_id;
        $sanction->type = $request->type;
        $sanction->motif = $request->motif;
        $sanction->date_fin = $request->date_fin;
        $sanction->date_debut = today();
        $sanction->levee = false;
        $sanction->save();

        return redirect()->route('gestion.sanctions.index')->with('succes', 'Sanction ajoutée.');
    }

    public function edit(Sanction $sanction): View
    {
        $adherents = Adherent::orderBy('nom')->orderBy('prenom')->get();
        return view('gestion.sanctions.form', compact('sanction', 'adherents'));
    }

    public function update(Request $request, Sanction $sanction): RedirectResponse
    {
        $request->validate([
            'adherent_id' => 'required|exists:adherents,id',
            'type' => 'required|in:avertissement,exclusion',
            'motif' => 'required|max:255',
            'date_fin' => 'required|date|after_or_equal:today',
        ]);

        $sanction->adherent_id = $request->adherent_id;
        $sanction->type = $request->type;
        $sanction->motif = $request->motif;
        $sanction->date_fin = $request->date_fin;
        $sanction->save();

        return redirect()->route('gestion.sanctions.index')->with('succes', 'Sanction modifiée.');
    }

    public function destroy(Sanction $sanction): RedirectResponse
    {
        $sanction->delete();
        return redirect()->route('gestion.sanctions.index')->with('succes', 'Sanction supprimée.');
    }
}
