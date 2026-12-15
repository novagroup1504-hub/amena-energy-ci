<?php

namespace Tests\Feature;

use App\Models\Citerne;
use App\Models\Station;
use App\Models\Transport;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransportTest extends TestCase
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

    private function comptable(): User
    {
        $u = User::factory()->create();
        $u->assignRole('comptable');
        return $u;
    }

    private function station(string $name = 'Station Test'): Station
    {
        return Station::create(['name' => $name, 'active' => true]);
    }

    private function citerne(): Citerne
    {
        return Citerne::create(['nom' => 'Citerne Test', 'statut' => 'active']);
    }

    public function test_gestionnaire_peut_creer_transport(): void
    {
        $station = $this->station();

        $this->actingAs($this->gestionnaire())
            ->post(route('transports.store'), [
                'date'        => date('Y-m-d'),
                'citerne_id'  => $this->citerne()->id,
                'allocations' => [
                    [
                        'station_id'    => $station->id,
                        'volume'        => 10,
                        'rate_snapshot' => 25000,
                    ],
                ],
            ])
            ->assertRedirect(route('transports.index'));

        $this->assertDatabaseHas('transports', ['total_amount' => 250000]);
        $this->assertDatabaseHas('transport_allocations', [
            'station_id'    => $station->id,
            'volume'        => 10,
            'rate_snapshot' => 25000,
            'amount'        => 250000,
        ]);
    }

    public function test_total_amount_calcule_correctement_multi_stations(): void
    {
        $s1 = $this->station('Station A');
        $s2 = $this->station('Station B');

        $this->actingAs($this->gestionnaire())
            ->post(route('transports.store'), [
                'date'        => date('Y-m-d'),
                'citerne_id'  => $this->citerne()->id,
                'allocations' => [
                    ['station_id' => $s1->id, 'volume' => 10, 'rate_snapshot' => 25000],
                    ['station_id' => $s2->id, 'volume' => 5,  'rate_snapshot' => 30000],
                ],
            ]);

        // 10×25000 + 5×30000 = 250000 + 150000 = 400000
        $this->assertDatabaseHas('transports', ['total_amount' => 400000]);
    }

    public function test_comptable_ne_peut_pas_creer_transport(): void
    {
        $station = $this->station();

        $this->actingAs($this->comptable())
            ->post(route('transports.store'), [
                'date'        => date('Y-m-d'),
                'citerne_id'  => $this->citerne()->id,
                'allocations' => [
                    ['station_id' => $station->id, 'volume' => 1, 'rate_snapshot' => 1000],
                ],
            ])
            ->assertStatus(403);
    }

    public function test_transport_enregistre_directement_valide(): void
    {
        $station = $this->station();

        $this->actingAs($this->gestionnaire())
            ->post(route('transports.store'), [
                'date'        => date('Y-m-d'),
                'citerne_id'  => $this->citerne()->id,
                'allocations' => [
                    ['station_id' => $station->id, 'volume' => 5, 'rate_snapshot' => 20000],
                ],
            ]);

        // Enregistré directement en « validé », sans étape de validation
        $this->assertDatabaseHas('transports', ['status' => 'validated']);
    }

    public function test_admin_peut_valider_transport(): void
    {
        $station = $this->station();
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('transports.store'), [
            'date'        => date('Y-m-d'),
            'citerne_id'  => $this->citerne()->id,
            'allocations' => [
                ['station_id' => $station->id, 'volume' => 5, 'rate_snapshot' => 20000],
            ],
        ]);

        $transport = Transport::first();

        $this->actingAs($admin)
            ->patch(route('transports.validate', $transport))
            ->assertRedirect(route('transports.show', $transport));

        $this->assertDatabaseHas('transports', [
            'id'     => $transport->id,
            'status' => 'validated',
        ]);
    }

    public function test_date_future_refusee(): void
    {
        $station = $this->station();

        $this->actingAs($this->gestionnaire())
            ->post(route('transports.store'), [
                'date'        => date('Y-m-d', strtotime('+1 day')),
                'allocations' => [
                    ['station_id' => $station->id, 'volume' => 5, 'rate_snapshot' => 20000],
                ],
            ])
            ->assertSessionHasErrors('date');
    }

    public function test_allocation_sans_station_refusee(): void
    {
        $this->actingAs($this->gestionnaire())
            ->post(route('transports.store'), [
                'date'        => date('Y-m-d'),
                'citerne_id'  => $this->citerne()->id,
                'allocations' => [
                    ['station_id' => 9999, 'volume' => 5, 'rate_snapshot' => 20000],
                ],
            ])
            ->assertSessionHasErrors('allocations.0.station_id');
    }
}
