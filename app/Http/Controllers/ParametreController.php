<?php

namespace App\Http\Controllers;

use App\Http\Requests\ParametresRequest;
use App\Services\ParametreService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Module Administration : paramètres (F-PAR-01). */
class ParametreController extends Controller
{
    public function __construct(private ParametreService $service)
    {
    }

    public function index(): View
    {
        return view('admin.parametres', ['valeurs' => $this->service->tous(), 'definitions' => ParametreService::DEFINITIONS]);
    }

    public function update(ParametresRequest $request): RedirectResponse
    {
        foreach ($request->validated() as $cle => $valeur) {
            $this->service->modifier($cle, (int) $valeur);
        }

        return back()->with('succes', 'Paramètres enregistrés.');
    }
}
