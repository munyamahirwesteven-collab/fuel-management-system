<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FuelIssue extends Model
{
    use HasFactory;

    protected $fillable = [
        'fuel_request_id', 'vehicle_id', 'driver_id',
        'fuel_type_id', 'fuel_station_id', 'quantity',
        'unit_price', 'total_cost', 'current_mileage',
        'issue_date', 'issued_by', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'total_cost' => 'decimal:2',
            'current_mileage' => 'decimal:2',
            'issue_date' => 'date',
        ];
    }

    public function fuelRequest(): BelongsTo
    {
        return $this->belongsTo(FuelRequest::class);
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

    public function fuelStation(): BelongsTo
    {
        return $this->belongsTo(FuelStation::class);
    }

    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }
}
