<?php

namespace Tests\Feature;

use App\Exceptions\RegleMetierException;
use App\Models\Emprunt;
use App\Models\Exemplaire;
use App\Models\JournalActivite;
use App\Models\Parametre;
use App\Models\Reservation;
use App\Models\Sanction;
use App\Services\EmpruntService;
use App\Services\ReservationService;
use App\Services\SanctionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;
use Tests\TestCase;

/**
 * Un test par règle métier RM1 à RM17, avec cas nominal et cas d'échec (section 16.1).
 * Les règles sont testées directement sur les services, sans navigateur (section 10.1).
 */
class ReglesMetierTest extends TestCase
{
    use RefreshDatabase;

    private function prets(): EmpruntService
    {
        return app(EmpruntService::class);
    }

    private function refus(string $regle, callable $f): void
    {
        try {
            $f();
            $this->fail("La règle $regle aurait dû refuser l’opération.");
        } catch (RegleMetierException $e) {
            $this->assertSame($regle, $e->regle);
        }
    }

    private function exclure($adherent, $fin = null): Sanction
    {
        $s = new Sanction();
        $s->adherent_id = $adherent->id;
        $s->type = Sanction::EXCLUSION;
        $s->date_debut = today()->subDay();
        $s->date_fin = $fin;
        $s->motif = 'test';
        $s->save();

        return $s;
    }

    #[Test, TestDox('RM1 : un adhérent désactivé ne peut ni emprunter ni réserver ; un adhérent actif le peut')]
    public function rm1(): void
    {
        $agent = $this->agent();
        $actif = $this->adherent();
        $this->assertSame(Emprunt::EN_COURS, $this->prets()->emprunter($actif, $this->exemplaire(), $agent, true)->statut);

        $off = $this->adherent(['statut' => 'desactive']);
        $this->refus('RM1', fn () => $this->prets()->emprunter($off, $this->exemplaire(), $agent, true));
        $this->refus('RM1', fn () => app(ReservationService::class)->reserver($off, $this->livre()));
    }

    #[Test, TestDox('RM2 : maximum d’emprunts simultanés lu dans les paramètres')]
    public function rm2(): void
    {
        $agent = $this->agent();
        Parametre::whereKey('max_emprunts')->update(['valeur' => 2]);
        $a = $this->adherent();
        $this->prets()->emprunter($a, $this->exemplaire(), $agent, true);
        $this->prets()->emprunter($a, $this->exemplaire(), $agent, true);
        $this->refus('RM2', fn () => $this->prets()->emprunter($a, $this->exemplaire(), $agent, true));
    }

    #[Test, TestDox('RM3 : la date de retour dépend de la durée de prêt de la catégorie')]
    public function rm3(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        $e7 = $this->prets()->emprunter($a, $this->exemplaire($this->livre(7)), $agent, true);
        $e21 = $this->prets()->emprunter($a, $this->exemplaire($this->livre(21)), $agent, true);
        $this->assertSame(today()->addDays(7)->toDateString(), $e7->date_retour_prevue->toDateString());
        $this->assertSame(today()->addDays(21)->toDateString(), $e21->date_retour_prevue->toDateString());
    }

    #[Test, TestDox('RM4 : prêt et restitution exigent la présence de l’adhérent')]
    public function rm4(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        $this->refus('RM4', fn () => $this->prets()->emprunter($a, $this->exemplaire(), $agent, false));
        $e = $this->prets()->emprunter($a, $this->exemplaire(), $agent, true);
        $this->refus('RM4', fn () => $this->prets()->restituer($e, $agent, false));
        $this->assertSame(Emprunt::RENDU, $this->prets()->restituer($e, $agent, true)[0]->statut);
    }

    #[Test, TestDox('RM5 : un exemplaire n’est prêté qu’à un seul adhérent à la fois')]
    public function rm5(): void
    {
        $agent = $this->agent();
        $ex = $this->exemplaire();
        $this->prets()->emprunter($this->adherent(), $ex, $agent, true);
        $this->refus('RM5', fn () => $this->prets()->emprunter($this->adherent(), $ex, $agent, true));
        $this->assertSame(1, Emprunt::where('exemplaire_id', $ex->id)->where('statut', 'en_cours')->count());
    }

