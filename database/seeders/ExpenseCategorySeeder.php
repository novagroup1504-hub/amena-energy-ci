<?php

namespace Database\Seeders;

use App\Models\ExpenseCategory;
use Illuminate\Database\Seeder;

class ExpenseCategorySeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['name' => 'Frais de route',          'type' => 'route'],
            ['name' => 'Gasoil',                   'type' => 'gasoil'],
            ['name' => 'Réparation / Entretien',   'type' => 'supplementaire'],
            ['name' => 'Péage',                    'type' => 'supplementaire'],
            ['name' => 'Chargement / Déchargement','type' => 'supplementaire'],
            ['name' => 'Divers',                   'type' => 'supplementaire'],
        ];

        foreach ($defaults as $cat) {
            ExpenseCategory::firstOrCreate(['name' => $cat['name']], [
                'type'   => $cat['type'],
                'active' => true,
            ]);
        }
    }
}
