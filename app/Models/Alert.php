<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alert extends Model
{
    protected $fillable = [
        'device_id',
        'sensor_reading_id',
        'type',
        'value',
        'limit_value',
        'message',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'float',
            'limit_value' => 'float',
            'read_at' => 'datetime',
        ];
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function reading(): BelongsTo
    {
        return $this->belongsTo(SensorReading::class, 'sensor_reading_id');
    }
}