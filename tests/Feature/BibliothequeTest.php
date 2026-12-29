<?php

namespace Tests\Feature;

use App\Models\Adherent;
use App\Models\Categorie;
use App\Models\Emprunt;
use App\Models\Exemplaire;
use App\Models\JournalActivite;
use App\Models\Livre;
use App\Models\Notification;
use App\Models\Parametre;
use App\Models\Reservation;
use App\Models\Sanction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Lancer : php artisan test
class BibliothequeTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private $youssef;
    private $salma;
    private $omar;

    protected function setUp(): void
    {
        parent::setUp();

        // On part d'une bibliothèque sans emprunt
        Emprunt::query()->delete();
        Exemplaire::query()->update(['statut' => 'disponible']);

        $this->youssef = Adherent::where('email', 'youssef@biblio.ma')->first();
        $this->salma = Adherent::where('email', 'salma@biblio.ma')->first();
        $this->omar = Adherent::where('email', 'omar@biblio.ma')->first();
    }

    private function admin()
    {
        $this->app['auth']->forgetGuards();
        return $this->actingAs(User::where('role', 'administrateur')->first(), 'web');
    }

    private function biblio()
    {
        $this->app['auth']->forgetGuards();
        return $this->actingAs(User::where('role', 'bibliothecaire')->first(), 'web');
    }

    private function adherent($adherent)
    {
        $this->app['auth']->forgetGuards();
        return $this->actingAs($adherent->fresh(), 'adherent');
    }

    private function ex($code)
    {
        return Exemplaire::where('code_barre', $code)->first();
    }

    private function preter($adherent, $code)
    {
        return $this->biblio()->post('/emprunts', ['adherent_id' => $adherent->id, 'exemplaire_id' => $this->ex($code)->id, 'present' => 1]);
    }

    private function dernierEmprunt()
    {
        return Emprunt::orderByDesc('id')->first();
    }

    public function test_rm1_un_adherent_desactive_ne_peut_pas_emprunter(): void
    {
        $this->biblio()->post("/adherents/{$this->youssef->id}/statut");
        $this->preter($this->youssef, 'ROM-001-1')->assertSessionHas('errorMsg');
        $this->assertSame(0, Emprunt::count());
    }

    public function test_rm2_maximum_trois_emprunts(): void
    {
        foreach (['ROM-001-1', 'ROM-002-1', 'ROM-003-1'] as $code) {
            $this->preter($this->youssef, $code)->assertSessionHas('successMsg');
        }
        $this->preter($this->youssef, 'INF-001-1')->assertSessionHas('errorMsg', "Nombre maximum d'emprunts atteint (3).");

        // La limite vient des paramètres
        $this->admin()->put('/parametres/max_emprunts', ['valeur' => 4]);
        $this->preter($this->youssef, 'INF-001-1')->assertSessionHas('successMsg');
    }

    public function test_rm3_la_date_de_retour_depend_de_la_categorie(): void
    {
        $this->preter($this->youssef, 'ROM-001-1');
        $this->assertTrue($this->dernierEmprunt()->date_retour_prevue->isSameDay(today()->addDays(21)));
        $this->preter($this->youssef, 'INF-001-1');
        $this->assertTrue($this->dernierEmprunt()->date_retour_prevue->isSameDay(today()->addDays(14)));
    }

    public function test_rm4_l_adherent_doit_etre_present(): void
    {
        $this->biblio()->post('/emprunts', ['adherent_id' => $this->youssef->id, 'exemplaire_id' => $this->ex('ROM-001-1')->id])
            ->assertSessionHasErrors('present');
        $this->assertSame(0, Emprunt::count());
    }

    public function test_rm5_un_exemplaire_pour_une_seule_personne(): void
    {
        $this->preter($this->youssef, 'ROM-002-1');
        $this->preter($this->salma, 'ROM-002-1')->assertSessionHas('errorMsg', 'Cet exemplaire est déjà emprunté.');
        $this->assertSame(1, Emprunt::count());
    }

    public function test_rm6_une_seule_prolongation(): void
    {
        $this->preter($this->youssef, 'ROM-002-1');
        $emprunt = $this->dernierEmprunt();
        $avant = $emprunt->date_retour_prevue;

        $this->adherent($this->youssef)->post("/espace/emprunts/{$emprunt->id}/prolonger")->assertSessionHas('successMsg');
        $this->assertTrue($emprunt->fresh()->date_retour_prevue->isSameDay($avant->copy()->addDays(14)));
        $this->adherent($this->youssef)->post("/espace/emprunts/{$emprunt->id}/prolonger")->assertSessionHas('errorMsg');
        $this->assertSame(1, $emprunt->fresh()->nb_prolongations);
    }

    public function test_rm6_pas_de_prolongation_si_quelqu_un_attend_ou_si_retard(): void
    {
        $this->preter($this->youssef, 'ROM-002-1');
        $emprunt = $this->dernierEmprunt();
        $this->adherent($this->salma)->post("/espace/livres/{$emprunt->exemplaire->livre_id}/reserver");
        $this->biblio()->post("/emprunts/{$emprunt->id}/prolonger")->assertSessionHas('errorMsg', 'Prolongation refusée : un autre adhérent attend ce livre.');

        $this->preter($this->omar, 'INF-002-1');
        $this->travel(15)->days();
        $this->biblio()->post('/emprunts/' . $this->dernierEmprunt()->id . '/prolonger')->assertSessionHas('errorMsg', 'Prolongation refusée : le livre est en retard.');
    }

    public function test_rm7_rm16_le_livre_rendu_est_garde_pour_le_premier_de_la_file(): void
    {
        $this->preter($this->youssef, 'ROM-002-1');
        $livre = $this->ex('ROM-002-1')->livre_id;
        $this->adherent($this->salma)->post("/espace/livres/$livre/reserver")->assertSessionHas('successMsg');
        $this->adherent($this->salma)->post("/espace/livres/$livre/reserver")->assertSessionHas('errorMsg');
        $this->adherent($this->omar)->post("/espace/livres/$livre/reserver");
        $this->assertSame([1, 2], Reservation::orderBy('id')->get()->map->place()->all());

        $this->biblio()->post('/emprunts/' . $this->dernierEmprunt()->id . '/retourner');
        $this->assertSame('reserve', $this->ex('ROM-002-1')->statut);
        $this->assertSame('notifiee', Reservation::where('adherent_id', $this->salma->id)->first()->statut);
        $this->assertTrue(Notification::where('adherent_id', $this->salma->id)->where('type', 'disponible')->exists());

        $this->preter($this->omar, 'ROM-002-1')->assertSessionHas('errorMsg', 'Cet exemplaire est mis de côté pour un autre adhérent.');
        $this->preter($this->salma, 'ROM-002-1')->assertSessionHas('successMsg');
        $this->assertSame('reservation', $this->dernierEmprunt()->type);
        $this->assertSame('honoree', Reservation::where('adherent_id', $this->salma->id)->first()->statut);
    }

    public function test_rm8_une_reservation_non_retiree_expire_apres_48_heures(): void
    {
        $livre = $this->ex('ROM-002-1')->livre_id;
        $this->adherent($this->salma)->post("/espace/livres/$livre/reserver");
        $this->adherent($this->omar)->post("/espace/livres/$livre/reserver");
        $this->assertSame('reserve', $this->ex('ROM-002-1')->statut);

        $this->travel(47)->hours();
        $this->artisan('bibliotheque:reservations');
        $this->assertSame('notifiee', Reservation::first()->statut);

        $this->travel(2)->hours();
        $this->artisan('bibliotheque:reservations');
        $this->assertSame('expiree', Reservation::first()->statut);
        $this->assertSame('notifiee', Reservation::where('adherent_id', $this->omar->id)->first()->statut);
    }

    public function test_annuler_libere_l_exemplaire_et_prendre_un_autre_exemplaire_aussi(): void
    {
        $livre = $this->ex('ROM-001-1')->livre_id;
        $this->adherent($this->salma)->post("/espace/livres/$livre/reserver");
        $this->adherent($this->salma)->post('/espace/reservations/' . Reservation::first()->id . '/annuler');
        $this->assertSame('disponible', $this->ex('ROM-001-1')->statut);

        $this->adherent($this->salma)->post("/espace/livres/$livre/reserver");
        $this->preter($this->salma, 'ROM-001-2');
        $this->assertSame('disponible', $this->ex('ROM-001-1')->statut);
        $this->assertSame('emprunte', $this->ex('ROM-001-2')->statut);
    }

    public function test_rm9_retard_leger_un_seul_avertissement(): void
    {
        $this->preter($this->youssef, 'INF-001-1');
        $this->travel(14 + 5)->days();
        $this->artisan('bibliotheque:retards');
        $this->artisan('bibliotheque:retards');
        $this->biblio()->post('/emprunts/' . $this->dernierEmprunt()->id . '/retourner');
        $this->assertSame(['avertissement'], Sanction::pluck('type')->all());
        $this->assertNull($this->youssef->exclusionEnCours());
    }

    public function test_rm9_sept_jours_est_encore_un_retard_leger(): void
    {
        $this->preter($this->youssef, 'INF-001-1');
        $this->travel(14 + 7)->days();
        $this->artisan('bibliotheque:retards');
        $this->assertSame(['avertissement'], Sanction::pluck('type')->all());
        $this->travel(1)->days();
        $this->artisan('bibliotheque:retards');
        $this->assertSame(['avertissement', 'exclusion'], Sanction::orderBy('id')->pluck('type')->all());
    }

    public function test_rm10_rm12_retard_grave_exclusion_de_15_jours_apres_le_retour(): void
    {
        $this->preter($this->youssef, 'INF-001-1');
        $this->travel(14 + 10)->days();
        $this->artisan('bibliotheque:retards');
        $this->assertNull(Sanction::first()->date_fin);
        $this->preter($this->youssef, 'ROM-001-1')->assertSessionHas('errorMsg');

        $this->biblio()->post('/emprunts/' . $this->dernierEmprunt()->id . '/retourner');
        $this->assertSame(1, Sanction::count());
        $this->assertTrue(Sanction::first()->date_fin->isSameDay(today()->addDays(15)));
        $this->adherent($this->youssef)->post('/espace/livres/1/reserver')->assertSessionHas('errorMsg');

        $this->travel(16)->days();
        $this->artisan('bibliotheque:retards');
        $this->assertSame(1, Notification::where('type', 'fin_exclusion')->count());
        $this->preter($this->youssef, 'ROM-001-1')->assertSessionHas('successMsg');
    }

    public function test_rm11_perte(): void
    {
        $this->preter($this->youssef, 'INF-001-1');
        $this->biblio()->post('/emprunts/' . $this->dernierEmprunt()->id . '/perdu');
        $this->assertSame('perdu', $this->dernierEmprunt()->statut);
        $this->assertSame('perdu', $this->ex('INF-001-1')->statut);
        $this->assertTrue($this->youssef->exclusionEnCours()->date_fin->isSameDay(today()->addDays(15)));
        $this->preter($this->salma, 'INF-001-1')->assertSessionHas('errorMsg', 'Cet exemplaire est perdu.');
    }

    public function test_rm11_une_perte_exclut_meme_si_le_retard_avait_ete_pardonne(): void
    {
        $this->preter($this->youssef, 'INF-001-1');
        $this->travel(30)->days();
        $this->artisan('bibliotheque:retards');
        $this->biblio()->put('/sanctions/' . Sanction::first()->id, ['motif_levee' => 'Malade']);
        $this->artisan('bibliotheque:retards');
        $this->assertNull($this->youssef->exclusionEnCours());
        $this->biblio()->post('/emprunts/' . $this->dernierEmprunt()->id . '/perdu');
        $this->assertNotNull($this->youssef->exclusionEnCours());
    }

    public function test_rm13_lever_une_sanction_exige_un_motif(): void
    {
        $this->preter($this->youssef, 'INF-001-1');
        $this->biblio()->post('/emprunts/' . $this->dernierEmprunt()->id . '/perdu');
        $id = Sanction::first()->id;
        $this->biblio()->put("/sanctions/$id", ['motif_levee' => ''])->assertSessionHasErrors('motif_levee');
        $this->biblio()->put("/sanctions/$id", ['motif_levee' => 'Livre remplacé']);
        $sanction = Sanction::first();
        $this->assertTrue($sanction->levee);
        $this->assertNotNull($sanction->levee_par);
        $this->assertNull($this->youssef->exclusionEnCours());
    }

    public function test_rm14_pas_de_suppression_avec_un_historique(): void
    {
        $this->preter($this->youssef, 'ROM-001-1');
        $ex = $this->ex('ROM-001-1');
        $this->biblio()->delete("/exemplaires/{$ex->id}")->assertSessionHas('errorMsg');
        $this->biblio()->delete("/livres/{$ex->livre_id}")->assertSessionHas('errorMsg');
        $this->biblio()->delete("/adherents/{$this->youssef->id}")->assertSessionHas('errorMsg');
        $this->biblio()->delete('/categories/1')->assertSessionHas('errorMsg');
        $this->biblio()->delete('/auteurs/1')->assertSessionHas('errorMsg');
        $this->biblio()->delete('/exemplaires/' . $this->ex('ROM-001-2')->id)->assertSessionHas('successMsg');
    }

    public function test_rm17_le_journal_ne_change_jamais(): void
    {
        $this->preter($this->youssef, 'ROM-001-1');
        $ligne = JournalActivite::where('action', 'pret')->first();
        $this->assertSame('Bibliothécaire', $ligne->acteur());
        $ligne->action = 'autre';
        $ligne->save();
        $ligne->delete();
        $this->assertSame('pret', $ligne->fresh()->action);
    }

    public function test_un_emprunt_termine_ne_se_termine_pas_deux_fois(): void
    {
        $this->preter($this->youssef, 'ROM-002-1');
        $id = $this->dernierEmprunt()->id;
        $this->biblio()->post("/emprunts/$id/retourner")->assertSessionHas('successMsg');
        $this->preter($this->salma, 'ROM-002-1');
        $this->biblio()->post("/emprunts/$id/retourner")->assertSessionHas('errorMsg');
        $this->biblio()->post("/emprunts/$id/perdu")->assertSessionHas('errorMsg');
        $this->assertSame('emprunte', $this->ex('ROM-002-1')->statut);
    }

    public function test_droits_de_chaque_role(): void
    {
        foreach (['/', '/livres', '/emprunts', '/personnel', '/espace'] as $page) {
            $this->get($page)->assertRedirect('/login');
        }
        foreach (['/parametres', '/personnel', '/rapports', '/journal', '/espace'] as $page) {
            $this->biblio()->get($page)->assertForbidden();
        }
        foreach (['/livres', '/emprunts', '/parametres', '/journal'] as $page) {
            $this->adherent($this->youssef)->get($page)->assertForbidden();
        }
        $this->adherent($this->youssef)->get('/')->assertRedirect('/espace');
    }

    public function test_toutes_les_pages_s_ouvrent(): void
    {
        $this->preter($this->youssef, 'ROM-002-1');
        $livre = $this->ex('ROM-002-1')->livre_id;
        $this->adherent($this->salma)->post("/espace/livres/$livre/reserver");
        $this->adherent($this->omar)->post("/espace/livres/$livre/reserver");
        $this->preter($this->youssef, 'INF-001-1');
        $this->biblio()->post('/emprunts/' . $this->dernierEmprunt()->id . '/perdu');

        foreach (['/', '/auteurs', '/auteurs/create', '/auteurs/1/edit', '/categories', '/categories/create', '/categories/1/edit',
            '/adherents', '/adherents?q=ala&statut=actif', '/adherents/create', '/adherents/1', '/adherents/1/edit', '/livres', '/livres?q=camus',
            '/livres/create', '/livres/1/edit', '/exemplaires', '/exemplaires/create', '/exemplaires/1/edit', '/emprunts', '/emprunts?filtre=retard',
            '/emprunts?filtre=termines', '/emprunts/create', '/reservations', '/reservations/create', '/sanctions', '/sanctions/1/edit',
            '/notifications', '/notifications/create', '/parametres', '/parametres/max_emprunts/edit', '/personnel', '/personnel/create',
            '/rapports', '/journal', '/journal?action=pret&du=2026-01-01', '/mot-de-passe', '/livres/export', '/rapports/export'] as $page) {
            $this->admin()->get($page)->assertOk();
        }
        foreach (['/espace', '/espace/catalogue', '/espace/catalogue?q=roman', '/espace/historique', '/espace/notifications', '/espace/profil', '/mot-de-passe'] as $page) {
            $this->adherent($this->youssef)->get($page)->assertOk();
        }
    }

    public function test_un_adherent_ne_touche_pas_aux_donnees_d_un_autre(): void
    {
        $this->preter($this->youssef, 'ROM-002-1');
        $this->adherent($this->youssef)->post('/espace/livres/1/reserver');
        $this->adherent($this->salma)->post('/espace/emprunts/' . $this->dernierEmprunt()->id . '/prolonger')->assertForbidden();
        $this->adherent($this->salma)->post('/espace/reservations/' . Reservation::first()->id . '/annuler')->assertForbidden();
        $this->adherent($this->salma)->put('/espace/profil', ['telephone' => '0600000000', 'statut' => 'desactive', 'email' => 'x@x.ma']);
        $this->assertSame(['0600000000', 'actif', 'salma@biblio.ma'], [$this->salma->fresh()->telephone, $this->salma->fresh()->statut, $this->salma->fresh()->email]);
    }

    public function test_connexion(): void
    {
        $this->post('/login', ['email' => 'youssef@biblio.ma', 'password' => 'Etudiant2026'])->assertRedirect('/espace');
        $this->post('/logout');
        $this->app['auth']->forgetGuards();
        $this->post('/login', ['email' => 'ADMIN@biblio.ma', 'password' => 'Admin2026'])->assertRedirect('/');
        $this->post('/logout');
        $this->app['auth']->forgetGuards();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'biblio@biblio.ma', 'password' => 'faux'])->assertRedirect('/login');
        }
        $this->post('/login', ['email' => 'biblio@biblio.ma', 'password' => 'Biblio2026'])->assertStatus(429);
    }

    public function test_mot_de_passe_provisoire(): void
    {
        $this->post('/login', ['email' => 'nora@biblio.ma', 'password' => 'Provisoire1']);
        $this->get('/espace/catalogue')->assertRedirect('/mot-de-passe');
        $this->put('/mot-de-passe', ['actuel' => 'Provisoire1', 'nouveau' => 'court', 'nouveau_confirmation' => 'court'])->assertSessionHasErrors('nouveau');
        $this->put('/mot-de-passe', ['actuel' => 'Provisoire1', 'nouveau' => 'Nouveau2026', 'nouveau_confirmation' => 'Nouveau2026'])->assertRedirect('/espace');
        $this->get('/espace/catalogue')->assertOk();
    }

    public function test_compte_desactive_pendant_la_session(): void
    {
        $this->post('/login', ['email' => 'youssef@biblio.ma', 'password' => 'Etudiant2026']);
        Adherent::where('id', $this->youssef->id)->update(['statut' => 'desactive']);
        $this->app['auth']->forgetGuards();
        $this->get('/espace')->assertRedirect('/login');
        $this->post('/login', ['email' => 'youssef@biblio.ma', 'password' => 'Etudiant2026'])->assertSessionHas('errorMsg');
    }

    public function test_crud_livre_avec_plusieurs_auteurs_et_isbn(): void
    {
        $donnees = ['cote' => 'X-1', 'titre' => '<b>Test</b>', 'categorie_id' => 1, 'auteurs' => [1, 2], 'isbn' => '9782070360024', 'annee' => 2000];
        $this->biblio()->post('/livres', $donnees)->assertSessionHas('successMsg');
        $livre = Livre::where('cote', 'X-1')->first();
        $this->assertSame(2, $livre->auteurs()->count());
        $this->biblio()->get('/livres')->assertSee('&lt;b&gt;Test', false);
        $this->biblio()->post('/livres', $donnees)->assertSessionHasErrors(['cote', 'isbn']);
        $this->biblio()->put("/livres/{$livre->id}", ['auteurs' => [2], 'isbn' => '123'] + $donnees)->assertSessionHasErrors('isbn');
        $this->biblio()->put("/livres/{$livre->id}", ['auteurs' => [2], 'titre' => 'Nouveau'] + $donnees)->assertSessionHas('successMsg');
        $this->assertSame(1, $livre->auteurs()->count());
        $this->biblio()->delete("/livres/{$livre->id}")->assertSessionHas('successMsg');
    }

    public function test_adherent_cree_avec_email_recoit_un_mot_de_passe(): void
    {
        $this->biblio()->post('/adherents', ['nom' => 'N', 'prenom' => 'P', 'email' => 'admin@biblio.ma'])->assertSessionHasErrors('email');
        $reponse = $this->biblio()->post('/adherents', ['nom' => 'N', 'prenom' => 'P', 'email' => 'np@biblio.ma']);
        $this->assertStringContainsString('Mot de passe provisoire', session('successMsg'));
        $nouveau = Adherent::where('email', 'np@biblio.ma')->first();
        $this->assertSame('ADH-0005', $nouveau->numero_adherent);
        $this->assertTrue($nouveau->doit_changer_mdp);
        $this->biblio()->post('/adherents', ['nom' => 'Sans', 'prenom' => 'Email'])->assertSessionHas('successMsg', 'Adhérent ajouté.');
        $this->biblio()->delete('/adherents/6')->assertSessionHas('successMsg');
    }

    public function test_administrateur_gere_le_personnel_et_les_parametres(): void
    {
        $admin = User::where('role', 'administrateur')->first();
        $this->admin()->post("/personnel/{$admin->id}/statut")->assertSessionHas('errorMsg');
        $this->admin()->post('/personnel', ['nom' => 'Ali', 'email' => 'ali@biblio.ma', 'role' => 'bibliothecaire'])->assertSessionHas('successMsg');
        $this->admin()->put('/parametres/max_emprunts', ['valeur' => 0])->assertSessionHasErrors('valeur');
        $this->admin()->put('/parametres/max_emprunts', ['valeur' => 'trois'])->assertSessionHasErrors('valeur');
        $this->admin()->put('/parametres/nombre_prolongations', ['valeur' => 0])->assertSessionHas('successMsg');
        $this->assertSame(3, Parametre::valeur('max_emprunts'));
    }

    public function test_un_nouvel_exemplaire_va_au_premier_de_la_file_et_on_peut_monter(): void
    {
        $this->preter($this->youssef, 'ROM-002-1');
        $livre = $this->ex('ROM-002-1')->livre_id;
        $this->adherent($this->salma)->post("/espace/livres/$livre/reserver");
        $this->adherent($this->omar)->post("/espace/livres/$livre/reserver");
        $this->biblio()->post('/reservations/' . Reservation::where('adherent_id', $this->omar->id)->first()->id . '/monter');
        $this->biblio()->post('/exemplaires', ['code_barre' => 'NEUF', 'livre_id' => $livre, 'etat' => 'neuf']);
        $this->assertSame('reserve', $this->ex('NEUF')->statut);
        $this->assertSame('notifiee', Reservation::where('adherent_id', $this->omar->id)->first()->statut);
    }
}
