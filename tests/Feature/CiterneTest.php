<?php

namespace Tests\Feature;

use App\Models\Citerne;
use App\Models\Station;
use App\Models\Transport;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CiterneTest extends TestCase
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

    private function gestionnaire(): User
    {
        $u = User::factory()->create();
        $u->assignRole('gestionnaire');
        return $u;
    }

    public function test_admin_peut_creer_citerne(): void
    {
        $this->actingAs($this->admin())
            ->post(route('citernes.store'), [
                'nom'             => 'Citerne 1',
                'immatriculation' => 'AB 123 CI',
                'capacite_litres' => 20000,
            ])
            ->assertRedirect(route('citernes.index'));

        $this->assertDatabaseHas('citernes', [
            'nom'             => 'Citerne 1',
            'immatriculation' => 'AB 123 CI',
            'capacite_litres' => 20000,
            'statut'          => 'active',
        ]);
    }

    public function test_gestionnaire_ne_peut_pas_gerer_citernes(): void
    {
        $this->actingAs($this->gestionnaire())
            ->get(route('citernes.index'))
            ->assertStatus(403);
    }

    public function test_nom_citerne_obligatoire(): void
    {
        $this->actingAs($this->admin())
            ->post(route('citernes.store'), ['nom' => ''])
            ->assertSessionHasErrors('nom');
    }

    public function test_citerne_liee_a_transport_est_desactivee_pas_supprimee(): void
    {
        $admin   = $this->admin();
        $citerne = Citerne::create(['nom' => 'Citerne A', 'statut' => 'active']);
        $station = Station::create(['name' => 'Station X', 'active' => true]);

        $transport = Transport::create([
            'citerne_id'   => $citerne->id,
            'date'         => now()->toDateString(),
            'total_amount' => 100000,
            'status'       => 'draft',
            'created_by'   => $admin->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('citernes.destroy', $citerne))
            ->assertRedirect(route('citernes.index'));

        // Pas supprimée (soft delete), mais désactivée
        $this->assertDatabaseHas('citernes', [
            'id'     => $citerne->id,
            'statut' => 'inactive',
        ]);
        $this->assertNull($citerne->fresh()->deleted_at);
    }

    public function test_transport_exige_une_citerne(): void
    {
        $station = Station::create(['name' => 'Station Y', 'active' => true]);

        $this->actingAs($this->gestionnaire())
            ->post(route('transports.store'), [
                'date'        => date('Y-m-d'),
                'allocations' => [
                    ['station_id' => $station->id, 'volume' => 5, 'rate_snapshot' => 20000],
                ],
            ])
            ->assertSessionHasErrors('citerne_id');
    }
}
