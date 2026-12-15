<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdherentRequest;
use App\Models\Adherent;
use App\Services\JournalService;
use App\Support\MotDePasse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/** Module Adhérents (F-ADH-01 à F-ADH-05, F-AUTH-05, F-AUTH-08). */
class AdherentController extends Controller
{
    public function __construct(private JournalService $journal)
    {
    }

    /** F-ADH-04 : recherche et filtres. */
    public function index(Request $request): View
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'statut' => ['nullable', 'in:actif,desactive'],
            'situation' => ['nullable', 'in:exclu,non_exclu'],
        ]);
        $q = Adherent::query()->withCount(['emprunts as emprunts_en_cours' => fn ($e) => $e->where('statut', 'en_cours')]);
        if ($terme = trim((string) $request->input('q'))) {
            $like = '%'.$terme.'%';
            $q->where(fn ($w) => $w->where('nom', 'like', $like)->orWhere('prenom', 'like', $like)
                ->orWhere('email', 'like', $like)->orWhere('numero_adherent', 'like', $like));
        }
        if ($request->filled('statut')) {
            $q->where('statut', $request->input('statut'));
        }
        if ($request->input('situation') === 'exclu') {
            $q->exclus();
        } elseif ($request->input('situation') === 'non_exclu') {
            $q->nonExclus();
        }

        return view('gestion.adherents.index', [
            'adherents' => $q->orderBy('nom')->orderBy('prenom')->paginate(15)->withQueryString(),
        ]);
    }

    /** Recherche instantanée (fetch) pour le formulaire de prêt. */
    public function rechercheJson(Request $request): JsonResponse
    {
        $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        $like = '%'.trim((string) $request->input('q')).'%';
        $res = Adherent::where('statut', 'actif')
            ->where(fn ($w) => $w->where('nom', 'like', $like)->orWhere('prenom', 'like', $like)->orWhere('numero_adherent', 'like', $like))
            ->orderBy('nom')->limit(8)->get()
            ->map(fn (Adherent $a) => [
                'numero' => $a->numero_adherent,
                'nom' => $a->nomComplet(),
                'emprunts' => $a->empruntsEnCours()->count(),
                'exclu' => $a->estExclu(),
            ]);

        return response()->json($res);
    }

    public function create(): View
    {
        return view('gestion.adherents.form', ['adherent' => new Adherent(['date_adhesion' => today()])]);
    }

    /** F-ADH-01 et F-AUTH-08 : si un e-mail est saisi, un mot de passe provisoire est généré et affiché une seule fois. */
    public function store(AdherentRequest $request): RedirectResponse
    {
        $a = new Adherent($request->validated());
        $mdp = null;
        if ($a->email) {
            $mdp = MotDePasse::provisoire();
            $a->mot_de_passe = Hash::make($mdp);
            $a->doit_changer_mdp = true;
        }
        $a->save();
        $this->journal->enregistrer('creation_adherent', 'adherents', $a->id, $a->numero_adherent);
        if ($mdp) {
            $this->journal->enregistrer('mdp_provisoire', 'adherents', $a->id);
        }

        return redirect()->route('gestion.adherents.show', $a)
            ->with('succes', 'Adhérent créé.')
            ->with('mdp_provisoire', $mdp);
    }

    /** F-ADH-05 : fiche complète. */
    public function show(Adherent $adherent): View
    {
        Gate::authorize('view', $adherent);
        $adherent->load([
            'emprunts' => fn ($q) => $q->with('exemplaire.livre')->latest('date_emprunt'),
            'reservations' => fn ($q) => $q->with('livre')->latest('date_reservation'),
            'sanctions' => fn ($q) => $q->latest('date_debut'),
        ]);

        return view('gestion.adherents.show', ['adherent' => $adherent]);
    }

    public function edit(Adherent $adherent): View
    {
        return view('gestion.adherents.form', ['adherent' => $adherent]);
    }

    public function update(AdherentRequest $request, Adherent $adherent): RedirectResponse
    {
        $adherent->fill($request->validated());
        // Suppression de l'e-mail : le compte en ligne est retiré
        if (! $adherent->email) {
            $adherent->mot_de_passe = null;
        }
        $adherent->save();
        $this->journal->enregistrer('modification_adherent', 'adherents', $adherent->id);

        return redirect()->route('gestion.adherents.show', $adherent)->with('succes', 'Fiche modifiée.');
    }

    /** F-ADH-03 : suppression définitive seulement sans aucun emprunt. */
    public function destroy(Adherent $adherent): RedirectResponse
    {
        if ($adherent->emprunts()->exists()) {
            return back()->with('erreur', 'Suppression refusée : cet adhérent a un historique d’emprunts. Désactivez-le.');
        }
        $id = $adherent->id;
        $numero = $adherent->numero_adherent;
        $adherent->reservations()->delete();
        $adherent->sanctions()->delete();
        $adherent->delete();
        $this->journal->enregistrer('suppression_adherent', 'adherents', $id, $numero);

        return redirect()->route('gestion.adherents.index')->with('succes', 'Adhérent supprimé.');
    }

    public function desactiver(Adherent $adherent): RedirectResponse
    {
        $adherent->statut = 'desactive';
        $adherent->save();
        $this->journal->enregistrer('desactivation_adherent', 'adherents', $adherent->id);

        return back()->with('succes', 'Adhérent désactivé : il ne peut plus se connecter ni emprunter.');
    }

    public function reactiver(Adherent $adherent): RedirectResponse
    {
        $adherent->statut = 'actif';
        $adherent->save();
        $this->journal->enregistrer('reactivation_adherent', 'adherents', $adherent->id);

        return back()->with('succes', 'Adhérent réactivé.');
    }

    /** F-AUTH-05 / F-AUTH-08 : mot de passe provisoire remis au guichet, affiché une seule fois. */
    public function motDePasseProvisoire(Adherent $adherent): RedirectResponse
    {
        if (! $adherent->email) {
            return back()->with('erreur', 'Saisissez d’abord une adresse e-mail sur la fiche.');
        }
        $mdp = MotDePasse::provisoire();
        $adherent->mot_de_passe = Hash::make($mdp);
        $adherent->doit_changer_mdp = true;
        $adherent->save();
        $this->journal->enregistrer('mdp_provisoire', 'adherents', $adherent->id);

        return back()->with('mdp_provisoire', $mdp);
    }
}
