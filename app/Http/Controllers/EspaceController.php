<?php

namespace App\Http\Controllers;

use App\Models\Emprunt;
use App\Models\JournalActivite;
use App\Models\Livre;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

// L'espace personnel d'un adhérent connecté
class EspaceController extends Controller
{
    // L'adhérent connecté
    private function moi()
    {
        return Auth::guard('adherent')->user();
    }

    // Accueil : emprunts et réservations en cours
    public function index()
    {
        $adherent = $this->moi();
        $emprunts = $adherent->emprunts()->with('exemplaire.livre')->where('statut', 'en_cours')->orderBy('date_retour_prevue')->get();
        $reservations = $adherent->reservations()->with('livre')->whereIn('statut', ['en_attente', 'notifiee'])->get();
        $exclusion = $adherent->exclusionEnCours();
        return view('espace.index', compact('adherent', 'emprunts', 'reservations', 'exclusion'));
    }

    // Chercher un livre
    public function catalogue(Request $request)
    {
        $mot = $request->input('q');
        $livres = Livre::rechercher($mot);
        return view('espace.catalogue', compact('livres', 'mot'));
    }

    // Réserver un livre
    public function reserver($id)
    {
        return DB::transaction(function () use ($id) {
            $livre = Livre::lockForUpdate()->findOrFail($id);

            $refus = Reservation::motifRefus($this->moi(), $livre);
            if ($refus) {
                return redirect('/espace/catalogue')->with('errorMsg', $refus);
            }

            $reservation = Reservation::reserver($this->moi(), $livre);

            $message = $reservation->statut === 'notifiee'
                ? 'Un exemplaire vous attend au guichet jusqu\'au ' . $reservation->date_limite_retrait->format('d/m/Y à H:i') . '.'
                : "Vous êtes dans la file d'attente, à la place " . $reservation->place() . '.';

            return redirect('/espace')->with('successMsg', $message);
        });
    }

    // Annuler sa réservation
    public function annuler($id)
    {
        return DB::transaction(function () use ($id) {
            $reservation = Reservation::lockForUpdate()->findOrFail($id);
            $this->verifierProprietaire($reservation);

            if (! $reservation->estActive()) {
                return redirect('/espace')->with('errorMsg', "Cette réservation n'est plus active.");
            }

            $reservation->terminer('annulee');

            return redirect('/espace')->with('successMsg', 'Réservation annulée.');
        });
    }

    // Prolonger son emprunt
    public function prolonger($id)
    {
        $emprunt = Emprunt::findOrFail($id);
        $this->verifierProprietaire($emprunt);

        $refus = $emprunt->prolonger();
        if ($refus) {
            return redirect('/espace')->with('errorMsg', $refus);
        }

        return redirect('/espace')->with('successMsg', 'Emprunt prolongé jusqu\'au ' . $emprunt->date_retour_prevue->format('d/m/Y') . '.');
    }

    // Historique : anciens emprunts et sanctions
    public function historique()
    {
        $emprunts = $this->moi()->emprunts()->with('exemplaire.livre')->where('statut', '!=', 'en_cours')->latest('date_emprunt')->get();
        $sanctions = $this->moi()->sanctions()->latest()->get();
        return view('espace.historique', compact('emprunts', 'sanctions'));
    }

    // Lire ses notifications
    public function notifications()
    {
        $notifications = $this->moi()->notifications()->orderByDesc('id')->get();
        return view('espace.notifications', compact('notifications'));
    }

    // Marquer toutes ses notifications comme lues
    public function toutLu()
    {
        $this->moi()->notifications()->where('lue', false)->update(['lue' => true]);
        return redirect('/espace/notifications')->with('successMsg', 'Notifications marquées comme lues.');
    }

    // Ouvrir son profil
    public function profil()
    {
        $adherent = $this->moi();
        return view('espace.profil', compact('adherent'));
    }

    // Modifier son profil : seulement le téléphone et l'adresse
    public function modifierProfil(Request $request)
    {
        $request->validate([
            'telephone' => 'nullable|max:20',
            'adresse' => 'nullable|max:255',
        ]);

        $adherent = $this->moi();
        $adherent->telephone = $request->input('telephone');
        $adherent->adresse = $request->input('adresse');
        $adherent->save();

        JournalActivite::noter('modification_profil', 'adherents', $adherent->id);

        return redirect('/espace/profil')->with('successMsg', 'Profil modifié.');
    }

    // Un adhérent ne touche jamais aux données d'un autre
    private function verifierProprietaire($element)
    {
        if ($element->adherent_id !== $this->moi()->id) {
            abort(403);
        }
    }
}
