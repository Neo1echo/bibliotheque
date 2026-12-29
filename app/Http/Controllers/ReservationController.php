<?php

namespace App\Http\Controllers;

use App\Models\Adherent;
use App\Models\JournalActivite;
use App\Models\Livre;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    // Afficher les réservations actives, puis les anciennes
    public function index()
    {
        $actives = Reservation::actives()->with('adherent', 'livre', 'exemplaire')->orderBy('livre_id')->orderBy('rang')->get();
        $anciennes = Reservation::whereNotIn('statut', ['en_attente', 'notifiee'])->with('adherent', 'livre')->latest()->take(20)->get();
        return view('reservations.index', compact('actives', 'anciennes'));
    }

    // Ouvrir le formulaire
    public function create()
    {
        $adherents = Adherent::where('statut', 'actif')->orderBy('nom')->get();
        $livres = Livre::orderBy('titre')->get();
        return view('reservations.create', compact('adherents', 'livres'));
    }

    // Enregistrer
    public function store(Request $request)
    {
        $request->validate([
            'adherent_id' => 'required|exists:adherents,id',
            'livre_id' => 'required|exists:livres,id',
        ]);

        return DB::transaction(function () use ($request) {
            $adherent = Adherent::findOrFail($request->input('adherent_id'));
            $livre = Livre::lockForUpdate()->findOrFail($request->input('livre_id'));

            $refus = Reservation::motifRefus($adherent, $livre);
            if ($refus) {
                return redirect('/reservations/create')->with('errorMsg', $refus)->withInput();
            }

            Reservation::reserver($adherent, $livre);

            return redirect('/reservations')->with('successMsg', 'Réservation ajoutée.');
        });
    }

    // Passer avant la personne précédente dans la file
    public function monter($id)
    {
        $reservation = Reservation::findOrFail($id);

        $precedente = Reservation::where('livre_id', $reservation->livre_id)
            ->where('statut', 'en_attente')
            ->where('rang', '<', $reservation->rang)
            ->orderByDesc('rang')
            ->first();

        if ($reservation->statut !== 'en_attente' || ! $precedente) {
            return redirect('/reservations')->with('errorMsg', 'Cette réservation ne peut pas monter.');
        }

        // On échange les deux rangs
        $rang = $reservation->rang;
        $reservation->rang = $precedente->rang;
        $precedente->rang = $rang;
        $reservation->save();
        $precedente->save();
        JournalActivite::noter('reservation_deplacee', 'reservations', $id);

        return redirect('/reservations')->with('successMsg', 'File modifiée.');
    }

    // Annuler
    public function annuler($id)
    {
        return DB::transaction(function () use ($id) {
            $reservation = Reservation::lockForUpdate()->findOrFail($id);

            if (! $reservation->estActive()) {
                return redirect('/reservations')->with('errorMsg', "Cette réservation n'est plus active.");
            }

            $reservation->terminer('annulee');

            return redirect('/reservations')->with('successMsg', 'Réservation annulée.');
        });
    }
}
