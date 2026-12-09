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
}
