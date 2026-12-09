<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedLog extends Model
{
    protected $fillable = [
        'device_id',
        'feeding_schedule_id',
        'triggered_by',
        'source',
        'duration_ms',
        'status',
        'fed_at',
    ];

    protected function casts(): array
    {
        return [
            'duration_ms' => 'integer',
            'fed_at' => 'datetime',
        ];
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(FeedingSchedule::class, 'feeding_schedule_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'triggered_by');
    }
}