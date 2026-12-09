<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $devices = Device::where('user_id', $request->user()->id)
            ->get()
            ->map(fn (Device $device) => array_merge($device->toArray(), [
                'latest_reading' => $device->readings()
                    ->latest('recorded_at')
                    ->first(),
            ]));

        return response()->json($devices);
    }

    public function latest(Request $request, Device $device): JsonResponse
    {
        $this->ensureOwner($request, $device);

        return response()->json(
            $device->readings()->latest('recorded_at')->first()
        );
    }

    public function readings(Request $request, Device $device): JsonResponse
    {
        $this->ensureOwner($request, $device);

        $hours = min(max((int) $request->query('hours', 24), 1), 168);

        $readings = $device->readings()
            ->where('recorded_at', '>=', now()->subHours($hours))
            ->orderBy('recorded_at')
            ->get(['id', 'ph', 'temperature', 'light', 'recorded_at']);

        return response()->json($readings);
    }

    public function setAerator(Request $request, Device $device): JsonResponse
    {
        $this->ensureOwner($request, $device);

        $data = $request->validate([
            'is_on' => ['required', 'boolean'],
        ]);

        $device->update(['aerator_on' => $data['is_on']]);

        return response()->json([
            'aerator_on' => $device->aerator_on,
        ]);
    }

    private function ensureOwner(Request $request, Device $device): void
    {
        abort_unless($device->user_id === $request->user()->id, 403, 'Device bukan milik kamu.');
    }
}