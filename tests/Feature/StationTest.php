<?php

namespace Tests\Feature;

use App\Models\Station;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        return $user;
    }

    private function gestionnaire(): User
    {
        $user = User::factory()->create();
        $user->assignRole('gestionnaire');
        return $user;
    }

    private function comptable(): User
    {
        $user = User::factory()->create();
        $user->assignRole('comptable');
        return $user;
    }

    public function test_admin_peut_lister_les_stations(): void
    {
        Station::create(['name' => 'Station A']);

        $this->actingAs($this->admin())
            ->get(route('stations.index'))
            ->assertStatus(200)
            ->assertSee('Station A');
    }

    public function test_admin_peut_creer_une_station(): void
    {
        $this->actingAs($this->admin())
            ->post(route('stations.store'), [
                'name'     => 'Station Test',
                'location' => 'Libreville',
                'active'   => '1',
            ])
            ->assertRedirect(route('stations.index'));

        $this->assertDatabaseHas('stations', ['name' => 'Station Test']);
    }

    public function test_gestionnaire_peut_creer_une_station(): void
    {
        $this->actingAs($this->gestionnaire())
            ->post(route('stations.store'), [
                'name' => 'Station Gestionnaire',
            ])
            ->assertRedirect(route('stations.index'));

        $this->assertDatabaseHas('stations', ['name' => 'Station Gestionnaire']);
    }

    public function test_comptable_ne_peut_pas_creer_station(): void
    {
        $this->actingAs($this->comptable())
            ->post(route('stations.store'), ['name' => 'X'])
            ->assertStatus(403);
    }

    public function test_nom_unique_requis(): void
    {
        Station::create(['name' => 'Existante']);

        $this->actingAs($this->admin())
            ->post(route('stations.store'), ['name' => 'Existante'])
            ->assertSessionHasErrors('name');
    }

    public function test_admin_peut_archiver_une_station(): void
    {
        $station = Station::create(['name' => 'À archiver']);

        $this->actingAs($this->admin())
            ->delete(route('stations.destroy', $station))
            ->assertRedirect(route('stations.index'));

        $this->assertSoftDeleted('stations', ['id' => $station->id]);
    }

    public function test_admin_peut_restaurer_une_station(): void
    {
        $station = Station::create(['name' => 'Archivée']);
        $station->delete();

        $this->actingAs($this->admin())
            ->patch(route('stations.restore', $station->id))
            ->assertRedirect(route('stations.index'));

        $this->assertDatabaseHas('stations', ['id' => $station->id, 'deleted_at' => null]);
    }
}
