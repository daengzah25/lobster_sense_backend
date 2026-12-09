<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlertSetting extends Model
{
    protected $fillable = [
        'device_id',
        'ph_min',
        'ph_max',
        'temp_min',
        'temp_max',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'ph_min' => 'float',
            'ph_max' => 'float',
            'temp_min' => 'float',
            'temp_max' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }
}