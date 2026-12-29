<?php

namespace App\Http\Controllers;

use App\Models\Adherent;
use App\Models\JournalActivite;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdherentController extends Controller
{
    // Afficher la liste, avec recherche et filtre par statut
    public function index(Request $request)
    {
        $mot = $request->input('q');
        $statut = $request->input('statut');

        $requete = Adherent::where(function ($r) use ($mot) {
            $r->where('nom', 'like', "%$mot%")
                ->orWhere('prenom', 'like', "%$mot%")
                ->orWhere('email', 'like', "%$mot%")
                ->orWhere('numero_adherent', 'like', "%$mot%");
        });

        if ($statut) {
            $requete->where('statut', $statut);
        }

        $adherents = $requete->orderBy('nom')->get();

        return view('adherents.index', compact('adherents', 'mot', 'statut'));
    }

    // La fiche complète d'un adhérent
    public function show($id)
    {
        $adherent = Adherent::with('emprunts.exemplaire.livre', 'reservations.livre', 'sanctions')->findOrFail($id);
        return view('adherents.show', compact('adherent'));
    }

    // Ouvrir le formulaire vide
    public function create()
    {
        return view('adherents.create');
    }

    // Enregistrer
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|max:255',
            'prenom' => 'required|max:255',
            'email' => 'nullable|email|max:255|unique:adherents,email|unique:users,email',
            'telephone' => 'nullable|max:20',
            'adresse' => 'nullable|max:255',
        ]);

        $adherent = new Adherent();
        $this->remplir($adherent, $request);
        $adherent->numero_adherent = 'ADH-' . str_pad(Adherent::max('id') + 1, 4, '0', STR_PAD_LEFT);
        $adherent->date_adhesion = today();
        $adherent->save();

        JournalActivite::noter('ajout_adherent', 'adherents', $adherent->id, $adherent->numero_adherent);

        // Avec un email, l'adhérent peut se connecter : on lui donne un mot de passe provisoire
        if ($adherent->email) {
            return $this->motDePasse($adherent->id);
        }

        return redirect('/adherents/' . $adherent->id)->with('successMsg', 'Adhérent ajouté.');
    }

    // Ouvrir le formulaire rempli
    public function edit($id)
    {
        $adherent = Adherent::findOrFail($id);
        return view('adherents.edit', compact('adherent'));
    }

    // Enregistrer la modification
    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|max:255',
            'prenom' => 'required|max:255',
            'email' => 'nullable|email|max:255|unique:adherents,email,' . $id . '|unique:users,email',
            'telephone' => 'nullable|max:20',
            'adresse' => 'nullable|max:255',
        ]);

        $adherent = Adherent::findOrFail($id);
        $this->remplir($adherent, $request);
        $adherent->save();

        JournalActivite::noter('modification_adherent', 'adherents', $adherent->id, $adherent->numero_adherent);

        return redirect('/adherents/' . $adherent->id)->with('successMsg', 'Adhérent modifié.');
    }

    // Supprimer
    public function destroy($id)
    {
        $adherent = Adherent::findOrFail($id);

        // Un adhérent qui a un historique n'est pas supprimé, on le désactive
        $historique = JournalActivite::where('adherent_id', $id)->exists();
        if ($historique || $adherent->emprunts()->exists() || $adherent->reservations()->exists()) {
            return redirect('/adherents')->with('errorMsg', 'Impossible : cet adhérent a un historique. Vous pouvez le désactiver.');
        }

        $adherent->notifications()->delete();
        $adherent->delete();

        JournalActivite::noter('suppression_adherent', 'adherents', $id, $adherent->numero_adherent);

        return redirect('/adherents')->with('successMsg', 'Adhérent supprimé.');
    }

    // Activer ou désactiver le compte
    public function changerStatut($id)
    {
        $adherent = Adherent::findOrFail($id);
        $adherent->statut = $adherent->statut === 'actif' ? 'desactive' : 'actif';
        $adherent->save();

        JournalActivite::noter('statut_adherent', 'adherents', $id, $adherent->statut);

        return redirect('/adherents/' . $id)->with('successMsg', 'Statut modifié.');
    }

    // Donner un mot de passe provisoire, affiché une seule fois
    public function motDePasse($id)
    {
        $adherent = Adherent::findOrFail($id);

        if (! $adherent->email) {
            return redirect('/adherents/' . $id)->with('errorMsg', "Ajoutez d'abord un email à cet adhérent.");
        }

        $provisoire = Str::password(10, symbols: false);
        $adherent->password = $provisoire;
        $adherent->doit_changer_mdp = true;
        $adherent->save();

        JournalActivite::noter('mot_de_passe_provisoire', 'adherents', $id);

        return redirect('/adherents/' . $id)->with('successMsg', "Mot de passe provisoire de {$adherent->nomComplet()} : $provisoire");
    }

    // Les champs du formulaire, utilisés par store et update
    private function remplir($adherent, $request)
    {
        $adherent->nom = $request->input('nom');
        $adherent->prenom = $request->input('prenom');
        $adherent->email = $request->input('email') ? strtolower($request->input('email')) : null;
        $adherent->telephone = $request->input('telephone');
        $adherent->adresse = $request->input('adresse');
    }
}
