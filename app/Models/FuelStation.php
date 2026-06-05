<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FuelStation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'location', 'contact_person',
        'contact_phone', 'email', 'is_active',
    ];

    protected function casts(): array
    {
        return [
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

    public function fuelIssues(): HasMany
    {
        return $this->hasMany(FuelIssue::class);
    }
}
