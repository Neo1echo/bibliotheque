<?php

namespace Tests\Feature;

use App\Models\Adherent;
use App\Models\Auteur;
use App\Models\Categorie;
use App\Models\Emprunt;
use App\Models\Exemplaire;
use App\Models\JournalActivite;
use App\Models\Livre;
use App\Models\Reservation;
use App\Models\Sanction;
use App\Models\User;
use App\Services\ReservationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;
use Tests\TestCase;

/**
 * Tests fonctionnels : scénarios T1 à T18 du cahier des charges (section 6), de bout en bout en HTTP.
 */
class ScenariosTest extends TestCase
{
    use RefreshDatabase;

    #[Test, TestDox('T1 : s’authentifier ; redirection selon le rôle (F-AUTH-02) et régénération de la session (SEC-05)')]
    public function t1(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Connexion');
        $this->admin(['email' => 'admin@test.ma']);
        $this->agent(attrs: ['email' => 'biblio@test.ma']);
        $this->adherent(['email' => 'lecteur@test.ma']);

        foreach ([['admin@test.ma', 'Secret123', 'gestion.dashboard'], ['biblio@test.ma', 'Secret123', 'gestion.dashboard'], ['lecteur@test.ma', 'Lecteur123', 'espace.accueil']] as [$email, $mdp, $cible]) {
            $avant = session()->getId();
            $this->post(route('login.post'), ['email' => $email, 'mot_de_passe' => $mdp])->assertRedirect(route('accueil'));
            $this->assertNotSame($avant, session()->getId(), 'SEC-05 : identifiant de session régénéré');
            $this->get(route('accueil'))->assertRedirect(route($cible));
            $this->post(route('logout'));
        }
        $this->assertSame(3, JournalActivite::where('action', 'connexion')->count());
    }

    #[Test, TestDox('T2 : rechercher un ouvrage par critère et voir la disponibilité')]
    public function t2(): void
    {
        $a = $this->adherent();
        $l = $this->livre(nbExemplaires: 2, titre: 'Programmation PHP');
        $l->auteurs()->sync([Auteur::create(['nom' => 'Salma Idrissi'])->id]);
        $this->livre(titre: 'Analyse réelle');

        $this->commeAdherent($a)->getJson(route('espace.catalogue.recherche', ['q' => 'Idrissi', 'critere' => 'auteur']))
            ->assertOk()->assertJsonCount(1)->assertJsonPath('0.titre', 'Programmation PHP')->assertJsonPath('0.disponibles', 2);
        $this->commeAdherent($a)->get(route('espace.catalogue', ['q' => 'PHP', 'critere' => 'titre']))
            ->assertOk()->assertSee('Programmation PHP')->assertSee('2 disponible(s)')->assertDontSee('Analyse réelle');
        $this->commeAdherent($a)->getJson(route('espace.catalogue.recherche', ['q' => $l->cote, 'critere' => 'cote']))->assertJsonCount(1);
    }

    #[Test, TestDox('T3 : réserver un ouvrage : mise de côté immédiate ou inscription dans la file')]
    public function t3(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        $libre = $this->livre();
        $this->commeAdherent($a)->post(route('espace.reserver', $libre))->assertRedirect(route('espace.reservations'))->assertSessionHas('succes');
        $this->assertSame(Reservation::NOTIFIEE, $a->reservations()->first()->statut);

        $pris = $this->livre();
        $this->empruntEnCours($this->adherent(), $this->exemplaire($pris), $agent);
        $this->commeAdherent($a)->post(route('espace.reserver', $pris))->assertSessionHas('succes', 'Vous êtes inscrit dans la file d’attente, au rang 1.');
        $this->commeAdherent($a)->post(route('espace.reserver', $pris))->assertSessionHas('erreur', 'Vous avez déjà une réservation active sur cet ouvrage.');
    }

    #[Test, TestDox('T4 : prolonger un emprunt en ligne')]
    public function t4(): void
    {
        $a = $this->adherent();
        $e = $this->empruntEnCours($a, $this->exemplaire(), $this->agent());
        $this->commeAdherent($a)->post(route('espace.prolonger', $e))->assertSessionHas('succes');
        $this->assertSame(1, $e->fresh()->nb_prolongations);
    }

