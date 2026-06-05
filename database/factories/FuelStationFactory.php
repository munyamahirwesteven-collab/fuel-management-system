<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class FuelStationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->company() . ' Fuel Station',
            'location' => fake()->city(),
            'contact_person' => fake()->name(),
            'contact_phone' => fake()->unique()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'is_active' => true,
        ];
    }
}
