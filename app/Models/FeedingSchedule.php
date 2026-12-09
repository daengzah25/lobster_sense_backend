<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedingSchedule extends Model
{
    protected $fillable = [
        'device_id',
        'label',
        'feed_time',
        'duration_ms',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'duration_ms' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }
}