<?php

namespace Database\Seeders;

use App\Models\Adherent;
use App\Models\Auteur;
use App\Models\Categorie;
use App\Models\Emprunt;
use App\Models\Exemplaire;
use App\Models\Livre;
use App\Models\Parametre;
use App\Models\User;
use Illuminate\Database\Seeder;

class BibliothequeSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Les règles de la bibliothèque
        $parametres = [
            'max_emprunts' => 3,
            'delai_retrait_heures' => 48,
            'seuil_retard_jours' => 7,
            'duree_exclusion_jours' => 15,
            'nombre_prolongations' => 1,
            'duree_prolongation_jours' => 14,
        ];
        foreach ($parametres as $cle => $valeur) {
            $parametre = new Parametre();
            $parametre->cle = $cle;
            $parametre->valeur = $valeur;
            $parametre->save();
        }

        // 2. Les catégories, avec leur durée de prêt
        $categories = [];
        foreach (['Roman' => 21, 'Informatique' => 14, 'Histoire' => 14, 'Philosophie' => 21, 'Sciences' => 14] as $nom => $jours) {
            $categorie = new Categorie();
            $categorie->nom = $nom;
            $categorie->duree_pret_jours = $jours;
            $categorie->save();
            $categories[$nom] = $categorie->id;
        }

        // 3. Les livres : cote, titre, auteurs, catégorie, année, nombre d'exemplaires
        $livres = [
            ['ROM-001', 'Les Misérables', ['Victor Hugo'], 'Roman', 1862, 2],
            ['ROM-002', "L'Étranger", ['Albert Camus'], 'Roman', 1942, 1],
            ['ROM-003', 'La Peste', ['Albert Camus'], 'Roman', 1947, 2],
            ['INF-001', 'The C Programming Language', ['Brian Kernighan', 'Dennis Ritchie'], 'Informatique', 1978, 2],
            ['INF-002', 'Clean Code', ['Robert C. Martin'], 'Informatique', 2008, 1],
            ['HIS-001', 'Muqaddima', ['Ibn Khaldoun'], 'Histoire', 1377, 1],
            ['ROM-004', 'Notre-Dame de Paris', ['Victor Hugo'], 'Roman', 1831, 1],
            ['ROM-005', 'Le Petit Prince', ['Antoine de Saint-Exupéry'], 'Roman', 1943, 2],
            ['ROM-006', 'Madame Bovary', ['Gustave Flaubert'], 'Roman', 1857, 1],
            ['ROM-007', 'Le Passé simple', ['Driss Chraïbi'], 'Roman', 1954, 1],
            ['ROM-008', "L'Enfant de sable", ['Tahar Ben Jelloun'], 'Roman', 1985, 1],
            ['INF-003', 'Design Patterns', ['Erich Gamma', 'Richard Helm', 'Ralph Johnson', 'John Vlissides'], 'Informatique', 1994, 1],
            ['INF-004', 'The Pragmatic Programmer', ['Andrew Hunt', 'David Thomas'], 'Informatique', 1999, 1],
            ['INF-005', 'Introduction to Algorithms', ['Thomas Cormen', 'Charles Leiserson', 'Ronald Rivest'], 'Informatique', 1990, 2],
            ['HIS-002', 'Rihla', ['Ibn Battuta'], 'Histoire', 1355, 1],
            ['PHI-001', 'La République', ['Platon'], 'Philosophie', null, 1],
            ['PHI-002', 'Discours de la méthode', ['René Descartes'], 'Philosophie', 1637, 1],
            ['SCI-001', 'Une brève histoire du temps', ['Stephen Hawking'], 'Sciences', 1988, 1],
            ['SCI-002', "L'Origine des espèces", ['Charles Darwin'], 'Sciences', 1859, 1],
        ];
        foreach ($livres as [$cote, $titre, $auteurs, $categorie, $annee, $nombre]) {
            $livre = new Livre();
            $livre->cote = $cote;
            $livre->titre = $titre;
            $livre->annee = $annee;
            $livre->categorie_id = $categories[$categorie];
            $livre->save();

            foreach ($auteurs as $nom) {
                $auteur = Auteur::where('nom', $nom)->first();
                if (! $auteur) {
                    $auteur = new Auteur();
                    $auteur->nom = $nom;
                    $auteur->save();
                }
                $livre->auteurs()->attach($auteur->id);
            }

            for ($i = 1; $i <= $nombre; $i++) {
                $exemplaire = new Exemplaire();
                $exemplaire->code_barre = $cote . '-' . $i;
                $exemplaire->livre_id = $livre->id;
                $exemplaire->save();
            }
        }

        // 4. Les adhérents. Le dernier a un mot de passe provisoire.
        $adherents = [
            ['Alami', 'Youssef', 'youssef@biblio.ma', 'Etudiant2026', false],
            ['Bennani', 'Salma', 'salma@biblio.ma', 'Etudiant2026', false],
            ['Idrissi', 'Omar', 'omar@biblio.ma', 'Etudiant2026', false],
            ['Tazi', 'Nora', 'nora@biblio.ma', 'Provisoire1', true],
        ];
        foreach ($adherents as $i => [$nom, $prenom, $email, $password, $provisoire]) {
            $adherent = new Adherent();
            $adherent->numero_adherent = 'ADH-000' . ($i + 1);
            $adherent->nom = $nom;
            $adherent->prenom = $prenom;
            $adherent->email = $email;
            $adherent->password = $password;
            $adherent->doit_changer_mdp = $provisoire;
            $adherent->date_adhesion = today();
            $adherent->save();
        }

        // 5. Trois emprunts : normal, 3 jours de retard, 10 jours de retard
        $this->emprunt('youssef@biblio.ma', 'INF-001-1', 9);
        $this->emprunt('salma@biblio.ma', 'ROM-001-1', -3);
        $this->emprunt('omar@biblio.ma', 'INF-002-1', -10);
    }

    // $jours : retour prévu dans combien de jours (négatif = en retard)
    private function emprunt($email, $code, $jours)
    {
        $exemplaire = Exemplaire::where('code_barre', $code)->first();
        $duree = $exemplaire->livre->categorie->duree_pret_jours;

        $emprunt = new Emprunt();
        $emprunt->date_retour_prevue = today()->addDays($jours);
        $emprunt->date_emprunt = today()->addDays($jours - $duree);
        $emprunt->adherent_id = Adherent::where('email', $email)->first()->id;
        $emprunt->exemplaire_id = $exemplaire->id;
        $emprunt->pret_par = User::first()->id;
        $emprunt->save();

        $exemplaire->statut = 'emprunte';
        $exemplaire->save();
    }
}
