<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create(['name' => 'Admin', 'slug' => 'admin', 'description' => 'Full system access']);
        Role::create(['name' => 'Manager', 'slug' => 'manager', 'description' => 'Can manage fuel operations']);
        Role::create(['name' => 'Operator', 'slug' => 'operator', 'description' => 'Can record fuel transactions']);
        Role::create(['name' => 'Driver', 'slug' => 'driver', 'description' => 'Can request fuel']);
    }
}
