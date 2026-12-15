<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuteurRequest;
use App\Http\Requests\CategorieRequest;
use App\Http\Requests\ExemplaireRequest;
use App\Http\Requests\LivreRequest;
use App\Models\Auteur;
use App\Models\Categorie;
use App\Models\Exemplaire;
use App\Models\Livre;
use App\Services\JournalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Module Catalogue (F-CAT-01 à F-CAT-06, séquence 6). */
class CatalogueController extends Controller
{
    public function __construct(private JournalService $journal)
    {
    }

    public function index(Request $request): View
    {
        $request->validate(['q' => ['nullable', 'string', 'max:100'], 'critere' => ['nullable', 'in:tout,titre,auteur,categorie,isbn,cote']]);
        $livres = Livre::with('auteurs', 'categorie')
            ->withCount(['exemplaires', 'exemplaires as disponibles_count' => fn ($q) => $q->where('statut', Exemplaire::DISPONIBLE)])
            ->recherche($request->input('q'), $request->input('critere', 'tout'))
            ->orderBy('titre')->paginate(15)->withQueryString();

        return view('gestion.livres.index', ['livres' => $livres]);
    }

    /** F-CAT-05 : recherche instantanée (fetch) ; réponse JSON insérée avec textContent (SEC-17). */
    public function rechercheJson(Request $request): JsonResponse
    {
        $request->validate(['q' => ['nullable', 'string', 'max:100'], 'critere' => ['nullable', 'in:tout,titre,auteur,categorie,isbn,cote']]);

        return response()->json(self::resultatsJson($request, fn (Livre $l) => route('gestion.livres.show', $l)));
    }

    public static function resultatsJson(Request $request, callable $url): array
    {
        return Livre::with('auteurs', 'categorie')
            ->withCount(['exemplaires', 'exemplaires as disponibles_count' => fn ($q) => $q->where('statut', Exemplaire::DISPONIBLE)])
            ->recherche($request->input('q'), $request->input('critere', 'tout'))
            ->orderBy('titre')->limit(20)->get()
            ->map(fn (Livre $l) => [
                'titre' => $l->titre,
                'auteurs' => $l->auteurs->pluck('nom')->join(', '),
                'categorie' => $l->categorie->nom,
                'cote' => $l->cote,
                'isbn' => $l->isbn,
                'disponibles' => $l->disponibles_count,
                'total' => $l->exemplaires_count,
                'url' => $url($l),
            ])->all();
    }

    public function create(): View
    {
        return view('gestion.livres.form', ['livre' => new Livre(), 'categories' => Categorie::orderBy('nom')->get(), 'auteurs' => Auteur::orderBy('nom')->get()]);
    }

    public function store(LivreRequest $request): RedirectResponse
    {
        $livre = DB::transaction(function () use ($request) {
            $livre = Livre::create($request->safe()->except('auteurs'));
            $livre->auteurs()->sync($request->validated('auteurs'));

            return $livre;
        });
        $this->journal->enregistrer('creation_livre', 'livres', $livre->id, $livre->cote);

        return redirect()->route('gestion.livres.show', $livre)->with('succes', 'Ouvrage ajouté. Ajoutez maintenant ses exemplaires.');
    }

    public function show(Livre $livre): View
    {
        $livre->load(['auteurs', 'categorie', 'exemplaires.empruntEnCours.adherent',
            'reservations' => fn ($q) => $q->actives()->with('adherent')->orderBy('rang')]);

        return view('gestion.livres.show', ['livre' => $livre]);
    }

    public function edit(Livre $livre): View
    {
        return view('gestion.livres.form', ['livre' => $livre->load('auteurs'), 'categories' => Categorie::orderBy('nom')->get(), 'auteurs' => Auteur::orderBy('nom')->get()]);
    }

    public function update(LivreRequest $request, Livre $livre): RedirectResponse
    {
        DB::transaction(function () use ($request, $livre) {
            $livre->update($request->safe()->except('auteurs'));
            $livre->auteurs()->sync($request->validated('auteurs'));
        });
        $this->journal->enregistrer('modification_livre', 'livres', $livre->id);

        return redirect()->route('gestion.livres.show', $livre)->with('succes', 'Ouvrage modifié.');
    }

