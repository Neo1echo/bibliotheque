<?php

namespace App\Http\Controllers;

use App\Exceptions\RegleMetierException;
use App\Http\Requests\LeveeSanctionRequest;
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
}
