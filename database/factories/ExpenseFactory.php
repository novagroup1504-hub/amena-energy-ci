<?php

namespace Database\Factories;

use App\Models\ExpenseCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExpenseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'date'        => $this->faker->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
            'category_id' => ExpenseCategory::factory(),
            'amount'      => $this->faker->numberBetween(10000, 500000),
            'description' => $this->faker->sentence(),
            'reference'   => null,
            'created_by'  => User::factory(),
        ];
    }
}
