<?php

namespace App\Http\Controllers;

use App\Exceptions\RegleMetierException;
use App\Http\Requests\PresenceRequest;
use App\Models\Adherent;
use App\Models\Livre;
use App\Models\Reservation;
use App\Services\EmpruntService;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/** F-RES-02 : gestion de la file par le personnel. */
class ReservationController extends Controller
{
    public function __construct(private ReservationService $service, private EmpruntService $emprunts)
    {
    }

    public function index(Request $request): View
    {
        $request->validate(['statut' => ['nullable', 'in:actives,notifiee,en_attente']]);
        $livres = Livre::whereHas('reservations', fn ($q) => $q->actives())
            ->with(['reservations' => fn ($q) => $q->actives()->with('adherent', 'exemplaire')->orderByRaw("CASE WHEN statut = 'notifiee' THEN 0 ELSE 1 END")->orderBy('rang')])
            ->orderBy('titre')->paginate(15);

        return view('gestion.reservations.index', ['livres' => $livres]);
    }

    /** Séquence 2, étape 5 : l'adhérent se présente, le prêt est créé avec le type « reservation ». */
    public function confirmerRetrait(PresenceRequest $request, Reservation $reservation): RedirectResponse
    {
        if ($reservation->statut !== Reservation::NOTIFIEE || ! $reservation->exemplaire) {
            return back()->with('erreur', 'Aucun exemplaire n’est mis de côté pour cette réservation.');
        }
        try {
            $e = $this->emprunts->emprunter($reservation->adherent, $reservation->exemplaire, Auth::guard('personnel')->user(), $request->boolean('adherent_present'));
        } catch (RegleMetierException $ex) {
            return back()->with('erreur', $ex->getMessage());
        }

        return back()->with('succes', 'Retrait confirmé : prêt enregistré jusqu’au '.$e->date_retour_prevue->format('d/m/Y').'.');
    }

    public function annuler(Reservation $reservation): RedirectResponse
    {
        try {
            $this->service->annuler($reservation);
        } catch (RegleMetierException $ex) {
            return back()->with('erreur', $ex->getMessage());
        }

        return back()->with('succes', 'Réservation annulée.');
    }

    public function deplacer(Request $request, Reservation $reservation): RedirectResponse
    {
        $request->validate(['sens' => ['required', 'in:haut,bas']]);
        try {
            $this->service->deplacer($reservation, $request->input('sens'));
        } catch (RegleMetierException $ex) {
            return back()->with('erreur', $ex->getMessage());
        }

        return back();
    }

    // ---------- CRUD simple ----------

    public function create(): View
    {
        $adherents = Adherent::orderBy('nom')->orderBy('prenom')->get();
        $livres = Livre::orderBy('titre')->get();
        return view('gestion.reservations.form', compact('adherents', 'livres'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'adherent_id' => 'required|exists:adherents,id',
            'livre_id' => 'required|exists:livres,id',
            'date_reservation' => 'required|date',
        ]);

        $reservation = new Reservation();
        $reservation->adherent_id = $request->adherent_id;
        $reservation->livre_id = $request->livre_id;
        $reservation->date_reservation = $request->date_reservation;
        $reservation->statut = Reservation::EN_ATTENTE;
        $reservation->rang = Reservation::where('livre_id', $request->livre_id)->max('rang') + 1;
        $reservation->save();

        return redirect()->route('gestion.reservations.index')->with('succes', 'Réservation ajoutée.');
    }

    public function edit(Reservation $reservation): View
    {
        $adherents = Adherent::orderBy('nom')->orderBy('prenom')->get();
        $livres = Livre::orderBy('titre')->get();
        return view('gestion.reservations.form', compact('reservation', 'adherents', 'livres'));
    }

    public function update(Request $request, Reservation $reservation): RedirectResponse
    {
        $request->validate([
            'adherent_id' => 'required|exists:adherents,id',
            'livre_id' => 'required|exists:livres,id',
            'date_reservation' => 'required|date',
        ]);

        $reservation->adherent_id = $request->adherent_id;
        $reservation->livre_id = $request->livre_id;
        $reservation->date_reservation = $request->date_reservation;
        $reservation->save();

        return redirect()->route('gestion.reservations.index')->with('succes', 'Réservation modifiée.');
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $reservation->delete();
        return redirect()->route('gestion.reservations.index')->with('succes', 'Réservation supprimée.');
    }
}
