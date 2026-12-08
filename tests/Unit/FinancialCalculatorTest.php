<?php

namespace Tests\Unit;

use App\Services\FinancialCalculator;
use PHPUnit\Framework\TestCase;

class FinancialCalculatorTest extends TestCase
{
    private FinancialCalculator $calc;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calc = new FinancialCalculator();
    }

    // ---- calculerMontantAllocation ----------------------------------------

    public function test_montant_allocation_basique(): void
    {
        // 1 transport : taux 25 000 FCFA/m³, volume 10 m³ → 250 000 FCFA
        $this->assertSame(250_000, $this->calc->calculerMontantAllocation(25_000, 10));
    }

    public function test_montant_allocation_volume_zero(): void
    {
        $this->assertSame(0, $this->calc->calculerMontantAllocation(25_000, 0));
    }

    public function test_montant_allocation_taux_zero(): void
    {
        $this->assertSame(0, $this->calc->calculerMontantAllocation(0, 100));
    }

    // ---- calculerTotalTransports ------------------------------------------

    public function test_total_transports_plusieurs_allocations(): void
    {
        // Données inspirées du carnet : 2 stations différentes
        $allocations = [
            ['taux' => 25_000, 'volume' => 8],   // 200 000
            ['taux' => 30_000, 'volume' => 5],   // 150 000
            ['taux' => 25_000, 'volume' => 12],  // 300 000
        ];
        $this->assertSame(650_000, $this->calc->calculerTotalTransports($allocations));
    }

    public function test_total_transports_liste_vide(): void
    {
        $this->assertSame(0, $this->calc->calculerTotalTransports([]));
    }

    // ---- calculerAvoir ----------------------------------------------------

    public function test_avoir_positif(): void
    {
        // Total transports 1 500 000
        // Frais route      300 000
        // Gasoil           200 000
        // Dépenses supp     50 000
        // → Avoir          950 000
        $avoir = $this->calc->calculerAvoir(1_500_000, 300_000, 200_000, 50_000);
        $this->assertSame(950_000, $avoir);
    }

    public function test_avoir_zero_quand_equilibre(): void
    {
        $avoir = $this->calc->calculerAvoir(500_000, 200_000, 200_000, 100_000);
        $this->assertSame(0, $avoir);
    }

    public function test_avoir_negatif_quand_depassement(): void
    {
        // Les dépenses excèdent les recettes
        $avoir = $this->calc->calculerAvoir(400_000, 300_000, 200_000, 100_000);
        $this->assertSame(-200_000, $avoir);
    }

    public function test_avoir_sans_depenses(): void
    {
        $avoir = $this->calc->calculerAvoir(1_000_000, 0, 0, 0);
        $this->assertSame(1_000_000, $avoir);
    }

    // ---- Scénario réel carnet ------------------------------------------------
    // Données approx. du carnet photographié :
    //   Transports : 2 lignes × (taux 25 000 × vol 15) = 750 000
    //   Frais route : 120 000
    //   Gasoil      : 180 000
    //   Dépenses    :  50 000
    //   → Avoir     : 400 000

    public function test_scenario_carnet_reel(): void
    {
        $allocations = [
            ['taux' => 25_000, 'volume' => 15],
            ['taux' => 25_000, 'volume' => 15],
        ];
        $totalTransports = $this->calc->calculerTotalTransports($allocations);
        $this->assertSame(750_000, $totalTransports);

        $avoir = $this->calc->calculerAvoir($totalTransports, 120_000, 180_000, 50_000);
        $this->assertSame(400_000, $avoir);
    }

    // ---- resume -----------------------------------------------------------

    public function test_resume_retourne_structure_complete(): void
    {
        $resume = $this->calc->resume(1_000_000, 100_000, 150_000, 50_000);

        $this->assertSame(1_000_000, $resume['total_transports']);
        $this->assertSame(100_000, $resume['frais_route']);
        $this->assertSame(150_000, $resume['gasoil']);
        $this->assertSame(50_000, $resume['depenses_supp']);
        $this->assertSame(700_000, $resume['avoir']);
    }

    // ---- Pas de float -------------------------------------------------------

    public function test_calculs_utilisent_uniquement_des_entiers(): void
    {
        $result = $this->calc->calculerAvoir(1_234_567, 234_567, 300_000, 100_000);
        $this->assertIsInt($result);
        $this->assertSame(600_000, $result);
    }
}
