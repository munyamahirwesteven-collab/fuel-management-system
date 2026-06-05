<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\FuelIssue;
use App\Models\FuelPurchase;
use App\Models\FuelRequest;
use App\Models\FuelStation;
use App\Models\FuelStock;
use App\Models\FuelType;
use App\Models\MaintenanceRecord;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleFuelLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // Get roles
        $driverRole = \App\Models\Role::where('slug', 'driver')->first();
        $operatorRole = \App\Models\Role::where('slug', 'operator')->first();
        $managerRole = \App\Models\Role::where('slug', 'manager')->first();

        // Create additional users
        $manager = User::factory()->create([
            'name' => 'Manager User',
            'email' => 'manager@example.com',
            'role_id' => $managerRole?->id,
            'password' => Hash::make('password'),
        ]);

        $operator = User::factory()->create([
            'name' => 'Operator User',
            'email' => 'operator@example.com',
            'role_id' => $operatorRole?->id,
            'password' => Hash::make('password'),
        ]);

        // Create drivers
        $drivers = Driver::factory(8)->create();

        // Create fuel types
        $fuelTypes = collect([
            ['name' => 'Diesel', 'slug' => 'diesel', 'description' => 'Diesel Fuel', 'price_per_unit' => 850],
            ['name' => 'Petrol', 'slug' => 'petrol', 'description' => 'Regular Petrol', 'price_per_unit' => 920],
            ['name' => 'Premium Petrol', 'slug' => 'premium', 'description' => 'Premium Petrol 98 Octane', 'price_per_unit' => 1050],
            ['name' => 'Hybrid', 'slug' => 'hybrid', 'description' => 'Hybrid Fuel Mix', 'price_per_unit' => 900],
        ])->map(fn($type) => FuelType::firstOrCreate(['slug' => $type['slug']], $type));

        // Create fuel stations
        $fuelStations = [
            FuelStation::create(['name' => 'Central Fuel Station', 'location' => 'Downtown', 'contact_person' => 'John Manager', 'contact_phone' => '+250788111111', 'email' => 'central@fuelstation.rw', 'is_active' => true]),
            FuelStation::create(['name' => 'North Depot', 'location' => 'North City', 'contact_person' => 'Jane Smith', 'contact_phone' => '+250788222222', 'email' => 'north@fuelstation.rw', 'is_active' => true]),
            FuelStation::create(['name' => 'South Terminal', 'location' => 'South City', 'contact_person' => 'Bob Wilson', 'contact_phone' => '+250788333333', 'email' => 'south@fuelstation.rw', 'is_active' => true]),
        ];

        // Create vehicles and assign drivers
        $vehicles = Vehicle::factory(12)->create();
        $vehicles->each(function ($vehicle, $index) use ($drivers) {
            $vehicle->update([
                'assigned_driver_id' => $drivers[$index % count($drivers)]->id ?? null,
                'fuel_type' => 'diesel',
            ]);
        });

        // Create fuel purchases
        foreach (range(1, 15) as $i) {
            FuelPurchase::create([
                'fuel_station_id' => $fuelStations[array_rand($fuelStations)]->id,
                'fuel_type_id' => $fuelTypes->random()->id,
                'quantity' => fake()->randomFloat(2, 100, 1000),
                'unit_price' => fake()->randomFloat(2, 500, 1500),
                'total_cost' => fake()->randomFloat(2, 50000, 500000),
                'invoice_number' => 'INV-' . fake()->unique()->numerify('########'),
                'purchase_date' => fake()->dateTimeBetween('-30 days'),
                'recorded_by' => $operator->id,
            ]);
        }

        // Create fuel stocks
        foreach ($fuelTypes as $fuelType) {
            foreach ($fuelStations as $station) {
                $openingStock = fake()->randomFloat(2, 500, 5000);
                FuelStock::create([
                    'fuel_type_id' => $fuelType->id,
                    'fuel_station_id' => $station->id,
                    'opening_stock' => $openingStock,
                    'received_stock' => fake()->randomFloat(2, 100, 1000),
                    'issued_stock' => fake()->randomFloat(2, 50, 500),
                    'closing_stock' => $openingStock + fake()->randomFloat(2, -200, 200),
                    'unit_price' => $fuelType->price_per_unit,
                    'stock_date' => now()->startOfDay(),
                ]);
            }
        }

        // Create fuel requests
        foreach (range(1, 10) as $i) {
            FuelRequest::create([
                'vehicle_id' => $vehicles->random()->id,
                'driver_id' => $drivers->random()->id,
                'fuel_type_id' => $fuelTypes->random()->id,
                'quantity_requested' => fake()->randomFloat(2, 20, 100),
                'quantity_approved' => fake()->randomFloat(2, 20, 100),
                'purpose' => fake()->randomElement(['Delivery', 'Client Visit', 'Regular Route', 'Emergency']),
                'status' => fake()->randomElement(['pending', 'approved', 'rejected', 'issued']),
                'requested_by' => $operator->id,
                'approved_by' => $manager->id,
                'approved_at' => now(),
            ]);
        }

        // Create fuel issues (distributions)
        foreach (range(1, 8) as $i) {
            $driver = $drivers->random();
            $fuelType = $fuelTypes->random();
            $quantity = fake()->randomFloat(2, 20, 100);
            FuelIssue::create([
                'vehicle_id' => $vehicles->random()->id,
                'driver_id' => $driver->id,
                'fuel_type_id' => $fuelType->id,
                'fuel_station_id' => $fuelStations[array_rand($fuelStations)]->id,
                'quantity' => $quantity,
                'unit_price' => $fuelType->price_per_unit,
                'total_cost' => $quantity * $fuelType->price_per_unit,
                'current_mileage' => fake()->randomFloat(2, 1000, 100000),
                'issue_date' => fake()->dateTimeBetween('-20 days'),
                'issued_by' => $operator->id,
            ]);
        }

        // Create vehicle fuel logs
        foreach ($vehicles as $vehicle) {
            $fuelType = $fuelTypes->first();
            foreach (range(1, 5) as $i) {
                $quantity = fake()->randomFloat(2, 10, 50);
                VehicleFuelLog::create([
                    'vehicle_id' => $vehicle->id,
                    'driver_id' => $vehicle->assigned_driver_id,
                    'fuel_type_id' => $fuelType->id,
                    'quantity' => $quantity,
                    'unit_price' => $fuelType->price_per_unit,
                    'total_cost' => $quantity * $fuelType->price_per_unit,
                    'mileage' => fake()->randomFloat(2, 51000, 100000),
                    'previous_mileage' => fake()->randomFloat(2, 1000, 50000),
                    'distance_traveled' => fake()->randomFloat(2, 10, 200),
                    'fuel_consumption' => fake()->randomFloat(2, 5, 15),
                    'log_date' => fake()->dateTimeBetween('-30 days'),
                ]);
            }
        }

        // Create maintenance records
        foreach ($vehicles as $vehicle) {
            foreach (range(1, 3) as $i) {
                MaintenanceRecord::create([
                    'vehicle_id' => $vehicle->id,
                    'maintenance_type' => fake()->randomElement(['oil_change', 'tire_replacement', 'engine_service', 'brake_service']),
                    'description' => fake()->sentence(),
                    'cost' => fake()->randomFloat(2, 10000, 100000),
                    'maintenance_date' => fake()->dateTimeBetween('-60 days'),
                    'recorded_by' => $operator->id,
                ]);
            }
        }
    }
}
