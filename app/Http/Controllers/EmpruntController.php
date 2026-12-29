<?php

namespace App\Http\Controllers;

use App\Models\Adherent;
use App\Models\Emprunt;
use App\Models\Exemplaire;
use App\Models\JournalActivite;
use App\Models\Reservation;
use App\Models\Sanction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EmpruntController extends Controller
{
    // Afficher la liste : en cours, en retard ou terminés
    public function index(Request $request)
    {
        $filtre = $request->input('filtre', 'en_cours');

        if ($filtre === 'retard') {
            $requete = Emprunt::enRetard();
        } elseif ($filtre === 'termines') {
            $requete = Emprunt::where('statut', '!=', 'en_cours');
        } else {
            $requete = Emprunt::where('statut', 'en_cours');
        }

        $emprunts = $requete->with('adherent', 'exemplaire.livre')->orderByDesc('date_emprunt')->get();

        return view('emprunts.index', compact('emprunts', 'filtre'));
    }

    // Ouvrir le formulaire de prêt
    public function create()
    {
        $adherents = Adherent::where('statut', 'actif')->orderBy('nom')->get();
        $exemplaires = Exemplaire::with('livre')->whereIn('statut', ['disponible', 'reserve'])->orderBy('code_barre')->get();
        return view('emprunts.create', compact('adherents', 'exemplaires'));
    }

    // Enregistrer un prêt
    public function store(Request $request)
    {
        $request->validate([
            'adherent_id' => 'required|exists:adherents,id',
            'exemplaire_id' => 'required|exists:exemplaires,id',
            'present' => 'accepted', // RM4
        ], ['present.accepted' => "Confirmez que l'adhérent est présent au guichet."]);

        // RM15 : tout est enregistré, ou rien du tout
        return DB::transaction(function () use ($request) {
            $adherent = Adherent::lockForUpdate()->findOrFail($request->input('adherent_id'));
            $exemplaire = Exemplaire::lockForUpdate()->findOrFail($request->input('exemplaire_id'));

            $refus = Emprunt::motifRefus($adherent, $exemplaire);
            if ($refus) {
                return redirect('/emprunts/create')->with('errorMsg', $refus)->withInput();
            }

            // L'adhérent avait-il réservé ce livre ?
            $reservation = Reservation::actives()
                ->where('adherent_id', $adherent->id)
                ->where('livre_id', $exemplaire->livre_id)
                ->first();

            $emprunt = new Emprunt();
            $emprunt->type = $reservation ? 'reservation' : 'guichet';
            $emprunt->date_emprunt = now();
            $emprunt->date_retour_prevue = today()->addDays($exemplaire->livre->categorie->duree_pret_jours); // RM3
            $emprunt->statut = 'en_cours';
            $emprunt->adherent_id = $adherent->id;
            $emprunt->exemplaire_id = $exemplaire->id;
            $emprunt->pret_par = Auth::id();
            $emprunt->save();

            $exemplaire->statut = 'emprunte';
            $exemplaire->save();

            if ($reservation) {
                $this->honorer($reservation, $exemplaire);
            }

            $retour = $emprunt->date_retour_prevue->format('d/m/Y');
            JournalActivite::noter('pret', 'emprunts', $emprunt->id, "{$exemplaire->code_barre} prêté à {$adherent->numero_adherent}, retour le $retour");

            return redirect('/emprunts')->with('successMsg', "Prêt enregistré. Retour prévu le $retour.");
        });
    }

    // La réservation est terminée : l'adhérent a son livre
    private function honorer($reservation, $exemplaire)
    {
        $misDeCote = $reservation->exemplaire;

        $reservation->statut = 'honoree';
        $reservation->exemplaire_id = $exemplaire->id;
        $reservation->save();

        // S'il a pris un autre exemplaire, celui mis de côté est libéré
        if ($misDeCote && $misDeCote->id !== $exemplaire->id) {
            $misDeCote->liberer();
        }
    }

    // Enregistrer un retour
    public function retourner($id)
    {
        return DB::transaction(function () use ($id) {
            $emprunt = Emprunt::lockForUpdate()->findOrFail($id);

            if ($emprunt->statut !== 'en_cours') {
                return redirect('/emprunts')->with('errorMsg', 'Cet emprunt est déjà terminé.');
            }

            $emprunt->statut = 'rendu';
            $emprunt->date_retour_effective = now();
            $emprunt->retour_par = Auth::id();
            $emprunt->save();

            $emprunt->exemplaire->liberer();   // RM7
            Sanction::pourRetard($emprunt);    // RM9 et RM10

            $jours = $emprunt->joursRetard();
            JournalActivite::noter('retour', 'emprunts', $emprunt->id, "{$emprunt->exemplaire->code_barre} rendu, $jours jour(s) de retard");

            $message = $jours > 0 ? "Retour enregistré avec $jours jour(s) de retard." : 'Retour enregistré.';
            if ($emprunt->exemplaire->statut === 'reserve') {
                $message .= " Mettez cet exemplaire de côté : il est réservé.";
            }

            return redirect('/emprunts')->with('successMsg', $message);
        });
    }

    // Prolonger (RM6)
    public function prolonger($id)
    {
        $emprunt = Emprunt::findOrFail($id);
        $refus = $emprunt->prolonger();

        if ($refus) {
            return redirect('/emprunts')->with('errorMsg', $refus);
        }

        return redirect('/emprunts')->with('successMsg', 'Emprunt prolongé jusqu\'au ' . $emprunt->date_retour_prevue->format('d/m/Y') . '.');
    }

    // Déclarer un livre perdu (RM11)
    public function perdu($id)
    {
        return DB::transaction(function () use ($id) {
            $emprunt = Emprunt::lockForUpdate()->findOrFail($id);

            if ($emprunt->statut !== 'en_cours') {
                return redirect('/emprunts')->with('errorMsg', 'Cet emprunt est déjà terminé.');
            }

            $emprunt->statut = 'perdu';
            $emprunt->date_retour_effective = now();
            $emprunt->retour_par = Auth::id();
            $emprunt->save();

            $emprunt->exemplaire->statut = 'perdu';
            $emprunt->exemplaire->save();

            JournalActivite::noter('perte', 'emprunts', $emprunt->id, $emprunt->exemplaire->code_barre);
            Sanction::exclure($emprunt, "Perte de l'exemplaire " . $emprunt->exemplaire->code_barre);

            return redirect('/emprunts')->with('successMsg', "Perte enregistrée. L'adhérent est exclu.");
        });
    }
}
