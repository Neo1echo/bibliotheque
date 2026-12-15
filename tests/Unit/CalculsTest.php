<?php

namespace Tests\Unit;

use App\Http\Requests\LivreRequest;
use App\Models\Emprunt;
use App\Models\Sanction;
use App\Support\MotDePasse;
use Carbon\Carbon;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Tests unitaires des fonctions de calcul (plan de tests, section 16.1) :
 * date de retour (RM3), jours de retard, date de fin d'exclusion, contrôle ISBN, mot de passe provisoire.
 */
class CalculsTest extends TestCase
{
    #[Test]
    public function date_de_retour_rm3_ajoute_la_duree_de_la_categorie(): void
    {
        $retour = Emprunt::calculerDateRetour(Carbon::parse('2026-12-13 15:40'), 14);
        $this->assertSame('2026-12-27', $retour->toDateString());
        $this->assertSame('2027-01-03', Emprunt::calculerDateRetour(Carbon::parse('2026-12-13'), 21)->toDateString());
    }

    #[Test]
    public function jours_de_retard_calcules_et_nuls_si_a_temps(): void
    {
        $e = new Emprunt();
        $e->date_retour_prevue = '2026-12-10';
        $this->assertSame(0, $e->joursDeRetard(Carbon::parse('2026-12-09 18:00')));
        $this->assertSame(0, $e->joursDeRetard(Carbon::parse('2026-12-10 23:59')));
        $this->assertSame(5, $e->joursDeRetard(Carbon::parse('2026-12-15 09:00')));
        $this->assertSame(10, $e->joursDeRetard(Carbon::parse('2026-12-20')));
    }

    #[Test]
    public function date_de_fin_d_exclusion_rm10_rm11(): void
    {
        $this->assertSame('2026-12-28', Sanction::calculerDateFin(Carbon::parse('2026-12-13 16:00'), 15)->toDateString());
    }

    #[Test]
    public function controle_du_format_isbn(): void
    {
        $this->assertTrue(LivreRequest::isbnValide('9782070612758'));
        $this->assertTrue(LivreRequest::isbnValide('2070612759'));
        $this->assertTrue(LivreRequest::isbnValide('080442957X'));
        $this->assertFalse(LivreRequest::isbnValide('9782070612759'));
        $this->assertFalse(LivreRequest::isbnValide('12345'));
    }

    #[Test]
    public function mot_de_passe_provisoire_sec07_respecte_la_politique(): void
    {
        $vus = [];
        for ($i = 0; $i < 50; $i++) {
            $m = MotDePasse::provisoire();
            $this->assertSame(10, strlen($m));
            $this->assertMatchesRegularExpression('/[A-Za-z]/', $m);
            $this->assertMatchesRegularExpression('/[0-9]/', $m);
            $vus[$m] = true;
        }
        $this->assertGreaterThan(45, count($vus), 'Les mots de passe doivent être aléatoires.');
    }
}
