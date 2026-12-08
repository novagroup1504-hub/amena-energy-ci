<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Station;
use App\Models\Transport;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Matrice de permissions — vérifie que chaque rôle peut et ne peut pas
 * accéder aux bonnes routes.
 */
class PermissionsMatrixTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $gestionnaire;
    private User $comptable;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');

        $this->gestionnaire = User::factory()->create();
        $this->gestionnaire->assignRole('gestionnaire');

        $this->comptable = User::factory()->create();
        $this->comptable->assignRole('comptable');
    }

    // --- Dashboard ---

    public function test_tous_les_roles_voient_le_dashboard(): void
    {
        foreach ([$this->admin, $this->gestionnaire, $this->comptable] as $user) {
            $this->actingAs($user)->get(route('dashboard'))->assertOk();
        }
    }

    // --- Stations ---

    public function test_admin_et_gestionnaire_voient_stations(): void
    {
        $this->actingAs($this->admin)->get(route('stations.index'))->assertOk();
        $this->actingAs($this->gestionnaire)->get(route('stations.index'))->assertOk();
    }

    public function test_comptable_ne_peut_pas_voir_stations(): void
    {
        $this->actingAs($this->comptable)->get(route('stations.index'))->assertForbidden();
    }

    public function test_comptable_ne_peut_pas_creer_station(): void
    {
        $this->actingAs($this->comptable)
            ->post(route('stations.store'), ['name' => 'Test', 'active' => true])
            ->assertForbidden();
    }

    // --- Transports ---

    public function test_comptable_ne_peut_pas_creer_transport(): void
    {
        $this->actingAs($this->comptable)
            ->get(route('transports.create'))
            ->assertForbidden();
    }

    public function test_admin_et_gestionnaire_voient_transports(): void
    {
        $this->actingAs($this->admin)->get(route('transports.index'))->assertOk();
        $this->actingAs($this->gestionnaire)->get(route('transports.index'))->assertOk();
    }

    // --- Dépenses ---

    public function test_tous_les_roles_voient_depenses(): void
    {
        foreach ([$this->admin, $this->gestionnaire, $this->comptable] as $user) {
            $this->actingAs($user)->get(route('expenses.index'))->assertOk();
        }
    }

    public function test_comptable_ne_peut_pas_creer_depense(): void
    {
        $this->actingAs($this->comptable)
            ->get(route('expenses.create'))
            ->assertForbidden();
    }

    // --- Rapports ---

    public function test_tous_les_roles_voient_rapports(): void
    {
        foreach ([$this->admin, $this->gestionnaire, $this->comptable] as $user) {
            $this->actingAs($user)->get(route('reports.index'))->assertOk();
        }
    }

    // --- Audit ---

    public function test_seul_admin_voit_audit(): void
    {
        $this->actingAs($this->admin)->get(route('audit.index'))->assertOk();
        $this->actingAs($this->gestionnaire)->get(route('audit.index'))->assertForbidden();
        $this->actingAs($this->comptable)->get(route('audit.index'))->assertForbidden();
    }

    // --- Utilisateurs ---

    public function test_seul_admin_gere_utilisateurs(): void
    {
        $this->actingAs($this->admin)->get(route('users.index'))->assertOk();
        $this->actingAs($this->gestionnaire)->get(route('users.index'))->assertForbidden();
        $this->actingAs($this->comptable)->get(route('users.index'))->assertForbidden();
    }

    // --- Paramètres ---

    public function test_seul_admin_voit_parametres(): void
    {
        $this->actingAs($this->admin)->get(route('settings.index'))->assertOk();
        $this->actingAs($this->gestionnaire)->get(route('settings.index'))->assertForbidden();
        $this->actingAs($this->comptable)->get(route('settings.index'))->assertForbidden();
    }

    // --- Utilisateur non authentifié ---

    public function test_non_authentifie_redirige_vers_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('stations.index'))->assertRedirect(route('login'));
        $this->get(route('transports.index'))->assertRedirect(route('login'));
        $this->get(route('reports.index'))->assertRedirect(route('login'));
    }
}