    #[Test, TestDox('T5 : consulter son espace et annuler une réservation')]
    public function t5(): void
    {
        $a = $this->adherent();
        $this->empruntEnCours($a, $this->exemplaire($this->livre(titre: 'Mon livre emprunté')), $this->agent());
        $livre = $this->livre(titre: 'Livre réservé');
        $r = app(ReservationService::class)->reserver($a, $livre);

        $this->commeAdherent($a)->get(route('espace.accueil'))->assertOk()->assertSee('Mon livre emprunté')->assertSee('Livre réservé');
        $this->commeAdherent($a)->post(route('espace.reservations.annuler', $r))->assertSessionHas('succes');
        $this->assertSame(Reservation::ANNULEE, $r->fresh()->statut);
        $this->assertSame(Exemplaire::DISPONIBLE, $this->exemplaire($livre)->fresh()->statut);
        // Un autre adhérent ne peut pas annuler cette réservation
        $r2 = app(ReservationService::class)->reserver($a, $livre);
        $this->commeAdherent($this->adherent())->post(route('espace.reservations.annuler', $r2))->assertForbidden();
    }

    #[Test, TestDox('T6 : gérer les adhérents : ajout avec mot de passe provisoire, modification, désactivation, recherche')]
    public function t6(): void
    {
        $agent = $this->agent();
        $r = $this->commePersonnel($agent)->post(route('gestion.adherents.store'), [
            'numero_adherent' => 'ADH-9', 'nom' => 'Alami', 'prenom' => 'Sara', 'email' => 'sara@test.ma', 'date_adhesion' => today()->toDateString(),
        ]);
        $a = Adherent::where('numero_adherent', 'ADH-9')->sole();
        $r->assertRedirect(route('gestion.adherents.show', $a))->assertSessionHas('mdp_provisoire');
        $mdp = session('mdp_provisoire');
        $this->assertTrue(Hash::check($mdp, $a->mot_de_passe), 'SEC-02 : seul le hachage est stocké');
        $this->assertNotSame($mdp, $a->mot_de_passe);
        $this->assertTrue($a->doit_changer_mdp);

        $this->commePersonnel($agent)->put(route('gestion.adherents.update', $a), ['numero_adherent' => 'ADH-9', 'nom' => 'Alami', 'prenom' => 'Sara', 'email' => 'sara@test.ma', 'telephone' => '0600000000', 'date_adhesion' => today()->toDateString()])
            ->assertSessionHas('succes');
        $this->assertSame('0600000000', $a->fresh()->telephone);

        $this->commePersonnel($agent)->get(route('gestion.adherents.index', ['q' => 'Alami']))->assertSee('ADH-9');
        $this->commePersonnel($agent)->post(route('gestion.adherents.desactiver', $a));
        $this->assertSame('desactive', $a->fresh()->statut);
        $this->commePersonnel($agent)->get(route('gestion.adherents.index', ['statut' => 'actif']))->assertDontSee('ADH-9');
    }

    #[Test, TestDox('T7 : gérer le catalogue : saisie d’un ouvrage (ISBN contrôlé), exemplaires, suppression')]
    public function t7(): void
    {
        $agent = $this->agent();
        $cat = Categorie::create(['nom' => 'Informatique', 'duree_pret_jours' => 14]);
        $aut = Auteur::create(['nom' => 'Karim Bennani']);
        $donnees = ['cote' => 'INF-1', 'titre' => 'Algorithmique', 'categorie_id' => $cat->id, 'auteurs' => [$aut->id]];

        $this->commePersonnel($agent)->post(route('gestion.livres.store'), $donnees + ['isbn' => '978-2-07-061275-9'])->assertSessionHasErrors('isbn');
        $this->commePersonnel($agent)->post(route('gestion.livres.store'), $donnees + ['isbn' => '978-2-07-061275-8'])->assertSessionHasNoErrors();
        $livre = Livre::where('cote', 'INF-1')->sole();
        $this->assertSame('9782070612758', $livre->isbn);
        $this->commePersonnel($agent)->post(route('gestion.livres.store'), $donnees + ['isbn' => '9782070612758'])->assertSessionHasErrors(['cote', 'isbn']);

        $this->commePersonnel($agent)->post(route('gestion.exemplaires.store', $livre), ['code_barre' => 'EX-1', 'etat' => 'neuf'])->assertSessionHas('succes');
        $this->commePersonnel($agent)->post(route('gestion.exemplaires.store', $livre), ['code_barre' => 'EX-1', 'etat' => 'bon'])->assertSessionHasErrors('code_barre');
        $this->assertSame(Exemplaire::DISPONIBLE, $livre->exemplaires()->sole()->fresh()->statut);

        $this->commePersonnel($agent)->delete(route('gestion.livres.destroy', $livre))->assertRedirect(route('gestion.livres.index'));
        $this->assertModelMissing($livre);
        $this->assertTrue(JournalActivite::where('action', 'suppression_livre')->exists());
    }

