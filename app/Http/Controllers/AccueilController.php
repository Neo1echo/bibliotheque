<?php

namespace App\Http\Controllers;

use App\Models\Adherent;
use App\Models\Emprunt;
use App\Models\Exemplaire;
use App\Models\Livre;
use App\Exports\LivresExport;
use Maatwebsite\Excel\Facades\Excel;

class AccueilController extends Controller
{
    public function index()
    {
        $nbLivres = Livre::count();
        $nbExemplaires = Exemplaire::count();
        $nbAdherents = Adherent::count();
        $nbEnCours = Emprunt::whereNull('date_retour')->count();
        $derniers = Emprunt::latest()->take(5)->get();

        return view('accueil', compact('nbLivres', 'nbExemplaires', 'nbAdherents', 'nbEnCours' , 'derniers'));
    }
    public function exporter()
{
return Excel::download(new LivresExport, 'livres.xlsx');
}
}