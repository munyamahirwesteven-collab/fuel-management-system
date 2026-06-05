<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_number', 'make', 'model', 'year',
        'fuel_type', 'fuel_capacity', 'current_mileage',
        'status', 'assigned_driver_id', 'notes', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'fuel_capacity' => 'decimal:2',
            'current_mileage' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function assignedDriver(): BelongsTo
    {
        return $this->belongsTo(Driver::class, 'assigned_driver_id');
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

    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class);
    }
}
