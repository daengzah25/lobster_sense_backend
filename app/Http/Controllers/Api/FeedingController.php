<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\FeedingSchedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FeedingController extends Controller
{
    public function schedules(Request $request, Device $device): JsonResponse
    {
        $this->ensureDeviceOwner($request, $device);

        return response()->json(
            $device->feedingSchedules()->orderBy('feed_time')->get()
        );
    }

    public function storeSchedule(Request $request, Device $device): JsonResponse
    {
        $this->ensureDeviceOwner($request, $device);

        $data = $request->validate([
            'label' => ['nullable', 'string', 'max:100'],
            'feed_time' => ['required', 'date_format:H:i'],
            'duration_ms' => ['nullable', 'integer', 'between:200,10000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $schedule = $device->feedingSchedules()->create($data);

        return response()->json($schedule->fresh(), 201);
    }

    public function updateSchedule(Request $request, FeedingSchedule $schedule): JsonResponse
    {
        $this->ensureDeviceOwner($request, $schedule->device);

        $data = $request->validate([
            'label' => ['nullable', 'string', 'max:100'],
            'feed_time' => ['sometimes', 'date_format:H:i'],
            'duration_ms' => ['sometimes', 'integer', 'between:200,10000'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $schedule->update($data);

        return response()->json($schedule->fresh());
    }

    public function destroySchedule(Request $request, FeedingSchedule $schedule): JsonResponse
    {
        $this->ensureDeviceOwner($request, $schedule->device);

        $schedule->delete();

        return response()->json(['message' => 'Jadwal pakan dihapus']);
    }

    public function feedNow(Request $request, Device $device): JsonResponse
    {
        $this->ensureDeviceOwner($request, $device);

        $data = $request->validate([
            'duration_ms' => ['nullable', 'integer', 'between:200,10000'],
        ]);

        $log = $device->feedLogs()->create([
            'triggered_by' => $request->user()->id,
            'source' => 'manual',
            'duration_ms' => $data['duration_ms'] ?? 1000,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Perintah pakan dikirim, menunggu perangkat',
            'data' => $log,
        ], 201);
    }

    public function logs(Request $request, Device $device): JsonResponse
    {
        $this->ensureDeviceOwner($request, $device);

        return response()->json(
            $device->feedLogs()->latest()->limit(50)->get()
        );
    }

    private function ensureDeviceOwner(Request $request, Device $device): void
    {
        abort_unless($device->user_id === $request->user()->id, 403, 'Device bukan milik kamu.');
    }
}