<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DriverFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name('male'),
            'license_number' => fake()->unique()->bothify('DL-########'),
            'phone' => fake()->unique()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'address' => fake()->address(),
            'license_expiry' => fake()->dateTimeBetween('+1 month', '+5 years'),
            'status' => fake()->randomElement(['available', 'assigned', 'on_leave']),
            'is_active' => true,
        ];
    }
}
