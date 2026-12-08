<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Station;
use App\Models\Transport;
use App\Models\TransportAllocation;
use App\Models\ExpenseCategory;
use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditWindowTest extends TestCase
{
    use RefreshDatabase;

    private User $gestionnaire;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $this->gestionnaire = User::factory()->create();
        $this->gestionnaire->assignRole('gestionnaire');

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
    }

    private function createTransport(User $user, string $createdAt): Transport
    {
        $station = Station::factory()->create();
        $transport = Transport::factory()->create([
            'created_by' => $user->id,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);
        TransportAllocation::factory()->create([
            'transport_id'  => $transport->id,
            'station_id'    => $station->id,
            'volume'        => 10,
            'rate_snapshot' => 5000,
            'amount'        => 50000,
        ]);
        return $transport;
    }

    public function test_gestionnaire_peut_modifier_dans_les_24h(): void
    {
        $transport = $this->createTransport($this->gestionnaire, now()->subHours(2)->toDateTimeString());

        $this->actingAs($this->gestionnaire)
            ->get(route('transports.edit', $transport))
            ->assertOk();
    }

    public function test_gestionnaire_ne_peut_pas_modifier_apres_24h(): void
    {
        $transport = $this->createTransport($this->gestionnaire, now()->subHours(25)->toDateTimeString());

        $this->actingAs($this->gestionnaire)
            ->get(route('transports.edit', $transport))
            ->assertForbidden();
    }

    public function test_admin_peut_toujours_modifier_meme_apres_24h(): void
    {
        $transport = $this->createTransport($this->gestionnaire, now()->subDays(5)->toDateTimeString());

        $this->actingAs($this->admin)
            ->get(route('transports.edit', $transport))
            ->assertOk();
    }
}