    /** RM14 / F-CAT-06 : suppression refusée si un exemplaire est emprunté ou s'il a un historique. */
    public function destroy(Livre $livre): RedirectResponse
    {
        if ($livre->aUnExemplaireEmprunte()) {
            return back()->with('erreur', 'Suppression refusée : un exemplaire de cet ouvrage est actuellement emprunté (RM14).');
        }
        $aHistorique = $livre->exemplaires()->whereHas('emprunts')->exists() || $livre->reservations()->exists();
        if ($aHistorique) {
            return back()->with('erreur', 'Suppression refusée : cet ouvrage a un historique d’emprunts ou de réservations, qui doit être conservé.');
        }
        $id = $livre->id;
        $cote = $livre->cote;
        DB::transaction(function () use ($livre) {
            $livre->exemplaires()->delete();
            $livre->delete();
        });
        $this->journal->enregistrer('suppression_livre', 'livres', $id, $cote);

        return redirect()->route('gestion.livres.index')->with('succes', 'Ouvrage supprimé.');
    }

    public function ajouterExemplaire(ExemplaireRequest $request, Livre $livre): RedirectResponse
    {
        $ex = $livre->exemplaires()->create($request->validated());
        $this->journal->enregistrer('creation_exemplaire', 'exemplaires', $ex->id, $ex->code_barre);

        return back()->with('succes', 'Exemplaire ajouté.');
    }

    public function modifierExemplaire(ExemplaireRequest $request, Exemplaire $exemplaire): RedirectResponse
    {
        $exemplaire->update($request->validated());

        return back()->with('succes', 'Exemplaire modifié.');
    }

    /** RM14 : refus si l'exemplaire est emprunté ; l'historique est conservé. */
    public function supprimerExemplaire(Exemplaire $exemplaire): RedirectResponse
    {
        if ($exemplaire->statut === Exemplaire::EMPRUNTE) {
            return back()->with('erreur', 'Suppression refusée : cet exemplaire est actuellement emprunté (RM14).');
        }
        if ($exemplaire->statut === Exemplaire::RESERVE) {
            return back()->with('erreur', 'Suppression refusée : cet exemplaire est mis de côté pour une réservation.');
        }
        if ($exemplaire->emprunts()->exists()) {
            return back()->with('erreur', 'Suppression refusée : cet exemplaire a un historique d’emprunts, qui doit être conservé.');
        }
        $id = $exemplaire->id;
        $code = $exemplaire->code_barre;
        $exemplaire->delete();
        $this->journal->enregistrer('suppression_exemplaire', 'exemplaires', $id, $code);

        return back()->with('succes', 'Exemplaire supprimé.');
    }

    // ---------- Auteurs (F-CAT-02) ----------
    public function auteurs(): View
    {
        return view('gestion.auteurs', ['auteurs' => Auteur::withCount('livres')->orderBy('nom')->paginate(25)]);
    }

    public function ajouterAuteur(AuteurRequest $request): RedirectResponse
    {
        Auteur::create($request->validated());

        return back()->with('succes', 'Auteur ajouté.');
    }

    public function modifierAuteur(AuteurRequest $request, Auteur $auteur): RedirectResponse
    {
        $auteur->update($request->validated());

        return back()->with('succes', 'Auteur modifié.');
    }

    public function supprimerAuteur(Auteur $auteur): RedirectResponse
    {
        if ($auteur->livres()->exists()) {
            return back()->with('erreur', 'Suppression refusée : cet auteur est lié à des ouvrages.');
        }
        $auteur->delete();

        return back()->with('succes', 'Auteur supprimé.');
    }

    // ---------- Catégories (F-CAT-03) ----------
    public function categories(): View
    {
        return view('gestion.categories', ['categories' => Categorie::withCount('livres')->orderBy('nom')->get()]);
    }

    public function ajouterCategorie(CategorieRequest $request): RedirectResponse
    {
        Categorie::create($request->validated());

        return back()->with('succes', 'Catégorie ajoutée.');
    }

    public function modifierCategorie(CategorieRequest $request, Categorie $categorie): RedirectResponse
    {
        $categorie->update($request->validated());
        $this->journal->enregistrer('modification_parametre', 'categories', $categorie->id, "Durée de prêt : {$categorie->duree_pret_jours} j");

        return back()->with('succes', 'Catégorie modifiée.');
    }

    public function supprimerCategorie(Categorie $categorie): RedirectResponse
    {
        if ($categorie->livres()->exists()) {
            return back()->with('erreur', 'Suppression refusée : la catégorie contient des ouvrages.');
        }
        $categorie->delete();

        return back()->with('succes', 'Catégorie supprimée.');
    }
}
