<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_admin_peut_acceder_au_dashboard(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertStatus(200);
    }

    public function test_gestionnaire_ne_peut_pas_acceder_gestion_utilisateurs(): void
    {
        $gestionnaire = User::factory()->create();
        $gestionnaire->assignRole('gestionnaire');

        $this->actingAs($gestionnaire)
            ->get('/users')
            ->assertStatus(403);
    }

    public function test_visiteur_non_connecte_redirige_vers_login(): void
    {
        $this->get('/dashboard')
            ->assertRedirect('/login');
    }

    public function test_comptable_ne_peut_pas_creer_transport(): void
    {
        $comptable = User::factory()->create();
        $comptable->assignRole('comptable');

        $this->actingAs($comptable)
            ->post('/transports', [])
            ->assertStatus(403);
    }

    public function test_login_avec_bons_identifiants_redirige_dashboard(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('password123'),
        ]);
        $user->assignRole('admin');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ])->assertRedirect('/dashboard');
    }

    public function test_login_avec_mauvais_mot_de_passe_retourne_erreur(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('correct'),
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong',
        ])->assertSessionHasErrors('email');
    }
}
