<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'     => $this->faker->unique()->city() . ' Station',
            'location' => $this->faker->address(),
            'active'   => true,
        ];
    }
}
