<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
    }

    public function test_admin_peut_voir_liste_utilisateurs(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee($admin->name);
    }

    public function test_admin_peut_creer_utilisateur(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->post(route('users.store'), [
                'name'                  => 'Nouveau Gestionnaire',
                'email'                 => 'gest@example.com',
                'password'              => 'password123',
                'password_confirmation' => 'password123',
                'role'                  => 'gestionnaire',
            ])
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', ['email' => 'gest@example.com']);
        $user = User::where('email', 'gest@example.com')->first();
        $this->assertTrue($user->hasRole('gestionnaire'));
    }

    public function test_admin_peut_modifier_utilisateur(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $user = User::factory()->create(['name' => 'Ancien Nom']);
        $user->assignRole('gestionnaire');

        $this->actingAs($admin)
            ->put(route('users.update', $user), [
                'name'  => 'Nouveau Nom',
                'email' => $user->email,
                'role'  => 'comptable',
            ])
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', ['name' => 'Nouveau Nom']);
        $this->assertTrue($user->fresh()->hasRole('comptable'));
    }

    public function test_admin_peut_supprimer_autre_utilisateur(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $user = User::factory()->create();
        $user->assignRole('gestionnaire');

        $this->actingAs($admin)
            ->delete(route('users.destroy', $user))
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_admin_ne_peut_pas_supprimer_son_propre_compte(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->delete(route('users.destroy', $admin))
            ->assertRedirect();

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_gestionnaire_ne_peut_pas_acceder_gestion_utilisateurs(): void
    {
        $gest = User::factory()->create();
        $gest->assignRole('gestionnaire');

        $this->actingAs($gest)
            ->get(route('users.index'))
            ->assertForbidden();
    }

    public function test_comptable_ne_peut_pas_acceder_gestion_utilisateurs(): void
    {
        $comptable = User::factory()->create();
        $comptable->assignRole('comptable');

        $this->actingAs($comptable)
            ->get(route('users.index'))
            ->assertForbidden();
    }

    public function test_admin_peut_voir_paramètres(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('settings.index'))
            ->assertOk()
            ->assertSee('Paramètres');
    }

    public function test_gestionnaire_ne_peut_pas_voir_paramètres(): void
    {
        $gest = User::factory()->create();
        $gest->assignRole('gestionnaire');

        $this->actingAs($gest)
            ->get(route('settings.index'))
            ->assertForbidden();
    }

    public function test_creation_utilisateur_sans_email_echoue(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->post(route('users.store'), [
                'name'                  => 'Test',
                'email'                 => '',
                'password'              => 'password123',
                'password_confirmation' => 'password123',
                'role'                  => 'gestionnaire',
            ])
            ->assertSessionHasErrors('email');
    }

    public function test_mot_de_passe_trop_court_rejete(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->post(route('users.store'), [
                'name'                  => 'Test',
                'email'                 => 'test@example.com',
                'password'              => '123',
                'password_confirmation' => '123',
                'role'                  => 'gestionnaire',
            ])
            ->assertSessionHasErrors('password');
    }
}
