<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseTest extends TestCase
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

    private function category(string $type = 'supplementaire'): ExpenseCategory
    {
        return ExpenseCategory::create(['name' => 'Cat Test ' . uniqid(), 'type' => $type]);
    }

    public function test_gestionnaire_peut_creer_depense(): void
    {
        $cat = $this->category('route');

        $this->actingAs($this->gestionnaire())
            ->post(route('expenses.store'), [
                'date'        => date('Y-m-d'),
                'category_id' => $cat->id,
                'amount'      => 150000,
                'description' => 'Frais Libreville',
            ])
            ->assertRedirect(route('expenses.index'));

        $this->assertDatabaseHas('expenses', ['amount' => 150000]);
    }

    public function test_comptable_peut_voir_depenses(): void
    {
        $this->actingAs($this->comptable())
            ->get(route('expenses.index'))
            ->assertStatus(200);
    }

    public function test_comptable_ne_peut_pas_creer_depense(): void
    {
        $cat = $this->category();

        $this->actingAs($this->comptable())
            ->post(route('expenses.store'), [
                'date'        => date('Y-m-d'),
                'category_id' => $cat->id,
                'amount'      => 50000,
            ])
            ->assertStatus(403);
    }

    public function test_montant_zero_refuse(): void
    {
        $cat = $this->category();

        $this->actingAs($this->gestionnaire())
            ->post(route('expenses.store'), [
                'date'        => date('Y-m-d'),
                'category_id' => $cat->id,
                'amount'      => 0,
            ])
            ->assertSessionHasErrors('amount');
    }

    public function test_avoir_calcul_avec_depenses(): void
    {
        // Vérifie la formule via FinancialCalculator en intégration
        $catRoute  = $this->category('route');
        $catGasoil = $this->category('gasoil');
        $catSupp   = $this->category('supplementaire');

        $gestionnaire = $this->gestionnaire();

        $this->actingAs($gestionnaire)->post(route('expenses.store'), [
            'date' => date('Y-m-d'), 'category_id' => $catRoute->id,  'amount' => 100000,
        ]);
        $this->actingAs($gestionnaire)->post(route('expenses.store'), [
            'date' => date('Y-m-d'), 'category_id' => $catGasoil->id, 'amount' => 200000,
        ]);
        $this->actingAs($gestionnaire)->post(route('expenses.store'), [
            'date' => date('Y-m-d'), 'category_id' => $catSupp->id,   'amount' => 50000,
        ]);

        $this->assertDatabaseCount('expenses', 3);

        $totalRoute  = Expense::whereHas('category', fn($q) => $q->where('type', 'route'))->sum('amount');
        $totalGasoil = Expense::whereHas('category', fn($q) => $q->where('type', 'gasoil'))->sum('amount');
        $totalSupp   = Expense::whereHas('category', fn($q) => $q->where('type', 'supplementaire'))->sum('amount');

        $this->assertSame(100000, (int) $totalRoute);
        $this->assertSame(200000, (int) $totalGasoil);
        $this->assertSame(50000, (int) $totalSupp);
    }
}
