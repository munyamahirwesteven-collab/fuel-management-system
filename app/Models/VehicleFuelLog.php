<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleFuelLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id', 'driver_id', 'fuel_type_id',
        'quantity', 'unit_price', 'total_cost',
        'mileage', 'previous_mileage', 'distance_traveled',
        'fuel_consumption', 'log_date', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'total_cost' => 'decimal:2',
            'mileage' => 'decimal:2',
            'previous_mileage' => 'decimal:2',
            'distance_traveled' => 'decimal:2',
            'fuel_consumption' => 'decimal:2',
            'log_date' => 'date',
        ];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function fuelType(): BelongsTo
    {
        return $this->belongsTo(FuelType::class);
    }
}
