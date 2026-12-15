<?php

namespace Tests;

use App\Models\Adherent;
use App\Models\Auteur;
use App\Models\Categorie;
use App\Models\Emprunt;
use App\Models\Exemplaire;
use App\Models\Livre;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Fabriques de données pour les tests (les tests partent d'une base vide, RefreshDatabase).
 */
abstract class TestCase extends BaseTestCase
{
    private int $seq = 0;

    protected function agent(string $role = User::BIBLIOTHECAIRE, array $attrs = []): User
    {
        $this->seq++;
        $u = new User(['nom' => "Agent {$this->seq}", 'email' => $attrs['email'] ?? "agent{$this->seq}@test.ma"]);
        $u->role = $role;
        $u->mot_de_passe = Hash::make($attrs['mdp'] ?? 'Secret123');
        $u->actif = $attrs['actif'] ?? true;
        $u->doit_changer_mdp = $attrs['doit_changer_mdp'] ?? false;
        $u->save();

        return $u;
    }

    protected function admin(array $attrs = []): User
    {
        return $this->agent(User::ADMIN, $attrs);
    }

    protected function adherent(array $attrs = []): Adherent
    {
        $this->seq++;
        $a = new Adherent([
            'numero_adherent' => $attrs['numero'] ?? sprintf('T-%04d', $this->seq),
            'nom' => $attrs['nom'] ?? "Nom{$this->seq}", 'prenom' => 'Prenom',
            'email' => array_key_exists('email', $attrs) ? $attrs['email'] : "lecteur{$this->seq}@test.ma",
            'date_adhesion' => today()->subYear(),
        ]);
        $a->mot_de_passe = $a->email ? Hash::make($attrs['mdp'] ?? 'Lecteur123') : null;
        $a->doit_changer_mdp = $attrs['doit_changer_mdp'] ?? false;
        $a->statut = $attrs['statut'] ?? 'actif';
        $a->save();

        return $a;
    }

    protected function livre(int $dureePret = 14, int $nbExemplaires = 1, string $titre = 'Livre de test'): Livre
    {
        $this->seq++;
        $cat = Categorie::create(['nom' => "Cat {$this->seq}", 'duree_pret_jours' => $dureePret]);
        $livre = Livre::create(['cote' => "C-{$this->seq}", 'titre' => $titre, 'categorie_id' => $cat->id]);
        $livre->auteurs()->attach(Auteur::create(['nom' => "Auteur {$this->seq}"])->id);
        for ($i = 1; $i <= $nbExemplaires; $i++) {
            $livre->exemplaires()->save(new Exemplaire(['code_barre' => "B{$this->seq}-$i", 'etat' => 'bon']));
        }

        return $livre;
    }

    protected function exemplaire(?Livre $livre = null): Exemplaire
    {
        return ($livre ?? $this->livre())->exemplaires()->firstOrFail();
    }

    /** Crée directement un emprunt en cours (sans passer par le service), par ex. pour simuler un retard. */
    protected function empruntEnCours(Adherent $a, Exemplaire $ex, User $agent, ?Carbon $debut = null, ?Carbon $prevue = null): Emprunt
    {
        $debut ??= now();
        $e = new Emprunt(['adherent_id' => $a->id, 'exemplaire_id' => $ex->id, 'type' => 'guichet',
            'date_emprunt' => $debut, 'date_retour_prevue' => $prevue ?? $debut->copy()->addDays(14)]);
        $e->pret_par = $agent->id;
        $e->save();
        $ex->statut = Exemplaire::EMPRUNTE;
        $ex->save();

        return $e;
    }

    /** Un seul compte connecté à la fois, comme dans le navigateur (le formulaire de connexion est réservé aux invités). */
    protected function commePersonnel(User $u): static
    {
        Auth::forgetGuards();

        return $this->actingAs($u, 'personnel');
    }

    protected function commeAdherent(Adherent $a): static
    {
        Auth::forgetGuards();

        return $this->actingAs($a, 'adherent');
    }
}
