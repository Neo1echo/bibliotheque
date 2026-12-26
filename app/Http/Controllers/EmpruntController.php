<?php

namespace App\Http\Controllers;

use App\Exceptions\RegleMetierException;
use App\Http\Requests\PresenceRequest;
use App\Models\Adherent;
use App\Models\Emprunt;
use App\Models\Exemplaire;
use App\Models\JournalActivite;
use App\Models\Sanction;
use App\Services\EmpruntService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Module Emprunts (F-PRT-01 à F-PRT-09). Le contrôleur ne contient aucune règle métier :
 * il valide la requête et appelle EmpruntService (section 10.1).
 */
class EmpruntController extends Controller
{
    public function __construct(private EmpruntService $service)
    {
    }

    /** F-PRT-07 : prêts en cours / en retard / historique. */
    public function index(Request $request): View
    {
        $request->validate(['vue' => ['nullable', 'in:en_cours,retard,historique'], 'q' => ['nullable', 'string', 'max:100']]);
        $vue = $request->input('vue', 'en_cours');
        $q = Emprunt::with('adherent', 'exemplaire.livre', 'agentPret');
        match ($vue) {
            'retard' => $q->enRetard()->orderBy('date_retour_prevue'),
            'historique' => $q->latest('date_emprunt'),
            default => $q->enCours()->orderBy('date_retour_prevue'),
        };
        if ($terme = trim((string) $request->input('q'))) {
            $like = '%'.$terme.'%';
            $q->where(fn ($w) => $w->whereHas('adherent', fn ($a) => $a->where('nom', 'like', $like)->orWhere('prenom', 'like', $like)->orWhere('numero_adherent', 'like', $like))
                ->orWhereHas('exemplaire', fn ($e) => $e->where('code_barre', 'like', $like)));
        }

        return view('gestion.prets.index', ['emprunts' => $q->paginate(20)->withQueryString(), 'vue' => $vue]);
    }

    public function create(Request $request): View
    {
        $adherent = null;
        $eligibilite = null;
        if ($request->filled('numero_adherent')) {
            $request->validate(['numero_adherent' => ['string', 'max:30']]);
            $adherent = Adherent::where('numero_adherent', $request->input('numero_adherent'))->first();
            if ($adherent) {
                try {
                    $this->service->verifierEligibilite($adherent);
                } catch (RegleMetierException $e) {
                    $eligibilite = $e->getMessage();
                }
            }
        }

        return view('gestion.prets.create', ['adherent' => $adherent, 'eligibilite' => $eligibilite]);
    }