    #[Test, TestDox('T8 : prêt au guichet avec calcul de la date de retour')]
    public function t8(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        $ex = $this->exemplaire($this->livre(21));
        $this->commePersonnel($agent)->get(route('gestion.prets.create', ['numero_adherent' => $a->numero_adherent]))->assertOk()->assertSee('Peut emprunter');
        $this->commePersonnel($agent)->post(route('gestion.prets.store'), ['numero_adherent' => $a->numero_adherent, 'code_barre' => $ex->code_barre, 'adherent_present' => 1])
            ->assertSessionHas('succes');
        $e = Emprunt::sole();
        $this->assertSame(today()->addDays(21)->toDateString(), $e->date_retour_prevue->toDateString());
        $this->assertSame($agent->id, $e->pret_par);
        $this->assertSame('guichet', $e->type);
    }

    #[Test, TestDox('T9 : prêt issu d’une réservation : restitution, mise de côté, retrait confirmé au guichet')]
    public function t9(): void
    {
        $agent = $this->agent();
        $livre = $this->livre();
        $ex = $this->exemplaire($livre);
        $e = $this->empruntEnCours($this->adherent(), $ex, $agent);
        $a = $this->adherent();
        app(ReservationService::class)->reserver($a, $livre);

        $this->commePersonnel($agent)->post(route('gestion.prets.restituer', $e), ['adherent_present' => 1]);
        $r = $a->reservations()->sole();
        $this->assertSame(Reservation::NOTIFIEE, $r->statut);
        $this->commePersonnel($agent)->get(route('gestion.reservations.index'))->assertSee($a->nomComplet());

        $this->commePersonnel($agent)->post(route('gestion.reservations.retrait', $r), [])->assertSessionHas('erreur');
        $this->commePersonnel($agent)->post(route('gestion.reservations.retrait', $r), ['adherent_present' => 1])->assertSessionHas('succes');
        $this->assertSame(Reservation::HONOREE, $r->fresh()->statut);
        $this->assertSame('reservation', $a->emprunts()->sole()->type);
    }

    #[Test, TestDox('T10 : restitution à temps : exemplaire libéré, aucune sanction')]
    public function t10(): void
    {
        $agent = $this->agent();
        $ex = $this->exemplaire();
        $e = $this->empruntEnCours($this->adherent(), $ex, $agent);
        $this->commePersonnel($agent)->get(route('gestion.restitutions.index', ['q' => $ex->code_barre]))->assertSee($ex->code_barre);
        $this->commePersonnel($agent)->post(route('gestion.prets.restituer', $e), ['adherent_present' => 1])->assertSessionHas('succes');
        $this->assertSame(Exemplaire::DISPONIBLE, $ex->fresh()->statut);
        $this->assertSame($agent->id, $e->fresh()->retour_par);
        $this->assertSame(0, Sanction::count());
    }

    #[Test, TestDox('T11 : déclarer une perte')]
    public function t11(): void
    {
        $agent = $this->agent();
        $e = $this->empruntEnCours($this->adherent(), $this->exemplaire(), $agent);
        $this->commePersonnel($agent)->post(route('gestion.prets.perte', $e))->assertSessionHas('avertissement');
        $this->assertSame(Emprunt::PERDU, $e->fresh()->statut);
        $this->assertTrue(JournalActivite::where('action', 'perte')->exists());
    }

    #[Test, TestDox('T12 : gérer les réservations : réordonner la file et annuler')]
    public function t12(): void
    {
        $agent = $this->agent();
        $livre = $this->livre();
        $this->empruntEnCours($this->adherent(), $this->exemplaire($livre), $agent);
        $svc = app(ReservationService::class);
        $r1 = $svc->reserver($this->adherent(), $livre);
        $r2 = $svc->reserver($this->adherent(), $livre);

        $this->commePersonnel($agent)->post(route('gestion.reservations.deplacer', $r2), ['sens' => 'haut']);
        $this->assertSame([2, 1], [$r1->fresh()->positionDansFile(), $r2->fresh()->positionDansFile()]);
        $this->commePersonnel($agent)->post(route('gestion.reservations.annuler', $r2))->assertSessionHas('succes');
        $this->assertSame(1, $r1->fresh()->positionDansFile());
    }

    #[Test, TestDox('T13 : lever une sanction avec motif')]
    public function t13(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        $e = $this->empruntEnCours($a, $this->exemplaire(), $agent);
        $this->commePersonnel($agent)->post(route('gestion.prets.perte', $e));
        $s = Sanction::sole();
        $this->commePersonnel($agent)->get(route('gestion.sanctions.index'))->assertSee($a->nomComplet());
        $this->commePersonnel($agent)->post(route('gestion.sanctions.lever', $s), ['motif_levee' => 'Livre retrouvé'])->assertSessionHas('succes');
        $this->assertTrue($s->fresh()->levee);
    }

