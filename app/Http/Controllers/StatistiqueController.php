<?php

namespace App\Http\Controllers;

use App\Http\Requests\RapportRequest;
use App\Models\Adherent;
use App\Models\Categorie;
use App\Models\Emprunt;
use App\Models\Reservation;
use App\Models\Sanction;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Module Statistiques : tableau de bord (F-STA-01, F-STA-02) et rapports CSV (F-STA-03). */
class StatistiqueController extends Controller
{
    public function tableauDeBord(): View
    {
        $indicateurs = [
            'en_cours' => Emprunt::enCours()->count(),
            'retards' => Emprunt::enRetard()->count(),
            'reservations' => Reservation::actives()->count(),
            'actifs' => Adherent::where('statut', 'actif')->count(),
            'exclus' => Adherent::exclus()->count(),
        ];

        // Emprunts par mois sur 12 mois (regroupement en PHP : indépendant du SGBD)
        $debut = now()->startOfMonth()->subMonths(11);
        $parMois = [];
        for ($m = $debut->copy(); $m <= now(); $m->addMonth()) {
            $parMois[$m->format('Y-m')] = 0;
        }
        Emprunt::where('date_emprunt', '>=', $debut)->pluck('date_emprunt')
            ->each(function ($d) use (&$parMois) {
                $k = Carbon::parse($d)->format('Y-m');
                if (isset($parMois[$k])) {
                    $parMois[$k]++;
                }
            });

        $top = DB::table('emprunts')
            ->join('exemplaires', 'exemplaires.id', '=', 'emprunts.exemplaire_id')
            ->join('livres', 'livres.id', '=', 'exemplaires.livre_id')
            ->select('livres.titre', DB::raw('COUNT(*) as total'))
            ->groupBy('livres.id', 'livres.titre')->orderByDesc('total')->limit(8)->get();

        $parCategorie = DB::table('emprunts')
            ->join('exemplaires', 'exemplaires.id', '=', 'emprunts.exemplaire_id')
            ->join('livres', 'livres.id', '=', 'exemplaires.livre_id')
            ->join('categories', 'categories.id', '=', 'livres.categorie_id')
            ->select('categories.nom', DB::raw('COUNT(*) as total'))
            ->groupBy('categories.id', 'categories.nom')->orderByDesc('total')->get();

        return view('gestion.dashboard', [
            'indicateurs' => $indicateurs,
            'graphiques' => [
                'mois' => ['labels' => array_map(fn ($k) => Carbon::createFromFormat('Y-m', $k)->translatedFormat('M Y'), array_keys($parMois)), 'data' => array_values($parMois)],
                'top' => ['labels' => $top->pluck('titre'), 'data' => $top->pluck('total')],
                'categories' => ['labels' => $parCategorie->pluck('nom'), 'data' => $parCategorie->pluck('total')],
            ],
            'retards' => Emprunt::enRetard()->with('adherent', 'exemplaire.livre')->orderBy('date_retour_prevue')->limit(8)->get(),
            'aTraiter' => Reservation::where('statut', Reservation::NOTIFIEE)->with('adherent', 'livre', 'exemplaire')->orderBy('date_limite_retrait')->limit(8)->get(),
            'finsProches' => Sanction::where('type', Sanction::EXCLUSION)->where('levee', false)
                ->whereBetween('date_fin', [today(), today()->addDays(3)])->with('adherent')->orderBy('date_fin')->get(),
        ]);
    }

    private function requeteRapport(RapportRequest $request): Builder
    {
        $du = $request->date('du') ?? now()->startOfMonth();
        $au = $request->date('au') ?? today();
        $q = Emprunt::with('adherent', 'exemplaire.livre.categorie', 'sanctions')
            ->whereBetween('date_emprunt', [$du->copy()->startOfDay(), $au->copy()->endOfDay()])
            ->orderBy('date_emprunt');
        if ($request->filled('categorie_id')) {
            $q->whereHas('exemplaire.livre', fn ($l) => $l->where('categorie_id', $request->integer('categorie_id')));
        }

        return $q;
    }

    public function rapports(RapportRequest $request): View
    {
        $emprunts = $this->requeteRapport($request)->get();

        return view('admin.rapports', [
            'emprunts' => $emprunts->take(200),
            'categories' => Categorie::orderBy('nom')->get(),
            'du' => ($request->date('du') ?? now()->startOfMonth())->format('Y-m-d'),
            'au' => ($request->date('au') ?? today())->format('Y-m-d'),
            'resume' => [
                'total' => $emprunts->count(),
                'rendus' => $emprunts->where('statut', Emprunt::RENDU)->count(),
                'en_cours' => $emprunts->where('statut', Emprunt::EN_COURS)->count(),
                'perdus' => $emprunts->where('statut', Emprunt::PERDU)->count(),
                'retards' => $emprunts->filter(fn ($e) => $this->retardFinal($e) > 0)->count(),
                'reservation' => $emprunts->where('type', 'reservation')->count(),
            ],
        ]);
    }

    private function retardFinal(Emprunt $e): int
    {
        return $e->joursDeRetard($e->date_retour_effective ?? now());
    }

    /** Export CSV natif (point-virgule, UTF-8 avec BOM pour Excel). */
    public function exporter(RapportRequest $request): StreamedResponse
    {
        $q = $this->requeteRapport($request);
        $nom = 'rapport_emprunts_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($q) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['N° emprunt', 'Date emprunt', 'Adhérent', 'N° adhérent', 'Titre', 'Catégorie', 'Code à barres',
                'Type', 'Retour prévu', 'Retour effectif', 'Statut', 'Jours de retard', 'Sanction'], ';');
            $q->chunk(500, function ($lot) use ($out) {
                foreach ($lot as $e) {
                    fputcsv($out, [
                        $e->id, $e->date_emprunt->format('d/m/Y H:i'), $e->adherent->nomComplet(), $e->adherent->numero_adherent,
                        $e->exemplaire->livre->titre, $e->exemplaire->livre->categorie->nom, $e->exemplaire->code_barre,
                        $e->type, $e->date_retour_prevue->format('d/m/Y'), $e->date_retour_effective?->format('d/m/Y H:i') ?? '',
                        $e->statut, $this->retardFinal($e), $e->sanctions->pluck('type')->join(', '),
                    ], ';');
                }
            });
            fclose($out);
        }, $nom, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
