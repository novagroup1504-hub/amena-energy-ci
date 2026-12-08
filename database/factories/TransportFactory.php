<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransportFactory extends Factory
{
    public function definition(): array
    {
        return [
            'date'         => $this->faker->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
            'reference'    => 'TR-' . strtoupper($this->faker->unique()->bothify('????-####')),
            'notes'        => null,
            'total_amount' => $this->faker->numberBetween(100000, 2000000),
            'status'       => 'draft',
            'created_by'   => User::factory(),
            'validated_by' => null,
            'validated_at' => null,
        ];
    }

    public function validated(): static
    {
        return $this->state(fn () => [
            'status'       => 'validated',
            'validated_by' => User::factory(),
            'validated_at' => now(),
        ]);
    }
}
