<?php

namespace Tests\Feature;

use App\Models\Emprunt;
use App\Models\Exemplaire;
use App\Models\JournalActivite;
use App\Models\Livre;
use App\Models\Notification;
use App\Models\Reservation;
use App\Models\Sanction;
use App\Services\ReservationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;
use Tests\TestCase;

/**
 * Cas de test TC-01 à TC-27 du cahier des charges (section 16.2), exécutés de bout en bout
 * par des requêtes HTTP sur l'application (sauf mention).
 */
class CasDeTestTest extends TestCase
{
    use RefreshDatabase;

    #[Test, TestDox('TC-01 : prêt refusé à un adhérent qui a déjà 3 emprunts (RM2)')]
    public function tc01(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        foreach (range(1, 3) as $i) {
            $this->empruntEnCours($a, $this->exemplaire(), $agent);
        }
        $ex = $this->exemplaire();

        $this->commePersonnel($agent)->from(route('gestion.prets.create'))
            ->post(route('gestion.prets.store'), ['numero_adherent' => $a->numero_adherent, 'code_barre' => $ex->code_barre, 'adherent_present' => 1])
            ->assertRedirect()->assertSessionHas('erreur', 'Nombre maximum d’emprunts atteint (3).');
        $this->assertSame(3, $a->emprunts()->count());
    }

    #[Test, TestDox('TC-02 : prêt d’un exemplaire déjà emprunté refusé, statut inchangé (RM5)')]
    public function tc02(): void
    {
        $agent = $this->agent();
        $ex = $this->exemplaire();
        $this->empruntEnCours($this->adherent(), $ex, $agent);
        $b = $this->adherent();

        $this->commePersonnel($agent)->post(route('gestion.prets.store'), ['numero_adherent' => $b->numero_adherent, 'code_barre' => $ex->code_barre, 'adherent_present' => 1])
            ->assertSessionHas('erreur', 'Cet exemplaire est déjà emprunté.');
        $this->assertSame(Exemplaire::EMPRUNTE, $ex->fresh()->statut);
        $this->assertSame(0, $b->emprunts()->count());
    }

    #[Test, TestDox('TC-03 : prêt refusé sans la case « Adhérent présent » (RM4)')]
    public function tc03(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        $ex = $this->exemplaire();

        $this->commePersonnel($agent)->post(route('gestion.prets.store'), ['numero_adherent' => $a->numero_adherent, 'code_barre' => $ex->code_barre])
            ->assertSessionHas('erreur', 'La présence de l’adhérent au guichet doit être confirmée.');
        $this->assertSame(0, Emprunt::count());
        $this->assertSame(Exemplaire::DISPONIBLE, $ex->fresh()->statut);
    }

    #[Test, TestDox('TC-04 : restitution avec 5 jours de retard : avertissement et notification, pas d’exclusion (RM9)')]
    public function tc04(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        $e = $this->empruntEnCours($a, $this->exemplaire(), $agent, now()->subDays(19), today()->subDays(5));

        $this->commePersonnel($agent)->post(route('gestion.prets.restituer', $e), ['adherent_present' => 1])->assertSessionHas('avertissement');

        $this->assertSame(Emprunt::RENDU, $e->fresh()->statut);
        $this->assertSame(1, $a->sanctions()->where('type', Sanction::AVERTISSEMENT)->count());
        $this->assertSame(0, $a->sanctions()->where('type', Sanction::EXCLUSION)->count());
        $this->assertFalse($a->estExclu());
        $this->assertTrue($a->notifications()->where('type', 'retard')->exists());
    }

    #[Test, TestDox('TC-05 : restitution avec 10 jours de retard : exclusion de 15 jours à partir de la restitution (RM10)')]
    public function tc05(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        $e = $this->empruntEnCours($a, $this->exemplaire(), $agent, now()->subDays(24), today()->subDays(10));

        $this->commePersonnel($agent)->post(route('gestion.prets.restituer', $e), ['adherent_present' => 1]);

        $s = $a->sanctions()->where('type', Sanction::EXCLUSION)->first();
        $this->assertNotNull($s);
        $this->assertSame(today()->addDays(15)->toDateString(), $s->date_fin->toDateString());
        $this->assertTrue($a->fresh()->estExclu());
    }

