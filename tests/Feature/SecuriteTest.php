<?php

namespace Tests\Feature;

use App\Models\JournalActivite;
use App\Models\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;
use Tests\TestCase;

/** Exigences de sécurité SEC-xx testables en dehors des cas TC-01 à TC-27 (section 8). */
class SecuriteTest extends TestCase
{
    use RefreshDatabase;

    #[Test, TestDox('SEC-01 : un même e-mail ne peut pas exister chez le personnel et chez les adhérents')]
    public function sec01(): void
    {
        $this->agent(attrs: ['email' => 'double@test.ma']);
        $this->commePersonnel($this->agent())->post(route('gestion.adherents.store'), [
            'numero_adherent' => 'X1', 'nom' => 'A', 'prenom' => 'B', 'email' => 'double@test.ma', 'date_adhesion' => today()->toDateString(),
        ])->assertSessionHasErrors('email');
        $this->adherent(['email' => 'lecteur@test.ma']);
        $this->commePersonnel($this->admin())->post(route('admin.personnel.store'), ['nom' => 'X', 'email' => 'lecteur@test.ma', 'role' => 'bibliothecaire'])
            ->assertSessionHasErrors('email');
    }

    #[Test, TestDox('SEC-06 : pas d’option « se souvenir de moi »')]
    public function sec06(): void
    {
        $this->get(route('login'))->assertDontSee('remember')->assertDontSee('Se souvenir');
    }

    #[Test, TestDox('SEC-11 : un adhérent ne marque pas comme lue la notification d’un autre')]
    public function sec11(): void
    {
        $b = $this->adherent();
        $n = Notification::create(['adherent_id' => $b->id, 'type' => 'retard', 'message' => 'x']);
        $this->commeAdherent($this->adherent())->post(route('espace.notifications.lue', $n))->assertForbidden();
        $this->assertFalse($n->fresh()->lue);
    }

    #[Test, TestDox('SEC-12 : un bibliothécaire ne gère pas les comptes du personnel ni le journal')]
    public function sec12(): void
    {
        $b = $this->agent();
        $this->commePersonnel($b)->get(route('admin.personnel.index'))->assertForbidden();
        $this->commePersonnel($b)->post(route('admin.personnel.store'), ['nom' => 'X', 'email' => 'x@test.ma', 'role' => 'administrateur'])->assertForbidden();
        $this->commePersonnel($b)->get(route('admin.journal.index'))->assertForbidden();
    }

    #[Test, TestDox('SEC-18 : aucune action qui modifie des données n’est accessible en GET')]
    public function sec18(): void
    {
        $agent = $this->agent();
        $e = $this->empruntEnCours($this->adherent(), $this->exemplaire(), $agent);
        $this->commePersonnel($agent)->get('/gestion/prets/'.$e->id.'/restituer')->assertStatus(405);
        $this->commePersonnel($agent)->get('/gestion/prets/'.$e->id.'/perte')->assertStatus(405);
    }

    #[Test, TestDox('SEC-19 : pages d’erreur 403 et 404 sans détail technique')]
    public function sec19(): void
    {
        config(['app.debug' => false]);
        $r = $this->commeAdherent($this->adherent())->get('/page-inexistante')->assertNotFound()->assertSee('Page introuvable');
        $r->assertDontSee('NotFoundHttpException')->assertDontSee('Stack trace')->assertDontSee('.php');
        $this->get(route('admin.journal.index'));
        $this->commeAdherent($this->adherent())->get(route('admin.journal.index'))->assertForbidden()->assertSee('Accès refusé');
    }

    #[Test, TestDox('SEC-20 / SEC-21 : génération d’un mot de passe provisoire journalisée, sans le mot de passe')]
    public function sec21(): void
    {
        $a = $this->adherent();
        $this->commePersonnel($this->agent())->post(route('gestion.adherents.mdp', $a))->assertSessionHas('mdp_provisoire');
        $mdp = session('mdp_provisoire');
        $this->assertTrue(JournalActivite::where('action', 'mdp_provisoire')->exists());
        $this->assertFalse(JournalActivite::where('details', 'like', "%$mdp%")->exists());
    }
}
