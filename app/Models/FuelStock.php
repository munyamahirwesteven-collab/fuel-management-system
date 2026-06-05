<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FuelStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'fuel_type_id', 'fuel_station_id',
        'opening_stock', 'received_stock', 'issued_stock',
        'closing_stock', 'unit_price', 'stock_date',
    ];

    protected function casts(): array
    {
        return [
            'opening_stock' => 'decimal:2',
            'received_stock' => 'decimal:2',
            'issued_stock' => 'decimal:2',
            'closing_stock' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'stock_date' => 'date',
        ];
    }

    public function fuelType(): BelongsTo
    {
        return $this->belongsTo(FuelType::class);
    }

    public function fuelStation(): BelongsTo
    {
        return $this->belongsTo(FuelStation::class);
    }
}
