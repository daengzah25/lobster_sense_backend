<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FeedLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeviceFeedController extends Controller
{
    public function sync(Request $request): JsonResponse
    {
        $device = $request->attributes->get('device');

        return response()->json([
            'server_time' => now()->toIso8601String(),
            'aerator_on' => $device->aerator_on,
            'schedules' => $device->feedingSchedules()
                ->where('is_active', true)
                ->orderBy('feed_time')
                ->get(['id', 'feed_time', 'duration_ms']),
            'pending_feeds' => $device->feedLogs()
                ->where('status', 'pending')
                ->orderBy('id')
                ->get(['id', 'duration_ms']),
        ]);
    }

    public function complete(Request $request, FeedLog $feedLog): JsonResponse
    {
        $device = $request->attributes->get('device');

        abort_unless($feedLog->device_id === $device->id, 403, 'Log bukan milik device ini.');

        $data = $request->validate([
            'status' => ['required', 'in:done,failed'],
        ]);

        $feedLog->update([
            'status' => $data['status'],
            'fed_at' => $data['status'] === 'done' ? now() : null,
        ]);

        return response()->json($feedLog->fresh());
    }

    public function report(Request $request): JsonResponse
    {
        $device = $request->attributes->get('device');

        $data = $request->validate([
            'feeding_schedule_id' => ['nullable', 'integer', 'exists:feeding_schedules,id'],
            'duration_ms' => ['required', 'integer', 'between:200,10000'],
            'status' => ['required', 'in:done,failed'],
            'fed_at' => ['nullable', 'date'],
        ]);

        if (! empty($data['feeding_schedule_id'])) {
            abort_unless(
                $device->feedingSchedules()->whereKey($data['feeding_schedule_id'])->exists(),
                403,
                'Jadwal bukan milik device ini.'
            );
        }

        $log = $device->feedLogs()->create([
            'feeding_schedule_id' => $data['feeding_schedule_id'] ?? null,
            'source' => 'schedule',
            'duration_ms' => $data['duration_ms'],
            'status' => $data['status'],
            'fed_at' => $data['status'] === 'done' ? ($data['fed_at'] ?? now()) : null,
        ]);

        return response()->json($log, 201);
    }
}