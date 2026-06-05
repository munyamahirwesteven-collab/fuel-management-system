<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'type', 'parameters',
        'data', 'status', 'generated_by',
        'generated_at', 'report_date_from', 'report_date_to',
    ];

    protected function casts(): array
    {
        return [
            'parameters' => 'array',
            'data' => 'array',
            'generated_at' => 'datetime',
            'report_date_from' => 'date',
            'report_date_to' => 'date',
        ];
    }

    public function generatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
