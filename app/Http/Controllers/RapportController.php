<?php

namespace App\Http\Controllers;

use App\Exports\EmpruntsExport;
use App\Models\Categorie;
use App\Models\Emprunt;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class RapportController extends Controller
{
    // Afficher les emprunts d'une période
    public function index(Request $request)
    {
        $emprunts = $this->chercher($request);
        $categories = Categorie::orderBy('nom')->get();

        $du = $request->input('du', now()->startOfMonth()->format('Y-m-d'));
        $au = $request->input('au', now()->format('Y-m-d'));

        return view('rapports.index', compact('emprunts', 'categories', 'du', 'au'));
    }

    // Télécharger les mêmes emprunts en CSV
    public function exporter(Request $request)
    {
        return Excel::download(new EmpruntsExport($this->chercher($request)), 'rapport_emprunts.csv');
    }

    // Les emprunts entre deux dates, et d'une catégorie si elle est choisie
    private function chercher($request)
    {
        $request->validate([
            'du' => 'nullable|date',
            'au' => 'nullable|date|after_or_equal:du',
            'categorie_id' => 'nullable|exists:categories,id',
        ]);

        $requete = Emprunt::with('adherent', 'exemplaire.livre.categorie', 'sanctions')
            ->whereDate('date_emprunt', '>=', $request->input('du') ?? now()->startOfMonth())
            ->whereDate('date_emprunt', '<=', $request->input('au') ?? now())
            ->orderBy('date_emprunt');

        if ($request->input('categorie_id')) {
            $requete->whereRelation('exemplaire.livre', 'categorie_id', $request->input('categorie_id'));
        }

        return $requete->get();
    }
}
