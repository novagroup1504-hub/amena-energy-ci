<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ExpenseCategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'   => $this->faker->unique()->words(2, true),
            'type'   => $this->faker->randomElement(['route', 'gasoil', 'supplementaire']),
            'active' => true,
        ];
    }
}