    #[Test, TestDox('TC-06 : deuxième prolongation refusée (RM6)')]
    public function tc06(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        $e = $this->empruntEnCours($a, $this->exemplaire(), $agent);
        $prevue = $e->date_retour_prevue->copy();

        $this->commeAdherent($a)->post(route('espace.prolonger', $e))->assertSessionHas('succes');
        $this->assertSame($prevue->addDays(14)->toDateString(), $e->fresh()->date_retour_prevue->toDateString());

        $this->commeAdherent($a)->post(route('espace.prolonger', $e))
            ->assertSessionHas('erreur', 'Prolongation refusée : nombre maximum de prolongations atteint (1).');
        $this->assertSame(1, $e->fresh()->nb_prolongations);
    }

    #[Test, TestDox('TC-07 : exemplaire réservé non retiré en 48 h : réservation expirée, suivant notifié (RM8, F-RES-03)')]
    public function tc07(): void
    {
        $agent = $this->agent();
        $livre = $this->livre();
        $ex = $this->exemplaire($livre);
        $e = $this->empruntEnCours($this->adherent(), $ex, $agent);
        $premier = $this->adherent();
        $second = $this->adherent();
        $svc = app(ReservationService::class);
        $r1 = $svc->reserver($premier, $livre);
        $r2 = $svc->reserver($second, $livre);
        $this->assertSame(Reservation::EN_ATTENTE, $r1->statut);

        // Restitution : l'exemplaire est mis de côté pour le premier de la file
        $this->commePersonnel($agent)->post(route('gestion.prets.restituer', $e), ['adherent_present' => 1]);
        $this->assertSame(Reservation::NOTIFIEE, $r1->fresh()->statut);
        $this->assertSame(Exemplaire::RESERVE, $ex->fresh()->statut);

        // 49 heures plus tard, la tâche horaire expire la réservation et notifie le suivant
        $this->travel(49)->hours();
        $this->artisan('bibliotheque:expirer-reservations')->assertSuccessful();

        $this->assertSame(Reservation::EXPIREE, $r1->fresh()->statut);
        $this->assertSame(Reservation::NOTIFIEE, $r2->fresh()->statut);
        $this->assertSame($ex->id, $r2->fresh()->exemplaire_id);
        $this->assertTrue($second->notifications()->where('type', 'disponible')->exists());
    }

    #[Test, TestDox('TC-08 : suppression d’un ouvrage dont un exemplaire est emprunté refusée avec motif (RM14)')]
    public function tc08(): void
    {
        $agent = $this->agent();
        $livre = $this->livre();
        $this->empruntEnCours($this->adherent(), $this->exemplaire($livre), $agent);

        $this->commePersonnel($agent)->delete(route('gestion.livres.destroy', $livre))
            ->assertSessionHas('erreur', 'Suppression refusée : un exemplaire de cet ouvrage est actuellement emprunté (RM14).');
        $this->assertModelExists($livre);
    }

    #[Test, TestDox('TC-09 : page d’administration ouverte avec un compte adhérent : 403 (SEC-10)')]
    public function tc09(): void
    {
        $a = $this->adherent();
        $this->commeAdherent($a)->get(route('admin.parametres.index'))->assertForbidden();
        $this->commeAdherent($a)->get(route('gestion.dashboard'))->assertForbidden();
        $this->commeAdherent($a)->get(route('admin.journal.index'))->assertForbidden();
    }

