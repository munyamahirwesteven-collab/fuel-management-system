<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FuelType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'unit',
        'price_per_unit', 'description', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price_per_unit' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function fuelPurchases(): HasMany
    {
        return $this->hasMany(FuelPurchase::class);
    }

    public function fuelStocks(): HasMany
    {
        return $this->hasMany(FuelStock::class);
    }

    public function fuelRequests(): HasMany
    {
        return $this->hasMany(FuelRequest::class);
    }

    public function fuelIssues(): HasMany
    {
        return $this->hasMany(FuelIssue::class);
    }

    public function vehicleFuelLogs(): HasMany
    {
        return $this->hasMany(VehicleFuelLog::class);
    }
}
