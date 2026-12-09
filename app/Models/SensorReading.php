<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SensorReading extends Model
{
    protected $fillable = [
        'device_id',
        'ph',
        'temperature',
        'light',
        'recorded_at',
    ];

    protected function casts(): array
    {
        return [
            'ph' => 'float',
            'temperature' => 'float',
            'light' => 'integer',
            'recorded_at' => 'datetime',
        ];
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }
}