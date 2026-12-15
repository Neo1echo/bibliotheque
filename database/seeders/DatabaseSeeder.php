<?php

namespace Database\Seeders;

use App\Models\Adherent;
use App\Models\Auteur;
use App\Models\Categorie;
use App\Models\Emprunt;
use App\Models\Exemplaire;
use App\Models\Livre;
use App\Models\Notification;
use App\Models\Reservation;
use App\Models\Sanction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Jeu de données de démonstration (phase P3). Comptes de démonstration :
 *   admin@biblio.ma      / Admin2026     (administrateur)
 *   biblio@biblio.ma     / Biblio2026    (bibliothécaire)
 *   etudiant@biblio.ma   / Etudiant2026  (adhérent)
 *   nouveau@biblio.ma    / Provisoire1   (adhérent, mot de passe provisoire à changer : SEC-07)
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(2026);

        // ---------- Personnel ----------
        $admin = $this->compte('Elbouhali Mohammed Amine', 'admin@biblio.ma', 'Admin2026', User::ADMIN);
        $biblio = $this->compte('Zligui Oussama', 'biblio@biblio.ma', 'Biblio2026', User::BIBLIOTHECAIRE);
        $biblio2 = $this->compte('Ajadigue Marouane', 'guichet@biblio.ma', 'Guichet2026', User::BIBLIOTHECAIRE);
        $agents = [$biblio, $biblio2, $admin];

        // ---------- Catégories (RM3) ----------
        $cats = [];
        foreach (['Informatique' => 14, 'Mathématiques' => 14, 'Réseaux et sécurité' => 14, 'Gestion et économie' => 21, 'Littérature' => 21, 'Dictionnaires et usuels' => 7] as $nom => $duree) {
            $cats[$nom] = Categorie::create(['nom' => $nom, 'duree_pret_jours' => $duree]);
        }

        // ---------- Ouvrages (titres fictifs ou génériques) ----------
        $catalogue = [
            ['INF', 'Informatique', 'Algorithmique et structures de données', ['Karim Bennani'], 'Éditions du Savoir', 2021],
            ['INF', 'Informatique', 'Programmation web avec PHP et Laravel', ['Salma Idrissi', 'Youssef Amrani'], 'Atlas Tech', 2024],
            ['INF', 'Informatique', 'Bases de données relationnelles et SQL', ['Nadia El Fassi'], 'Éditions du Savoir', 2022],
            ['INF', 'Informatique', 'Conception orientée objet avec UML', ['Hicham Tazi'], 'Presses universitaires', 2020],
            ['INF', 'Informatique', 'Méthode Merise : de l’analyse à la base de données', ['Hicham Tazi', 'Laila Berrada'], 'Presses universitaires', 2019],
            ['INF', 'Informatique', 'JavaScript moderne', ['Omar Chraibi'], 'Atlas Tech', 2023],
            ['INF', 'Informatique', 'Systèmes d’exploitation', ['Rachid Alaoui'], 'Éditions du Savoir', 2018],
            ['INF', 'Informatique', 'Génie logiciel et tests', ['Salma Idrissi'], 'Atlas Tech', 2022],
            ['MAT', 'Mathématiques', 'Analyse réelle, cours et exercices', ['Mohamed Kettani'], 'Presses universitaires', 2017],
            ['MAT', 'Mathématiques', 'Algèbre linéaire', ['Mohamed Kettani', 'Imane Lahlou'], 'Presses universitaires', 2019],
            ['MAT', 'Mathématiques', 'Probabilités et statistiques', ['Imane Lahlou'], 'Éditions du Savoir', 2021],
            ['MAT', 'Mathématiques', 'Mathématiques discrètes pour l’informatique', ['Karim Bennani', 'Imane Lahlou'], 'Atlas Tech', 2020],
            ['RES', 'Réseaux et sécurité', 'Réseaux informatiques : principes et protocoles', ['Adil Benjelloun'], 'Atlas Tech', 2021],
            ['RES', 'Réseaux et sécurité', 'Sécurité des applications web', ['Adil Benjelloun', 'Omar Chraibi'], 'Atlas Tech', 2023],
            ['RES', 'Réseaux et sécurité', 'Cryptographie appliquée', ['Rachid Alaoui'], 'Presses universitaires', 2020],
            ['RES', 'Réseaux et sécurité', 'Administration Linux', ['Youssef Amrani'], 'Éditions du Savoir', 2022],
            ['GES', 'Gestion et économie', 'Gestion de projet informatique', ['Laila Berrada'], 'Éditions Horizon', 2021],
            ['GES', 'Gestion et économie', 'Introduction à l’économie', ['Fatima Zahra Ouazzani'], 'Éditions Horizon', 2018],
            ['GES', 'Gestion et économie', 'Comptabilité générale', ['Fatima Zahra Ouazzani'], 'Éditions Horizon', 2019],
            ['GES', 'Gestion et économie', 'Systèmes d’information et organisation', ['Laila Berrada', 'Hicham Tazi'], 'Presses universitaires', 2022],
            ['LIT', 'Littérature', 'Nouvelles de la médina', ['Amina Sefrioui'], 'Éditions Horizon', 2015],
            ['LIT', 'Littérature', 'Le voyageur de l’Atlas', ['Driss Chami'], 'Éditions Horizon', 2017],
            ['LIT', 'Littérature', 'Poèmes du désert', ['Amina Sefrioui'], 'Éditions Horizon', 2012],
            ['LIT', 'Littérature', 'La maison aux volets bleus', ['Driss Chami'], 'Éditions Horizon', 2020],
            ['DIC', 'Dictionnaires et usuels', 'Dictionnaire de l’informatique', ['Collectif'], 'Éditions du Savoir', 2023],
            ['DIC', 'Dictionnaires et usuels', 'Guide de rédaction des mémoires', ['Collectif'], 'Presses universitaires', 2021],
        ];
        $auteurs = [];
        $livres = [];
        foreach ($catalogue as $i => [$prefixe, $cat, $titre, $noms, $editeur, $annee]) {
            $livre = Livre::create([
                'cote' => sprintf('%s-%03d', $prefixe, $i + 1),
                'isbn' => $this->isbn13(9789920000000 + $i * 37),
                'titre' => $titre, 'editeur' => $editeur, 'annee' => $annee, 'categorie_id' => $cats[$cat]->id,
            ]);
            foreach ($noms as $n) {
                $auteurs[$n] ??= Auteur::create(['nom' => $n]);
            }
            $livre->auteurs()->sync(collect($noms)->map(fn ($n) => $auteurs[$n]->id)->all());
            $nb = $prefixe === 'DIC' ? 1 : mt_rand(2, 3);
            for ($k = 1; $k <= $nb; $k++) {
                $ex = new Exemplaire(['code_barre' => sprintf('EX%04d-%d', $i + 1, $k), 'etat' => ['neuf', 'bon', 'bon', 'abime'][mt_rand(0, 3)]]);
                $livre->exemplaires()->save($ex);
            }
            $livres[] = $livre;
        }

        // ---------- Adhérents ----------
        $prenoms = ['Yassine', 'Sara', 'Mehdi', 'Hajar', 'Anas', 'Khadija', 'Ilyas', 'Meryem', 'Reda', 'Salma', 'Hamza', 'Zineb', 'Ayoub', 'Imane', 'Othmane', 'Nour', 'Badr', 'Lina'];
        $noms = ['Alami', 'Bennis', 'Cherkaoui', 'Daoudi', 'El Amrani', 'Fikri', 'Ghazali', 'Hakimi', 'Idrissi', 'Jabri', 'Kabbaj', 'Lamrani', 'Mansouri', 'Naciri', 'Ouali', 'Rami', 'Saidi', 'Tahiri'];
        $adherents = [];
        foreach ($prenoms as $i => $p) {
            $a = new Adherent([
                'numero_adherent' => sprintf('ADH-2026-%03d', $i + 1),
                'nom' => $noms[$i], 'prenom' => $p,
                'telephone' => '06'.mt_rand(10000000, 99999999),
                'adresse' => mt_rand(1, 200).', rue '.['des Orangers', 'Ibn Sina', 'Al Massira', 'Hassan II'][mt_rand(0, 3)].', Casablanca',
                'date_adhesion' => now()->subMonths(mt_rand(2, 18))->toDateString(),
            ]);
            if ($i === 0) {
                $a->email = 'etudiant@biblio.ma';
                $a->mot_de_passe = Hash::make('Etudiant2026');
                $a->doit_changer_mdp = false;
            } elseif ($i === 1) {
                $a->email = 'nouveau@biblio.ma';
                $a->mot_de_passe = Hash::make('Provisoire1');
                $a->doit_changer_mdp = true;
            } elseif ($i % 3 === 0) {
                $a->email = strtolower(str_replace(' ', '', $p.'.'.$noms[$i])).'@etu.biblio.ma';
                $a->mot_de_passe = Hash::make('Lecteur2026');
                $a->doit_changer_mdp = false;
            }
            if ($i === 17) {
                $a->statut = 'desactive';
            }
            $a->save();
            $adherents[] = $a;
        }

        // ---------- Historique des 12 derniers mois (emprunts rendus) ----------
        $exemplaires = Exemplaire::with('livre.categorie')->get();
        for ($n = 0; $n < 140; $n++) {
            $ex = $exemplaires->random();
            $adh = $adherents[mt_rand(0, 16)];
            $debut = now()->subDays(mt_rand(20, 360))->setTime(mt_rand(9, 17), mt_rand(0, 59));
            $prevue = Emprunt::calculerDateRetour($debut, $ex->livre->categorie->duree_pret_jours);
            $retour = $prevue->copy()->addDays(mt_rand(-10, 2))->setTime(mt_rand(9, 17), 0);
            if ($retour->lt($debut)) {
                $retour = $debut->copy()->addDay();
            }
            $e = new Emprunt(['adherent_id' => $adh->id, 'exemplaire_id' => $ex->id, 'type' => mt_rand(0, 5) ? 'guichet' : 'reservation',
                'date_emprunt' => $debut, 'date_retour_prevue' => $prevue]);
            $e->statut = Emprunt::RENDU;
            $e->date_retour_effective = $retour;
            $e->pret_par = $agents[mt_rand(0, 2)]->id;
            $e->retour_par = $agents[mt_rand(0, 2)]->id;
            $e->save();
            $retard = $e->joursDeRetard($retour);
            if ($retard > 0) {
                $s = new Sanction();
                $s->adherent_id = $adh->id;
                $s->emprunt_id = $e->id;
                $s->type = Sanction::AVERTISSEMENT;
                $s->date_debut = $retour->toDateString();
                $s->motif = "Retard de $retard jour(s)";
                $s->save();
            }
        }

        // ---------- Situation actuelle ----------
        $disponibles = fn () => Exemplaire::where('statut', Exemplaire::DISPONIBLE)->inRandomOrder()->first();
        // Emprunts en cours à temps
        foreach ([0, 0, 2, 3, 4, 5, 6, 8, 9, 10] as $idx) {
            $this->empruntEnCours($adherents[$idx], $disponibles(), now()->subDays(mt_rand(1, 6)), $biblio);
        }
        // Retards légers (2 et 5 jours) et un retard grave (12 jours)
        $this->empruntEnCours($adherents[11], $disponibles(), now()->subDays(16), $biblio);
        $this->empruntEnCours($adherents[12], $disponibles(), now()->subDays(19), $biblio2);
        $grave = $this->empruntEnCours($adherents[13], $disponibles(), now()->subDays(26), $biblio);

        // Exclusion en cours (perte déclarée il y a 5 jours)
        $ex = $disponibles();
        $e = $this->empruntEnCours($adherents[14], $ex, now()->subDays(12), $biblio);
        $e->statut = Emprunt::PERDU;
        $e->date_retour_effective = now()->subDays(5);
        $e->retour_par = $biblio->id;
        $e->save();
        $ex->statut = Exemplaire::PERDU;
        $ex->save();
        $s = new Sanction();
        $s->adherent_id = $adherents[14]->id;
        $s->emprunt_id = $e->id;
        $s->type = Sanction::EXCLUSION;
        $s->date_debut = now()->subDays(5)->toDateString();
        $s->date_fin = now()->addDays(10)->toDateString();
        $s->motif = 'Perte de l’exemplaire '.$ex->code_barre;
        $s->save();

        // Réservations : un livre dont tous les exemplaires sont empruntés, avec une file d'attente
        $populaire = $livres[1]; // Programmation web avec PHP et Laravel
        foreach ($populaire->exemplaires()->where('statut', Exemplaire::DISPONIBLE)->get() as $k => $exp) {
            $this->empruntEnCours($adherents[[15, 16, 7][$k] ?? 7], $exp, now()->subDays(3 + $k), $biblio);
        }
        foreach ([0, 3, 6] as $rang => $idx) {
            $r = new Reservation();
            $r->adherent_id = $adherents[$idx]->id;
            $r->livre_id = $populaire->id;
            $r->date_reservation = now()->subDays(2)->addHours($rang);
            $r->rang = $rang + 1;
            $r->statut = Reservation::EN_ATTENTE;
            $r->save();
        }
        // Une réservation notifiée (exemplaire mis de côté) pour l'adhérent de démonstration
        $livreDispo = $livres[2];
        $exr = $livreDispo->exemplaires()->where('statut', Exemplaire::DISPONIBLE)->first();
        $r = new Reservation();
        $r->adherent_id = $adherents[0]->id;
        $r->livre_id = $livreDispo->id;
        $r->exemplaire_id = $exr->id;
        $r->date_reservation = now()->subHours(5);
        $r->rang = 1;
        $r->statut = Reservation::NOTIFIEE;
        $r->date_notification = now()->subHours(5);
        $r->date_limite_retrait = now()->addHours(43);
        $r->save();
        $exr->statut = Exemplaire::RESERVE;
        $exr->save();
        Notification::create(['adherent_id' => $adherents[0]->id, 'type' => 'disponible',
            'message' => "« {$livreDispo->titre} » est disponible au guichet jusqu’au {$r->date_limite_retrait->format('d/m/Y à H:i')}."]);
        Notification::create(['adherent_id' => $adherents[0]->id, 'type' => 'retard',
            'message' => 'Rappel : pensez à rendre vos ouvrages avant la date prévue.']);

        $this->command?->info('Jeu de démonstration créé. Lancez « php artisan bibliotheque:detecter-retards » pour générer les sanctions des retards en cours.');
    }

    private function compte(string $nom, string $email, string $mdp, string $role): User
    {
        $u = new User(['nom' => $nom, 'email' => $email]);
        $u->role = $role;
        $u->mot_de_passe = Hash::make($mdp);
        $u->actif = true;
        $u->doit_changer_mdp = false;
        $u->save();

        return $u;
    }

    private function empruntEnCours(Adherent $a, Exemplaire $ex, $debut, User $agent): Emprunt
    {
        $ex->loadMissing('livre.categorie');
        $e = new Emprunt(['adherent_id' => $a->id, 'exemplaire_id' => $ex->id, 'type' => 'guichet',
            'date_emprunt' => $debut, 'date_retour_prevue' => Emprunt::calculerDateRetour($debut, $ex->livre->categorie->duree_pret_jours)]);
        $e->pret_par = $agent->id;
        $e->save();
        $ex->statut = Exemplaire::EMPRUNTE;
        $ex->save();

        return $e;
    }

    /** ISBN-13 avec clé de contrôle valide, à partir des 12 premiers chiffres. */
    private function isbn13(int $base12): string
    {
        $s = substr((string) $base12, 0, 12);
        $t = 0;
        for ($i = 0; $i < 12; $i++) {
            $t += (int) $s[$i] * ($i % 2 ? 3 : 1);
        }

        return $s.((10 - $t % 10) % 10);
    }
}
