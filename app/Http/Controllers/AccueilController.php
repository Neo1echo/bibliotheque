<?php

namespace App\Http\Controllers;

use App\Exports\LivresExport;
use App\Models\Adherent;
use App\Models\Emprunt;
use App\Models\Exemplaire;
use App\Models\Livre;
use App\Models\Reservation;
use App\Models\Sanction;
use Maatwebsite\Excel\Facades\Excel;

class AccueilController extends Controller
{
    // Tableau de bord du personnel
    public function index()
    {
        $nbExclus = Sanction::where('type', 'exclusion')
            ->where('levee', false)
            ->where(function ($requete) {
                $requete->whereNull('date_fin')->orWhereDate('date_fin', '>=', today());
            })
            ->distinct()
            ->count('adherent_id');

        // Chaque chiffre, avec la page qui l'explique
        $chiffres = [
            'emprunts en cours' => [Emprunt::where('statut', 'en_cours')->count(), '/emprunts'],
            'en retard' => [Emprunt::enRetard()->count(), '/emprunts?filtre=retard'],
            'réservations' => [Reservation::actives()->count(), '/reservations'],
            'adhérents exclus' => [$nbExclus, '/sanctions'],
            'adhérents actifs' => [Adherent::where('statut', 'actif')->count(), '/adherents?statut=actif'],
            'livres' => [Livre::count(), '/livres'],
            'exemplaires' => [Exemplaire::count(), '/exemplaires'],
        ];

        $retards = Emprunt::enRetard()->with('adherent', 'exemplaire.livre')->orderBy('date_retour_prevue')->take(5)->get();
        $aRetirer = Reservation::where('statut', 'notifiee')->with('adherent', 'livre', 'exemplaire')->orderBy('date_limite_retrait')->take(5)->get();

        // Les emprunts des 12 derniers mois
        $emprunts = Emprunt::with('exemplaire.livre')
            ->where('date_emprunt', '>=', now()->startOfMonth()->subMonths(11))
            ->get();

        $parMois = [];
        for ($i = 11; $i >= 0; $i--) {
            $mois = now()->startOfMonth()->subMonths($i)->format('m/y');
            $parMois[$mois] = 0;
        }
        foreach ($emprunts as $emprunt) {
            $parMois[$emprunt->date_emprunt->format('m/y')]++;
        }

        // Les 5 livres les plus empruntés
        $topLivres = $emprunts->countBy('exemplaire.livre.titre')->sortDesc()->take(5);

        return view('accueil', compact('chiffres', 'retards', 'aRetirer', 'parMois', 'topLivres'));
    }

    // Télécharger les livres dans un fichier Excel
    public function exporter()
    {
        return Excel::download(new LivresExport, 'livres.xlsx');
    }
}
