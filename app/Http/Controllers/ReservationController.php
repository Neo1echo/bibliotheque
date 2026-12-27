<?php

namespace App\Http\Controllers;

use App\Models\Adherent;
use App\Models\Livre;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    // Afficher la liste
    public function index()
    {
        $reservations = Reservation::all();
        return view('reservations.index', compact('reservations'));
    }

    // Ouvrir le formulaire vide
    public function create()
    {
        $adherents = Adherent::all();
        $livres = Livre::all();
        return view('reservations.create', compact('adherents', 'livres'));
    }

    // Enregistrer
    public function store(Request $request)
    {
        $request->validate([
            'adherent_id' => 'required|exists:adherents,id',
            'livre_id' => 'required|exists:livres,id',
            'date_reservation' => 'required|date',
        ]);

        $reservation = new Reservation();
        $reservation->adherent_id = $request->input('adherent_id');
        $reservation->livre_id = $request->input('livre_id');
        $reservation->date_reservation = $request->input('date_reservation');
        $reservation->save();

        return redirect('/reservations')->with('successMsg', 'Réservation ajoutée.');
    }

    // Ouvrir le formulaire rempli
    public function edit($id)
    {
        $reservation = Reservation::findOrFail($id);
        $adherents = Adherent::all();
        $livres = Livre::all();
        return view('reservations.edit', compact('reservation', 'adherents', 'livres'));
    }

    // Enregistrer la modification
    public function update(Request $request, $id)
    {
        $request->validate([
            'adherent_id' => 'required|exists:adherents,id',
            'livre_id' => 'required|exists:livres,id',
            'date_reservation' => 'required|date',
        ]);

        $reservation = Reservation::findOrFail($id);
        $reservation->adherent_id = $request->input('adherent_id');
        $reservation->livre_id = $request->input('livre_id');
        $reservation->date_reservation = $request->input('date_reservation');
        $reservation->save();

        return redirect('/reservations')->with('successMsg', 'Réservation modifiée.');
    }

    // Supprimer
    public function destroy($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->delete();

        return redirect('/reservations')->with('successMsg', 'Réservation supprimée.');
    }
}