    #[Test, TestDox('TC-10 : recherche « \' OR 1=1 -- » : aucun résultat parasite, requête sans effet (SEC-15)')]
    public function tc10(): void
    {
        $this->livre(titre: 'Algorithmique');
        $this->livre(titre: 'Réseaux');
        $a = $this->adherent();

        $this->commeAdherent($a)->getJson(route('espace.catalogue.recherche', ['q' => "' OR 1=1 --"]))
            ->assertOk()->assertExactJson([]);
        $this->commeAdherent($a)->get(route('espace.catalogue', ['q' => "' OR 1=1 --"]))
            ->assertOk()->assertSee('Aucun ouvrage trouvé.')->assertDontSee('Algorithmique');
        $this->assertSame(2, Livre::count());
    }

    #[Test, TestDox('TC-11 : prolongation refusée quand une réservation est en attente sur l’ouvrage (RM6)')]
    public function tc11(): void
    {
        $agent = $this->agent();
        $livre = $this->livre();
        $a = $this->adherent();
        $e = $this->empruntEnCours($a, $this->exemplaire($livre), $agent);
        app(ReservationService::class)->reserver($this->adherent(), $livre);

        $this->commeAdherent($a)->post(route('espace.prolonger', $e))
            ->assertSessionHas('erreur', 'Prolongation refusée : une réservation est en attente sur cet ouvrage.');
        $this->assertSame(0, $e->fresh()->nb_prolongations);
    }

    #[Test, TestDox('TC-12 : exemplaire mis de côté prêté à un autre adhérent que celui notifié : refus (RM16)')]
    public function tc12(): void
    {
        $agent = $this->agent();
        $livre = $this->livre();
        $ex = $this->exemplaire($livre);
        $notifie = $this->adherent();
        app(ReservationService::class)->reserver($notifie, $livre);
        $this->assertSame(Exemplaire::RESERVE, $ex->fresh()->statut);
        $autre = $this->adherent();

        $this->commePersonnel($agent)->post(route('gestion.prets.store'), ['numero_adherent' => $autre->numero_adherent, 'code_barre' => $ex->code_barre, 'adherent_present' => 1])
            ->assertSessionHas('erreur', 'Cet exemplaire est mis de côté pour un autre adhérent.');

        // L'adhérent notifié, lui, peut l'emprunter : prêt de type « reservation »
        $this->commePersonnel($agent)->post(route('gestion.prets.store'), ['numero_adherent' => $notifie->numero_adherent, 'code_barre' => $ex->code_barre, 'adherent_present' => 1])
            ->assertSessionHas('succes');
        $this->assertSame('reservation', $notifie->emprunts()->first()->type);
        $this->assertSame(Reservation::HONOREE, $notifie->reservations()->first()->statut);
    }

    #[Test, TestDox('TC-13 : levée d’une sanction sans motif refusée, puis enregistrée avec agent, date et motif (RM13)')]
    public function tc13(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        $s = new Sanction();
        $s->adherent_id = $a->id;
        $s->type = Sanction::EXCLUSION;
        $s->date_debut = today();
        $s->date_fin = today()->addDays(15);
        $s->motif = 'Test';
        $s->save();

        $this->commePersonnel($agent)->post(route('gestion.sanctions.lever', $s), ['motif_levee' => ''])->assertSessionHasErrors('motif_levee');
        $this->assertFalse($s->fresh()->levee);

        $this->commePersonnel($agent)->post(route('gestion.sanctions.lever', $s), ['motif_levee' => 'Certificat médical présenté'])->assertSessionHas('succes');
        $s->refresh();
        $this->assertTrue($s->levee);
        $this->assertSame($agent->id, $s->levee_par);
        $this->assertNotNull($s->date_levee);
        $this->assertSame('Certificat médical présenté', $s->motif_levee);
        $this->assertFalse($a->estExclu());
    }

    #[Test, TestDox('TC-14 : page protégée sans être connecté : redirection vers la connexion (SEC-09)')]
    public function tc14(): void
    {
        foreach (['gestion.dashboard', 'admin.parametres.index', 'espace.accueil', 'gestion.adherents.index'] as $route) {
            $this->get(route($route))->assertRedirect(route('login'));
        }
    }

