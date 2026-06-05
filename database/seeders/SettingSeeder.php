<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::create(['key' => 'app_name', 'value' => 'Fuel Management System', 'group' => 'general', 'description' => 'Application name']);
        Setting::create(['key' => 'app_currency', 'value' => 'RWF', 'group' => 'general', 'description' => 'Default currency']);
        Setting::create(['key' => 'fuel_unit', 'value' => 'liters', 'group' => 'general', 'description' => 'Default fuel measurement unit']);
        Setting::create(['key' => 'low_stock_threshold', 'value' => '100', 'group' => 'inventory', 'description' => 'Low stock alert threshold in liters']);
        Setting::create(['key' => 'vat_rate', 'value' => '18', 'group' => 'financial', 'description' => 'Default VAT rate percentage']);
    }
}
