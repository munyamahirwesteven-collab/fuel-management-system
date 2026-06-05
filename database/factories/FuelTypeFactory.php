<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class FuelTypeFactory extends Factory
{
    public function definition(): array
    {
        $types = ['Diesel', 'Petrol', 'Premium Petrol', 'Hybrid', 'LPG'];
        
        return [
            'name' => fake()->unique()->randomElement($types),
            'slug' => fake()->unique()->slug(),
            'unit' => 'liters',
            'price_per_unit' => fake()->randomFloat(2, 500, 1500),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