    #[Test, TestDox('TC-15 : l’adhérent A ouvre l’adresse d’un emprunt de l’adhérent B : 403 (SEC-11)')]
    public function tc15(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        $b = $this->adherent();
        $eb = $this->empruntEnCours($b, $this->exemplaire(), $agent);

        $this->commeAdherent($a)->get(route('espace.emprunt', $eb))->assertForbidden();
        $this->commeAdherent($a)->post(route('espace.prolonger', $eb))->assertForbidden();
        $this->commeAdherent($b)->get(route('espace.emprunt', $eb))->assertOk();
    }

    #[Test, TestDox('TC-16 : un bibliothécaire ouvre la page « Paramètres » : 403 (SEC-10)')]
    public function tc16(): void
    {
        $this->commePersonnel($this->agent())->get(route('admin.parametres.index'))->assertForbidden();
        $this->commePersonnel($this->agent())->put(route('admin.parametres.update'), ['max_emprunts' => 9])->assertForbidden();
        $this->commePersonnel($this->admin())->get(route('admin.parametres.index'))->assertOk();
    }

    #[Test, TestDox('TC-17 : formulaire envoyé sans jeton CSRF : 419 (SEC-18)')]
    public function tc17(): void
    {
        config(['app.tester_csrf' => true]);
        $this->agent(attrs: ['email' => 'csrf@test.ma']);
        $this->post(route('login.post'), ['email' => 'csrf@test.ma', 'mot_de_passe' => 'Secret123'])->assertStatus(419);
        $this->assertGuest('personnel');
    }