    /** Séquence 1 : prêt au guichet. */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'numero_adherent' => 'required|string|max:30',
            'code_barre' => 'required|string|max:50',
        ]);

        $adherent = Adherent::where('numero_adherent', $request->input('numero_adherent'))->firstOrFail();
        $exemplaire = Exemplaire::where('code_barre', $request->input('code_barre'))->firstOrFail();

        if ($exemplaire->statut === Exemplaire::EMPRUNTE) {
            return back()->withInput()->with('erreur', 'Cet exemplaire est déjà emprunté.');
        }

        $duree = $exemplaire->livre?->categorie?->dureeDePret() ?: 7;

        $emprunt = new Emprunt();
        $emprunt->adherent_id = $adherent->id;
        $emprunt->exemplaire_id = $exemplaire->id;
        $emprunt->type = 'guichet';
        $emprunt->date_emprunt = now();
        $emprunt->date_retour_prevue = now()->addDays($duree);
        $emprunt->pret_par = Auth::guard('personnel')->user()->id;
        $emprunt->save();

        $exemplaire->statut = Exemplaire::EMPRUNTE;
        $exemplaire->save();

        try {
            JournalActivite::create([
                'user_id' => Auth::guard('personnel')->user()->id,
                'adherent_id' => $adherent->id,
                'action' => 'pret',
                'table_cible' => 'emprunts',
                'cible_id' => $emprunt->id,
                'details' => "Prêt de « {$exemplaire->livre->titre} » ({$exemplaire->code_barre}) pour {$adherent->nomComplet()}, retour prévu le {$emprunt->date_retour_prevue->format('d/m/Y')}.",
                'adresse_ip' => $request->ip(),
            ]);
        } catch (\Exception $e) {
            // journal en écriture seule : l'échec ne bloque pas le prêt
        }

        return back()->with('succes', "Prêt enregistré : « {$exemplaire->livre->titre} », retour prévu le {$emprunt->date_retour_prevue->format('d/m/Y')}.");
    }

    public function show(Emprunt $emprunt): View
    {
        return view('gestion.prets.show', ['emprunt' => $emprunt->load('adherent', 'exemplaire.livre', 'agentPret', 'agentRetour', 'sanctions')]);
    }

    /** F-PRT-06 : prolongation au guichet. */
    public function prolonger(Emprunt $emprunt): RedirectResponse
    {
        try {
            $e = $this->service->prolonger($emprunt);
        } catch (RegleMetierException $ex) {
            return back()->with('erreur', $ex->getMessage());
        }

        return back()->with('succes', 'Emprunt prolongé jusqu’au '.$e->date_retour_prevue->format('d/m/Y').'.');
    }

    /** Page « Restitutions » : recherche de l'emprunt par code à barres ou adhérent. */
    public function restitutions(Request $request): View
    {
        $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        $emprunts = collect();
        if ($terme = trim((string) $request->input('q'))) {
            $like = '%'.$terme.'%';
            $emprunts = Emprunt::enCours()->with('adherent', 'exemplaire.livre')
                ->where(fn ($w) => $w->whereHas('exemplaire', fn ($e) => $e->where('code_barre', 'like', $like))
                    ->orWhereHas('adherent', fn ($a) => $a->where('nom', 'like', $like)->orWhere('prenom', 'like', $like)->orWhere('numero_adherent', 'like', $like)))
                ->orderBy('date_retour_prevue')->limit(30)->get();
        }

        return view('gestion.prets.restitutions', ['emprunts' => $emprunts]);
    }

    /** Séquence 4 : restitution, avec affichage du retard et de la sanction. */
    public function restituer(PresenceRequest $request, Emprunt $emprunt): RedirectResponse
    {
        try {
            [$e, $retard, $sanction, $reservation] = $this->service->restituer($emprunt, Auth::guard('personnel')->user(), $request->boolean('adherent_present'));
        } catch (RegleMetierException $ex) {
            return back()->with('erreur', $ex->getMessage());
        }
        $msg = "Restitution enregistrée pour « {$e->exemplaire->livre->titre} ».";
        if ($retard > 0) {
            $msg .= " Retard : $retard jour(s). ";
            $msg .= $sanction?->type === Sanction::EXCLUSION
                ? 'Exclusion jusqu’au '.$sanction->date_fin?->format('d/m/Y').'.'
                : 'Avertissement enregistré.';
        }
        if ($reservation) {
            $msg .= ' Exemplaire mis de côté pour '.$reservation->adherent->nomComplet().' (réservation).';
        }

        return back()->with($retard > 0 ? 'avertissement' : 'succes', $msg);
    }

    /** Séquence 8 : déclaration de perte (RM11). */
    public function declarerPerte(Emprunt $emprunt): RedirectResponse
    {
        try {
            $sanction = $this->service->declarerPerte($emprunt, Auth::guard('personnel')->user());
        } catch (RegleMetierException $ex) {
            return back()->with('erreur', $ex->getMessage());
        }

        return back()->with('avertissement', 'Perte enregistrée. Exclusion jusqu’au '.$sanction->date_fin->format('d/m/Y').'.');
    }

    /** Retour simple : date de retour effective + exemplaire repassé en disponible. */
    public function retourner(Request $request, Emprunt $emprunt): RedirectResponse
    {
        if ($emprunt->statut !== Emprunt::EN_COURS) {
            return back()->with('erreur', 'Cet emprunt est déjà rendu.');
        }

        $emprunt->date_retour_effective = now();
        $emprunt->statut = Emprunt::RENDU;
        $emprunt->retour_par = Auth::guard('personnel')->user()->id;
        $emprunt->save();

        $emprunt->exemplaire->statut = Exemplaire::DISPONIBLE;
        $emprunt->exemplaire->save();

        try {
            JournalActivite::create([
                'user_id' => Auth::guard('personnel')->user()->id,
                'adherent_id' => $emprunt->adherent_id,
                'action' => 'retour',
                'table_cible' => 'emprunts',
                'cible_id' => $emprunt->id,
                'details' => "Retour de « {$emprunt->exemplaire->livre->titre} » ({$emprunt->exemplaire->code_barre}).",
                'adresse_ip' => $request->ip(),
            ]);
        } catch (\Exception $e) {
            // journal en écriture seule : l'échec ne bloque pas le retour
        }

        return back()->with('succes', 'Retour enregistré.');
    }
}