    #[Test, TestDox('RM6 : une seule prolongation, refusée en retard, en exclusion ou avec une réservation en attente')]
    public function rm6(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        $e = $this->prets()->emprunter($a, $this->exemplaire(), $agent, true);
        $this->assertSame(today()->addDays(28)->toDateString(), $this->prets()->prolonger($e)->date_retour_prevue->toDateString());
        $this->refus('RM6', fn () => $this->prets()->prolonger($e));

        $retard = $this->empruntEnCours($this->adherent(), $this->exemplaire(), $agent, now()->subDays(20), today()->subDay());
        $this->refus('RM6', fn () => $this->prets()->prolonger($retard));

        $b = $this->adherent();
        $eb = $this->empruntEnCours($b, $this->exemplaire(), $agent);
        $this->exclure($b);
        $this->refus('RM12', fn () => $this->prets()->prolonger($eb));
    }

    #[Test, TestDox('RM7 : file d’attente ; l’exemplaire rendu est mis de côté pour le premier, qui est notifié')]
    public function rm7(): void
    {
        $agent = $this->agent();
        $livre = $this->livre();
        $ex = $this->exemplaire($livre);
        $e = $this->empruntEnCours($this->adherent(), $ex, $agent);
        $svc = app(ReservationService::class);
        $a1 = $this->adherent();
        $a2 = $this->adherent();
        $r1 = $svc->reserver($a1, $livre);
        $r2 = $svc->reserver($a2, $livre);
        $this->assertSame([1, 2], [$r1->positionDansFile(), $r2->positionDansFile()]);

        $this->prets()->restituer($e, $agent, true);
        $this->assertSame(Reservation::NOTIFIEE, $r1->fresh()->statut);
        $this->assertSame(Reservation::EN_ATTENTE, $r2->fresh()->statut);
        $this->assertSame(1, $r2->fresh()->positionDansFile());
        $this->assertTrue($a1->notifications()->where('type', 'disponible')->exists());
    }

    #[Test, TestDox('RM8 : le délai de retrait vient des paramètres ; passé ce délai la réservation expire')]
    public function rm8(): void
    {
        Parametre::whereKey('delai_retrait_heures')->update(['valeur' => 24]);
        $livre = $this->livre();
        $r = app(ReservationService::class)->reserver($this->adherent(), $livre);
        $this->assertSame(Reservation::NOTIFIEE, $r->statut);
        $this->assertEqualsWithDelta(now()->addHours(24)->timestamp, $r->date_limite_retrait->timestamp, 5);

        $this->travel(23)->hours();
        $this->assertSame(0, app(ReservationService::class)->expirerReservations());
        $this->travel(2)->hours();
        $this->assertSame(1, app(ReservationService::class)->expirerReservations());
        $this->assertSame(Reservation::EXPIREE, $r->fresh()->statut);
        $this->assertSame(Exemplaire::DISPONIBLE, $this->exemplaire($livre)->fresh()->statut, 'Sans suivant, l’exemplaire redevient disponible');
    }

    #[Test, TestDox('RM9 : retard de 1 à 7 jours : avertissement sans exclusion (y compris par la tâche quotidienne)')]
    public function rm9(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        $this->empruntEnCours($a, $this->exemplaire(), $agent, now()->subDays(21), today()->subDays(7));
        $this->assertSame(1, app(SanctionService::class)->detecterRetards());
        $this->assertSame(0, app(SanctionService::class)->detecterRetards(), 'Pas de doublon le lendemain');
        $this->assertSame(Sanction::AVERTISSEMENT, $a->sanctions()->sole()->type);
        $this->assertFalse($a->estExclu());
    }

    #[Test, TestDox('RM10 : retard de plus de 7 jours : exclusion créée par la tâche, date de fin fixée à la restitution')]
    public function rm10(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        $e = $this->empruntEnCours($a, $this->exemplaire(), $agent, now()->subDays(22), today()->subDays(8));
        app(SanctionService::class)->detecterRetards();
        $s = $a->sanctions()->where('type', Sanction::EXCLUSION)->sole();
        $this->assertNull($s->date_fin, 'D16 : pas de fin tant que l’ouvrage n’est pas rendu');
        $this->assertTrue($a->estExclu());

        $this->travel(3)->days();
        $this->prets()->restituer($e, $agent, true);
        $this->assertSame(1, $a->sanctions()->where('type', Sanction::EXCLUSION)->count(), 'Une seule exclusion par emprunt');
        $this->assertSame(today()->addDays(15)->toDateString(), $s->fresh()->date_fin->toDateString());
    }

    #[Test, TestDox('RM11 : perte : exemplaire retiré, emprunt clôturé, exclusion à partir de la déclaration')]
    public function rm11(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        $ex = $this->exemplaire();
        $e = $this->prets()->emprunter($a, $ex, $agent, true);
        $s = $this->prets()->declarerPerte($e, $agent);
        $this->assertSame(Exemplaire::PERDU, $ex->fresh()->statut);
        $this->assertSame(Emprunt::PERDU, $e->fresh()->statut);
        $this->assertSame(today()->addDays(15)->toDateString(), $s->date_fin->toDateString());
        $this->refus('RM5', fn () => $this->prets()->emprunter($this->adherent(), $ex, $agent, true));
    }

