<?php

namespace App\Http\Controllers;

use App\Exceptions\RegleMetierException;
use App\Http\Requests\ProfilRequest;
use App\Models\Adherent;
use App\Models\Emprunt;
use App\Models\Exemplaire;
use App\Models\Livre;
use App\Models\Reservation;
use App\Services\EmpruntService;
use App\Services\JournalService;
use App\Services\ParametreService;
use App\Services\ReservationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Espace adhérent (F-ESP-01, F-ESP-02). L'adhérent est toujours lu dans la session (SEC-11).
 */
class EspaceAdherentController extends Controller
{
    public function __construct(
        private ReservationService $reservations,
        private EmpruntService $emprunts,
        private ParametreService $parametres,
        private JournalService $journal,
    ) {
    }

    private function moi(): Adherent
    {
        return Auth::guard('adherent')->user();
    }

    public function tableau(): View
    {
        $a = $this->moi();

        return view('espace.accueil', [
            'adherent' => $a,
            'emprunts' => $a->empruntsEnCours()->with('exemplaire.livre')->orderBy('date_retour_prevue')->get(),
            'reservations' => $a->reservations()->actives()->with('livre')->orderBy('date_reservation')->get(),
            // Exclusions en cours et avertissements des 30 derniers jours (l'historique complet est sur « Mes sanctions »)
            'sanctions' => $a->sanctions()->actives()
                ->where(fn ($q) => $q->where('type', 'exclusion')->orWhereDate('date_debut', '>=', today()->subDays(30)))
                ->orderByDesc('date_debut')->get(),
            'exclusion' => $a->exclusionEnCours(),
        ]);
    }

    public function catalogue(Request $request): View
    {
        $request->validate(['q' => ['nullable', 'string', 'max:100'], 'critere' => ['nullable', 'in:tout,titre,auteur,categorie,isbn,cote']]);
        $livres = Livre::with('auteurs', 'categorie')
            ->withCount(['exemplaires', 'exemplaires as disponibles_count' => fn ($q) => $q->where('statut', Exemplaire::DISPONIBLE)])
            ->recherche($request->input('q'), $request->input('critere', 'tout'))
            ->orderBy('titre')->paginate(12)->withQueryString();

        return view('espace.catalogue', ['livres' => $livres]);
    }

    public function rechercheJson(Request $request): JsonResponse
    {
        $request->validate(['q' => ['nullable', 'string', 'max:100'], 'critere' => ['nullable', 'in:tout,titre,auteur,categorie,isbn,cote']]);

        return response()->json(CatalogueController::resultatsJson($request, fn (Livre $l) => route('espace.livre', $l)));
    }

    public function livre(Livre $livre): View
    {
        $a = $this->moi();
        $livre->load('auteurs', 'categorie')->loadCount(['exemplaires', 'exemplaires as disponibles_count' => fn ($q) => $q->where('statut', Exemplaire::DISPONIBLE)]);

        return view('espace.livre', [
            'livre' => $livre,
            'maReservation' => Reservation::actives()->where('adherent_id', $a->id)->where('livre_id', $livre->id)->first(),
            'file' => Reservation::where('livre_id', $livre->id)->where('statut', Reservation::EN_ATTENTE)->count(),
            'peutReserver' => $a->peutReserver(),
        ]);
    }

    /** Séquence 3 / T3. */
    public function reserver(Livre $livre): RedirectResponse
    {
        try {
            $r = $this->reservations->reserver($this->moi(), $livre);
        } catch (RegleMetierException $e) {
            return back()->with('erreur', $e->getMessage());
        }
        $msg = $r->statut === Reservation::NOTIFIEE
            ? 'Un exemplaire vous est réservé. Retirez-le au guichet avant le '.$r->date_limite_retrait->format('d/m/Y à H:i').'.'
            : 'Vous êtes inscrit dans la file d’attente, au rang '.$r->positionDansFile().'.';

        return redirect()->route('espace.reservations')->with('succes', $msg);
    }

    public function emprunts(): View
    {
        $a = $this->moi();

        return view('espace.emprunts', [
            'enCours' => $a->empruntsEnCours()->with('exemplaire.livre')->orderBy('date_retour_prevue')->get(),
            'historique' => $a->emprunts()->where('statut', '!=', Emprunt::EN_COURS)->with('exemplaire.livre')->latest('date_emprunt')->paginate(10),
            'maxProlongations' => $this->parametres->lire('nb_prolongations'),
        ]);
    }

    /** TC-15 : l'adhérent A qui ouvre l'emprunt de B reçoit 403 (policy). */
    public function emprunt(Emprunt $emprunt): View
    {
        Gate::forUser($this->moi())->authorize('view', $emprunt);

        return view('espace.emprunt', ['emprunt' => $emprunt->load('exemplaire.livre', 'sanctions')]);
    }

    /** T4 / F-PRT-06 : prolongation en ligne, appliquée immédiatement (D13). */
    public function prolonger(Emprunt $emprunt): RedirectResponse
    {
        Gate::forUser($this->moi())->authorize('prolonger', $emprunt);
        try {
            $e = $this->emprunts->prolonger($emprunt);
        } catch (RegleMetierException $ex) {
            return back()->with('erreur', $ex->getMessage());
        }

        return back()->with('succes', 'Emprunt prolongé : nouvelle date de retour le '.$e->date_retour_prevue->format('d/m/Y').'.');
    }

    public function reservations(): View
    {
        return view('espace.reservations', [
            'reservations' => $this->moi()->reservations()->with('livre')->latest('date_reservation')->paginate(15),
        ]);
    }

    public function annulerReservation(Reservation $reservation): RedirectResponse
    {
        Gate::forUser($this->moi())->authorize('annuler', $reservation);
        try {
            $this->reservations->annuler($reservation);
        } catch (RegleMetierException $ex) {
            return back()->with('erreur', $ex->getMessage());
        }

        return back()->with('succes', 'Réservation annulée.');
    }

    public function sanctions(): View
    {
        return view('espace.sanctions', ['sanctions' => $this->moi()->sanctions()->with('emprunt.exemplaire.livre')->latest('date_debut')->paginate(15)]);
    }

    public function profil(): View
    {
        return view('espace.profil', ['adherent' => $this->moi()]);
    }

    /** SEC-14 : seuls telephone et adresse sont pris en compte. */
    public function modifierProfil(ProfilRequest $request): RedirectResponse
    {
        $a = $this->moi();
        $a->fill($request->validated());
        $a->save();
        $this->journal->enregistrer('modification_profil', 'adherents', $a->id);

        return back()->with('succes', 'Coordonnées mises à jour.');
    }
}