    #[Test, TestDox('TC-18 : titre contenant une balise <script> affiché comme du texte (SEC-17)')]
    public function tc18(): void
    {
        $agent = $this->agent();
        $livre = $this->livre(titre: '<script>alert("xss")</script>');

        $this->commePersonnel($agent)->get(route('gestion.livres.show', $livre))
            ->assertOk()
            ->assertDontSee('<script>alert("xss")</script>', false)
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);
    }

    #[Test, TestDox('TC-19 : six connexions échouées de suite : blocage 429 et lignes dans le journal (SEC-04)')]
    public function tc19(): void
    {
        $this->agent(attrs: ['email' => 'cible@test.ma']);
        for ($i = 1; $i <= 5; $i++) {
            $this->post(route('login.post'), ['email' => 'cible@test.ma', 'mot_de_passe' => 'faux'.$i])
                ->assertSessionHasErrors(['email' => 'Identifiants incorrects.']);
        }
        $this->post(route('login.post'), ['email' => 'cible@test.ma', 'mot_de_passe' => 'Secret123'])->assertStatus(429);
        $this->assertGuest('personnel');
        $this->assertSame(5, JournalActivite::where('action', 'connexion_echouee')->count());
        $this->assertSame(1, JournalActivite::where('action', 'connexion_bloquee')->count());
        $this->assertFalse(JournalActivite::where('details', 'like', '%faux%')->exists(), 'Aucun mot de passe dans le journal (SEC-21)');
    }

    #[Test, TestDox('TC-20 : champ statut=desactive ajouté au formulaire de profil : ignoré (SEC-14)')]
    public function tc20(): void
    {
        $a = $this->adherent();
        $this->commeAdherent($a)->put(route('espace.profil.update'), [
            'telephone' => '0611223344', 'adresse' => 'Rabat',
            'statut' => 'desactive', 'email' => 'pirate@test.ma', 'doit_changer_mdp' => 1, 'mot_de_passe' => 'x', 'numero_adherent' => 'HACK',
        ])->assertSessionHas('succes');
        $a->refresh();
        $this->assertSame('0611223344', $a->telephone);
        $this->assertSame('actif', $a->statut);
        $this->assertNotSame('pirate@test.ma', $a->email);
        $this->assertNotSame('HACK', $a->numero_adherent);
        $this->assertFalse($a->doit_changer_mdp);
    }

    #[Test, TestDox('TC-21 : connexion avec un compte désactivé refusée avec le message générique (SEC-08)')]
    public function tc21(): void
    {
        $this->agent(attrs: ['email' => 'off@test.ma', 'actif' => false]);
        $this->adherent(['email' => 'adh.off@test.ma', 'statut' => 'desactive']);

        $this->post(route('login.post'), ['email' => 'off@test.ma', 'mot_de_passe' => 'Secret123'])->assertSessionHasErrors(['email' => 'Identifiants incorrects.']);
        $this->post(route('login.post'), ['email' => 'adh.off@test.ma', 'mot_de_passe' => 'Lecteur123'])->assertSessionHasErrors(['email' => 'Identifiants incorrects.']);
        $this->assertGuest('personnel');
        $this->assertGuest('adherent');

        // F-AUTH-10 : un compte désactivé pendant sa session est déconnecté à la requête suivante
        $u = $this->agent();
        $this->commePersonnel($u)->get(route('gestion.dashboard'))->assertOk();
        $u->actif = false;
        $u->save();
        $this->get(route('gestion.dashboard'))->assertRedirect(route('login'));
        $this->assertGuest('personnel');
    }

    #[Test, TestDox('TC-22 : inactivité de plus de 30 minutes : retour à la page de connexion (SEC-06)')]
    public function tc22(): void
    {
        $a = $this->adherent(['email' => 'inactif@test.ma']);
        $connexion = $this->post(route('login.post'), ['email' => 'inactif@test.ma', 'mot_de_passe' => 'Lecteur123'])->assertRedirect(route('accueil'));
        // Le navigateur renvoie le cookie de session à chaque requête
        $nomCookie = config('session.cookie');
        $session = $connexion->getCookie($nomCookie)->getValue();
        $this->withCookie($nomCookie, $session)->get(route('espace.accueil'))->assertOk();

        $this->travel(29)->minutes();
        $this->withCookie($nomCookie, $session)->get(route('espace.accueil'))->assertOk();

        $this->travel(31)->minutes();
        $this->withCookie($nomCookie, $session)->get(route('espace.accueil'))->assertRedirect(route('login'));
        $this->assertGuest('adherent');
    }

    #[Test, TestDox('TC-23 : prêt enregistré puis journal consulté : ligne « pret » avec agent, date et emprunt (RM17)')]
    public function tc23(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        $ex = $this->exemplaire();
        $this->commePersonnel($agent)->post(route('gestion.prets.store'), ['numero_adherent' => $a->numero_adherent, 'code_barre' => $ex->code_barre, 'adherent_present' => 1]);
        $e = Emprunt::firstOrFail();

        $ligne = JournalActivite::where('action', 'pret')->firstOrFail();
        $this->assertSame($agent->id, $ligne->user_id);
        $this->assertSame('emprunts', $ligne->table_cible);
        $this->assertSame($e->id, $ligne->cible_id);
        $this->assertNotNull($ligne->created_at);
        $this->assertNotNull($ligne->adresse_ip);

        $this->commePersonnel($this->admin())->get(route('admin.journal.index', ['action' => 'pret']))
            ->assertOk()->assertSee('pret')->assertSee($agent->nom);
    }

    #[Test, TestDox('TC-24 : valeur 0 ou texte pour max_emprunts refusée avec message d’erreur (SEC-16)')]
    public function tc24(): void
    {
        $admin = $this->admin();
        $valides = ['delai_retrait_heures' => 48, 'seuil_retard_leger_jours' => 7, 'duree_exclusion_jours' => 15, 'nb_prolongations' => 1, 'duree_prolongation_jours' => 14];

        $this->commePersonnel($admin)->put(route('admin.parametres.update'), $valides + ['max_emprunts' => 0])->assertSessionHasErrors('max_emprunts');
        $this->commePersonnel($admin)->put(route('admin.parametres.update'), $valides + ['max_emprunts' => 'trois'])->assertSessionHasErrors('max_emprunts');
        $this->assertDatabaseHas('parametres', ['cle' => 'max_emprunts', 'valeur' => 3]);

        $this->commePersonnel($admin)->put(route('admin.parametres.update'), $valides + ['max_emprunts' => 5])->assertSessionHas('succes');
        $this->assertDatabaseHas('parametres', ['cle' => 'max_emprunts', 'valeur' => 5]);
        $this->assertTrue(JournalActivite::where('action', 'modification_parametre')->exists());
    }

    #[Test, TestDox('TC-25 : perte d’un exemplaire emprunté : emprunt et exemplaire « perdu », exclusion de 15 jours (RM11)')]
    public function tc25(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        $ex = $this->exemplaire();
        $e = $this->empruntEnCours($a, $ex, $agent);

        $this->commePersonnel($agent)->post(route('gestion.prets.perte', $e))->assertSessionHas('avertissement');

        $this->assertSame(Emprunt::PERDU, $e->fresh()->statut);
        $this->assertSame($agent->id, $e->fresh()->retour_par);
        $this->assertSame(Exemplaire::PERDU, $ex->fresh()->statut);
        $s = $a->sanctions()->firstOrFail();
        $this->assertSame(Sanction::EXCLUSION, $s->type);
        $this->assertSame(today()->addDays(15)->toDateString(), $s->date_fin->toDateString());
    }

    #[Test, TestDox('TC-26 : connexion avec un mot de passe provisoire puis autre page : redirection vers le changement (SEC-07)')]
    public function tc26(): void
    {
        $this->adherent(['email' => 'provisoire@test.ma', 'mdp' => 'Prov12345a', 'doit_changer_mdp' => true]);
        $this->post(route('login.post'), ['email' => 'provisoire@test.ma', 'mot_de_passe' => 'Prov12345a'])->assertRedirect(route('mot-de-passe.edit'));
        $this->get(route('espace.catalogue'))->assertRedirect(route('mot-de-passe.edit'));

        // Politique F-AUTH-09 : refus d'un mot de passe sans chiffre
        $this->put(route('mot-de-passe.update'), ['mot_de_passe_actuel' => 'Prov12345a', 'nouveau_mot_de_passe' => 'sanschiffre', 'nouveau_mot_de_passe_confirmation' => 'sanschiffre'])
            ->assertSessionHasErrors('nouveau_mot_de_passe');
        $this->put(route('mot-de-passe.update'), ['mot_de_passe_actuel' => 'Prov12345a', 'nouveau_mot_de_passe' => 'Nouveau2026', 'nouveau_mot_de_passe_confirmation' => 'Nouveau2026'])
            ->assertRedirect(route('accueil'));
        $this->get(route('espace.catalogue'))->assertOk();
    }

    #[Test, TestDox('TC-27 : livre rendu en retard puis espace adhérent : notification « retard » visible et non lue (F-ESP-03)')]
    public function tc27(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        $e = $this->empruntEnCours($a, $this->exemplaire(), $agent, now()->subDays(17), today()->subDays(3));
        $this->commePersonnel($agent)->post(route('gestion.prets.restituer', $e), ['adherent_present' => 1]);

        $n = Notification::where('adherent_id', $a->id)->where('type', 'retard')->firstOrFail();
        $this->assertFalse($n->lue);
        $this->commeAdherent($a)->get(route('espace.notifications'))->assertOk()
            ->assertSee('3 jour(s) de retard')->assertSee('id="compteur-notifications"', false);

        // Marquage comme lue par fetch (JSON)
        $this->commeAdherent($a)->postJson(route('espace.notifications.lue', $n))->assertOk()->assertJson(['non_lues' => 0]);
        $this->assertTrue($n->fresh()->lue);
    }
}
