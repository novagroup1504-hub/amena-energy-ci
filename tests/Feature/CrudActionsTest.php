<?php

namespace Tests\Feature;

use App\Models\Citerne;
use App\Models\Document;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Station;
use App\Models\Transport;
use App\Models\TransportAllocation;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrudActionsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $gestionnaire;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');

        $this->gestionnaire = User::factory()->create();
        $this->gestionnaire->assignRole('gestionnaire');
    }

    public function test_admin_peut_modifier_et_supprimer_transport_avec_meme_reference(): void
    {
        $citerne = Citerne::create(['nom' => 'Citerne 1', 'statut' => 'active']);
        $station = Station::factory()->create();

        $transport = Transport::create([
            'citerne_id'   => $citerne->id,
            'date'         => date('Y-m-d'),
            'reference'    => 'TR-UNIQ-1',
            'total_amount' => 50000,
            'status'       => 'draft',
            'created_by'   => $this->admin->id,
        ]);
        TransportAllocation::create([
            'transport_id'  => $transport->id,
            'station_id'    => $station->id,
            'volume'        => 10,
            'rate_snapshot' => 5000,
            'amount'        => 50000,
        ]);

        $this->actingAs($this->admin)
            ->put(route('transports.update', $transport), [
                'citerne_id'  => $citerne->id,
                'date'        => date('Y-m-d'),
                'reference'   => 'TR-UNIQ-1',
                'allocations' => [
                    ['station_id' => $station->id, 'volume' => 20, 'rate_snapshot' => 5000],
                ],
            ])
            ->assertRedirect(route('transports.show', $transport));

        $this->assertDatabaseHas('transports', [
            'id'           => $transport->id,
            'total_amount' => 100000,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('transports.destroy', $transport))
            ->assertRedirect(route('transports.index'));

        $this->assertSoftDeleted('transports', ['id' => $transport->id]);
    }

    public function test_gestionnaire_ne_peut_pas_supprimer_transport_apres_24h(): void
    {
        $transport = Transport::factory()->create([
            'created_by' => $this->gestionnaire->id,
            'created_at' => now()->subHours(25),
            'updated_at' => now()->subHours(25),
        ]);

        $this->actingAs($this->gestionnaire)
            ->delete(route('transports.destroy', $transport))
            ->assertForbidden();
    }

    public function test_admin_voit_actions_citernes_et_peut_editer_document(): void
    {
        Citerne::create(['nom' => 'Citerne Alpha', 'statut' => 'active']);

        $this->actingAs($this->admin)
            ->get(route('citernes.index'))
            ->assertOk()
            ->assertSee('Nouvelle citerne')
            ->assertSee('Supprimer');

        $doc = Document::create([
            'title'       => 'Ancien titre',
            'file_name'   => 'test.pdf',
            'mime_type'   => 'application/pdf',
            'file_size'   => 1024,
            'file_path'   => 'amena/test.pdf',
            'uploaded_by' => $this->admin->id,
        ]);

        $this->actingAs($this->admin)
            ->put(route('documents.update', $doc), [
                'title' => 'Nouveau titre',
                'notes' => 'Note mise à jour',
            ])
            ->assertRedirect(route('documents.index'));

        $this->assertDatabaseHas('documents', [
            'id'    => $doc->id,
            'title' => 'Nouveau titre',
        ]);
    }

    public function test_index_depenses_et_categories_contiennent_actions_sweetalert(): void
    {
        $cat = ExpenseCategory::create(['name' => 'Cat Alpha', 'type' => 'route', 'active' => true]);
        Expense::create([
            'date'        => date('Y-m-d'),
            'category_id' => $cat->id,
            'amount'      => 15000,
            'created_by'  => $this->admin->id,
        ]);

        $this->actingAs($this->admin)
            ->get(route('expenses.index'))
            ->assertOk()
            ->assertSee('data-confirm-href')
            ->assertSee('Supprimer');

        $this->actingAs($this->admin)
            ->get(route('expense-categories.index'))
            ->assertOk()
            ->assertSee('data-confirm-href')
            ->assertSee('Supprimer');
    }
}
