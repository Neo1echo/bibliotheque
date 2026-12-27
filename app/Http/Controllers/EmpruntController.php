<?php

namespace App\Http\Controllers;

use App\Models\Adherent;
use App\Models\Emprunt;
use App\Models\Exemplaire;
use App\Models\JournalActivite;
use Illuminate\Http\Request;

class EmpruntController extends Controller
{
    // Afficher la liste des emprunts
    public function index()
    {
        $emprunts = Emprunt::all();
        return view('emprunts.index', compact('emprunts'));
    }

    // Ouvrir le formulaire vide
    public function create()
    {
        $adherents = Adherent::all();
        $exemplaires = Exemplaire::where('statut', 'disponible')->get();
        return view('emprunts.create', compact('adherents', 'exemplaires'));
    }

    // Enregistrer un nouvel emprunt
    public function store(Request $request)
    {
        $request->validate([
            'adherent_id' => 'required|exists:adherents,id',
            'exemplaire_id' => 'required|exists:exemplaires,id',
        ]);

        $exemplaire = Exemplaire::findOrFail($request->input('exemplaire_id'));

        // Guard : l'exemplaire ne doit pas déjà être emprunté
        if ($exemplaire->statut === 'emprunte') {
            return redirect('/emprunts')->with('errorMsg', 'Cet exemplaire est déjà emprunté.');
        }

        $emprunt = new Emprunt();
        $emprunt->adherent_id = $request->input('adherent_id');
        $emprunt->exemplaire_id = $request->input('exemplaire_id');
        $emprunt->date_emprunt = now()->format('Y-m-d');
        $emprunt->save();

        // Passer l'exemplaire en statut emprunté
        $exemplaire->statut = 'emprunte';
        $exemplaire->save();

        // Journal d'activité
        JournalActivite::create(['action' => 'pret']);

        return redirect('/emprunts')->with('successMsg', 'Emprunt enregistré.');
    }

    // Retour d'un emprunt
    public function retourner(Request $request, $id)
    {
        $emprunt = Emprunt::findOrFail($id);

        // Guard : l'emprunt ne doit pas déjà être retourné
        if ($emprunt->date_retour !== null) {
            return redirect('/emprunts')->with('errorMsg', 'Cet emprunt est déjà retourné.');
        }

        $emprunt->date_retour = now()->format('Y-m-d');
        $emprunt->save();

        // Remettre l'exemplaire en statut disponible
        $exemplaire = Exemplaire::findOrFail($emprunt->exemplaire_id);
        $exemplaire->statut = 'disponible';
        $exemplaire->save();

        // Journal d'activité
        JournalActivite::create(['action' => 'retour']);

        return redirect('/emprunts')->with('successMsg', 'Retour enregistré.');
    }
}