    #[Test, TestDox('RM12 : un adhérent exclu ne peut ni emprunter, ni réserver, ni prolonger ; à la fin de l’exclusion il le peut')]
    public function rm12(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        $this->exclure($a, today()->addDays(2));
        $this->refus('RM12', fn () => $this->prets()->emprunter($a, $this->exemplaire(), $agent, true));
        $this->refus('RM12', fn () => app(ReservationService::class)->reserver($a, $this->livre()));

        $this->travel(3)->days();
        $this->assertFalse($a->estExclu());
        $this->assertNotNull($this->prets()->emprunter($a, $this->exemplaire(), $agent, true));
    }

    #[Test, TestDox('RM13 : la levée exige un motif et enregistre l’agent et la date')]
    public function rm13(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        $s = $this->exclure($a, today()->addDays(10));
        $this->refus('RM13', fn () => app(SanctionService::class)->lever($s, '   ', $agent));
        app(SanctionService::class)->lever($s, 'Erreur de saisie', $agent);
        $this->assertSame($agent->id, $s->fresh()->levee_par);
        $this->assertFalse($a->estExclu());
        $this->assertTrue(JournalActivite::where('action', 'levee_sanction')->exists());
    }

    #[Test, TestDox('RM14 : suppression d’un exemplaire emprunté refusée ; exemplaire libre supprimé')]
    public function rm14(): void
    {
        $agent = $this->agent();
        $livre = $this->livre(nbExemplaires: 2);
        [$ex1, $ex2] = $livre->exemplaires()->get()->all();
        $this->empruntEnCours($this->adherent(), $ex1, $agent);
        $this->commePersonnel($agent)->delete(route('gestion.exemplaires.destroy', $ex1))->assertSessionHas('erreur');
        $this->commePersonnel($agent)->delete(route('gestion.exemplaires.destroy', $ex2))->assertSessionHas('succes');
        $this->assertModelExists($ex1);
        $this->assertModelMissing($ex2);
        $this->assertTrue(JournalActivite::where('action', 'suppression_exemplaire')->exists());
    }

    #[Test, TestDox('RM15 : une erreur au milieu d’une restitution annule toute la transaction')]
    public function rm15(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        $ex = $this->exemplaire();
        $e = $this->empruntEnCours($a, $ex, $agent);
        // On fait échouer l'écriture dans le journal : la restitution doit être annulée en entier
        JournalActivite::creating(fn ($j) => $j->action === 'restitution' ? throw new \RuntimeException('panne') : null);
        try {
            $this->prets()->restituer($e, $agent, true);
            $this->fail('Une exception était attendue');
        } catch (\RuntimeException $x) {
            $this->assertSame('panne', $x->getMessage());
        }
        $this->assertSame(Emprunt::EN_COURS, $e->fresh()->statut);
        $this->assertSame(Exemplaire::EMPRUNTE, $ex->fresh()->statut);
    }

    #[Test, TestDox('RM16 : un exemplaire mis de côté n’est prêté qu’à l’adhérent notifié')]
    public function rm16(): void
    {
        $agent = $this->agent();
        $livre = $this->livre();
        $ex = $this->exemplaire($livre);
        $notifie = $this->adherent();
        app(ReservationService::class)->reserver($notifie, $livre);
        $this->refus('RM16', fn () => $this->prets()->emprunter($this->adherent(), $ex, $agent, true));
        $this->assertSame('reservation', $this->prets()->emprunter($notifie, $ex, $agent, true)->type);
    }

    #[Test, TestDox('RM17 : les opérations sensibles sont journalisées et le journal ne peut être ni modifié ni supprimé')]
    public function rm17(): void
    {
        $agent = $this->agent();
        $a = $this->adherent();
        $e = $this->prets()->emprunter($a, $this->exemplaire(), $agent, true);
        $this->prets()->prolonger($e);
        $this->prets()->restituer($e, $agent, true);
        $this->assertSame(['pret', 'prolongation', 'restitution'], JournalActivite::orderBy('id')->pluck('action')->all());

        $ligne = JournalActivite::first();
        $this->expectException(\LogicException::class);
        $ligne->update(['action' => 'falsifie']);
    }

    #[Test, TestDox('RM17 : le journal refuse aussi la suppression')]
    public function rm17_suppression(): void
    {
        $ligne = JournalActivite::create(['action' => 'test']);
        $this->expectException(\LogicException::class);
        $ligne->delete();
    }
}
