<?php

namespace Tests\Feature;

use App\Models\Citerne;
use App\Models\Station;
use App\Models\Transport;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportExportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    private function admin(): User
    {
        $u = User::factory()->create();
        $u->assignRole('admin');
        return $u;
    }

    private function seedTransport(): array
    {
        $admin   = $this->admin();
        $citerne = Citerne::create(['nom' => 'Citerne 1', 'statut' => 'active']);
        $station = Station::create(['name' => 'Station A', 'active' => true]);

        $transport = Transport::create([
            'citerne_id'   => $citerne->id,
            'date'         => now()->toDateString(),
            'total_amount' => 300000,
            'status'       => 'validated',
            'created_by'   => $admin->id,
            'validated_by' => $admin->id,
            'validated_at' => now(),
        ]);
        $transport->allocations()->create([
            'station_id'    => $station->id,
            'volume'        => 10,
            'rate_snapshot' => 30000,
            'amount'        => 300000,
        ]);

        return [$admin, $citerne];
    }

    public function test_export_pdf_renvoie_un_pdf(): void
    {
        [$admin] = $this->seedTransport();

        $response = $this->actingAs($admin)->get(route('reports.export-pdf', [
            'from' => now()->startOfMonth()->toDateString(),
            'to'   => now()->toDateString(),
        ]));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');

        // Le corps doit être un vrai PDF (signature %PDF-) et non vide
        $body = $response->getContent();
        $this->assertStringStartsWith('%PDF-', $body);
        $this->assertGreaterThan(1000, strlen($body));

        // Affichage inline (nouvel onglet) : fiable sur mobile/PWA
        $this->assertStringContainsString('inline', $response->headers->get('content-disposition'));
    }

    public function test_export_pdf_filtre_par_citerne(): void
    {
        [$admin, $citerne] = $this->seedTransport();

        $response = $this->actingAs($admin)->get(route('reports.export-pdf', [
            'from'       => now()->startOfMonth()->toDateString(),
            'to'         => now()->toDateString(),
            'citerne_id' => $citerne->id,
        ]));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_export_csv_renvoie_un_csv(): void
    {
        [$admin] = $this->seedTransport();

        $response = $this->actingAs($admin)->get(route('reports.export-csv', [
            'from' => now()->startOfMonth()->toDateString(),
            'to'   => now()->toDateString(),
        ]));

        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('content-type'));
    }

    public function test_page_rapports_affiche_le_filtre_citerne(): void
    {
        [$admin, $citerne] = $this->seedTransport();

        $this->actingAs($admin)
            ->get(route('reports.index', ['citerne_id' => $citerne->id]))
            ->assertStatus(200)
            ->assertSee('Citerne 1');
    }

    public function test_tableau_recapitulatif_avoir_cumule(): void
    {
        $admin   = $this->admin();
        $citerne = Citerne::create(['nom' => 'C1', 'statut' => 'active']);
        $station = Station::create(['name' => 'S1', 'active' => true]);
        $catRoute = \App\Models\ExpenseCategory::create(['name' => 'Frais de route', 'type' => 'route', 'active' => true]);

        // Jour 1 : transport 300 000, pas de dépense → avoir cumulé 300 000
        $t1 = Transport::create([
            'citerne_id' => $citerne->id, 'date' => '2026-12-01', 'total_amount' => 300000,
            'status' => 'validated', 'created_by' => $admin->id, 'validated_by' => $admin->id, 'validated_at' => now(),
        ]);
        $t1->allocations()->create(['station_id' => $station->id, 'volume' => 10, 'rate_snapshot' => 30000, 'amount' => 300000]);

        // Jour 2 : transport 200 000 − frais 50 000 → avoir cumulé 300 000 + 150 000 = 450 000
        $t2 = Transport::create([
            'citerne_id' => $citerne->id, 'date' => '2026-12-02', 'total_amount' => 200000,
            'status' => 'validated', 'created_by' => $admin->id, 'validated_by' => $admin->id, 'validated_at' => now(),
        ]);
        $t2->allocations()->create(['station_id' => $station->id, 'volume' => 10, 'rate_snapshot' => 20000, 'amount' => 200000]);
        \App\Models\Expense::create(['date' => '2026-12-02', 'category_id' => $catRoute->id, 'amount' => 50000, 'created_by' => $admin->id]);

        $response = $this->actingAs($admin)->get(route('reports.index', [
            'from' => '2026-12-01', 'to' => '2026-12-31',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Tableau récapitulatif');
        $response->assertSee('450 000'); // avoir cumulé final
        $response->assertSee('01/12/2026');
        $response->assertSee('02/12/2026');
    }

    public function test_repartition_par_station_litres(): void
    {
        $admin   = $this->admin();
        $citerne = Citerne::create(['nom' => 'C1', 'statut' => 'active']);
        $sA = Station::create(['name' => 'Station Alpha', 'active' => true]);
        $sB = Station::create(['name' => 'Station Beta', 'active' => true]);

        $t = Transport::create([
            'citerne_id' => $citerne->id, 'date' => '2026-12-01', 'total_amount' => 500000,
            'status' => 'validated', 'created_by' => $admin->id, 'validated_by' => $admin->id, 'validated_at' => now(),
        ]);
        $t->allocations()->create(['station_id' => $sA->id, 'volume' => 6000, 'rate_snapshot' => 50, 'amount' => 300000]);
        $t->allocations()->create(['station_id' => $sB->id, 'volume' => 4000, 'rate_snapshot' => 50, 'amount' => 200000]);

        $response = $this->actingAs($admin)->get(route('reports.index', [
            'from' => '2026-12-01', 'to' => '2026-12-31',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Répartition par station');
        $response->assertSee('Station Alpha');
        $response->assertSee('Station Beta');
        $response->assertSee('6 000 L');  // litres station Alpha
        $response->assertSee('10 000 L'); // total litres
    }
}
