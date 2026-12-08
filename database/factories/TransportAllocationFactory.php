<?php

namespace Database\Factories;

use App\Models\Station;
use App\Models\Transport;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransportAllocationFactory extends Factory
{
    public function definition(): array
    {
        $volume        = $this->faker->numberBetween(5, 30);
        $rateSnapshot  = $this->faker->numberBetween(3000, 8000);

        return [
            'transport_id'  => Transport::factory(),
            'station_id'    => Station::factory(),
            'volume'        => $volume,
            'rate_snapshot' => $rateSnapshot,
            'amount'        => $volume * $rateSnapshot,
        ];
    }
}
