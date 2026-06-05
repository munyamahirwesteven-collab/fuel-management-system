<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class VehicleFactory extends Factory
{
    public function definition(): array
    {
        $makes = ['Toyota', 'Honda', 'Ford', 'Mercedes', 'Volvo', 'Scania', 'Hyundai'];
        $models = ['Truck', 'Van', 'Bus', 'Cargo', 'Pickup', 'Flatbed'];

        return [
            'registration_number' => fake()->unique()->bothify('??-### ???'),
            'make' => fake()->randomElement($makes),
            'model' => fake()->randomElement($models),
            'year' => fake()->year(),
            'fuel_type' => fake()->randomElement(['diesel', 'petrol', 'hybrid']),
            'fuel_capacity' => fake()->randomFloat(2, 50, 200),
            'current_mileage' => fake()->randomFloat(2, 1000, 100000),
            'status' => fake()->randomElement(['active', 'inactive', 'maintenance']),
            'is_active' => true,
        ];
    }
}