    #[Test, TestDox('T14 : contrôles planifiés : retards, exclusions, fins d’exclusion, expirations')]
    public function t14(): void
    {
        $agent = $this->agent();
        $leger = $this->adherent();
        $grave = $this->adherent();
        $this->empruntEnCours($leger, $this->exemplaire(), $agent, now()->subDays(17), today()->subDays(3));
        $this->empruntEnCours($grave, $this->exemplaire(), $agent, now()->subDays(30), today()->subDays(16));
        $finie = $this->adherent();
        $s = new Sanction();
        $s->adherent_id = $finie->id;
        $s->type = Sanction::EXCLUSION;
        $s->date_debut = today()->subDays(16);
        $s->date_fin = today()->subDay();
        $s->motif = 'test';
        $s->save();

        $this->artisan('bibliotheque:detecter-retards')->expectsOutputToContain('2 sanction(s) créée(s), 1 fin(s)')->assertSuccessful();
        $this->assertTrue($leger->notifications()->where('type', 'retard')->exists());
        $this->assertTrue($grave->notifications()->where('type', 'exclusion')->exists());
        $this->assertTrue($finie->notifications()->where('type', 'fin_exclusion')->exists());
        $this->artisan('bibliotheque:expirer-reservations')->assertSuccessful();
        $this->assertTrue(JournalActivite::whereNull('user_id')->whereNull('adherent_id')->where('action', 'sanction')->exists(), 'Acteur Planificateur');
    }

    #[Test, TestDox('T15 : paramétrer : règles de prêt et comptes du personnel (limites de F-PAR-02)')]
    public function t15(): void
    {
        $admin = $this->admin();
        $this->commePersonnel($admin)->post(route('admin.personnel.store'), ['nom' => 'Nouvel agent', 'email' => 'agent@test.ma', 'role' => 'bibliothecaire'])
            ->assertSessionHas('mdp_provisoire');
        $u = User::where('email', 'agent@test.ma')->sole();
        $this->assertTrue($u->doit_changer_mdp);
        $this->commePersonnel($admin)->post(route('admin.personnel.desactiver', $u))->assertSessionHas('succes');
        $this->assertFalse($u->fresh()->actif);

        $this->commePersonnel($admin)->post(route('admin.personnel.desactiver', $admin))->assertSessionHas('erreur', 'Vous ne pouvez pas désactiver votre propre compte.');
        $autre = $this->admin();
        $this->commePersonnel($autre)->post(route('admin.personnel.desactiver', $admin))->assertSessionHas('succes');
        $this->commePersonnel($autre)->post(route('admin.personnel.desactiver', $autre))->assertSessionHas('erreur');
        $this->assertTrue($autre->fresh()->actif, 'Le dernier administrateur actif ne peut pas être désactivé');
    }

    #[Test, TestDox('T16 : consulter les rapports et exporter en CSV')]
    public function t16(): void
    {
        $admin = $this->admin();
        $a = $this->adherent(['nom' => 'Bennis']);
        $this->empruntEnCours($a, $this->exemplaire($this->livre(titre: 'Livre du rapport')), $admin);
        $this->commePersonnel($admin)->get(route('admin.rapports.index'))->assertOk()->assertSee('Livre du rapport');
        $csv = $this->commePersonnel($admin)->get(route('admin.rapports.export', ['du' => today()->subDay()->toDateString(), 'au' => today()->toDateString()]));
        $csv->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $contenu = $csv->streamedContent();
        $this->assertStringContainsString('Livre du rapport', $contenu);
        $this->assertStringContainsString('Bennis', $contenu);
        $this->commePersonnel($this->agent())->get(route('admin.rapports.export'))->assertForbidden();
    }

    #[Test, TestDox('T17 : consulter le journal filtré par utilisateur, action et période')]
    public function t17(): void
    {
        $admin = $this->admin();
        $agent = $this->agent();
        $this->commePersonnel($agent)->post(route('gestion.prets.store'), ['numero_adherent' => $this->adherent()->numero_adherent, 'code_barre' => $this->exemplaire()->code_barre, 'adherent_present' => 1]);
        $this->commePersonnel($admin)->get(route('admin.journal.index', ['user_id' => $agent->id, 'action' => 'pret', 'du' => today()->toDateString(), 'au' => today()->toDateString()]))
            ->assertOk()->assertSee('Exemplaire');
        $this->commePersonnel($admin)->get(route('admin.journal.index', ['du' => today()->addDay()->toDateString()]))->assertSee('Aucune ligne.');
    }

    #[Test, TestDox('T18 : se déconnecter : la session est invalidée')]
    public function t18(): void
    {
        $this->adherent(['email' => 'sortie@test.ma']);
        $this->post(route('login.post'), ['email' => 'sortie@test.ma', 'mot_de_passe' => 'Lecteur123']);
        $this->assertAuthenticated('adherent');
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest('adherent');
        $this->get(route('espace.accueil'))->assertRedirect(route('login'));
        $this->get(route('logout'))->assertStatus(405);
    }
}
