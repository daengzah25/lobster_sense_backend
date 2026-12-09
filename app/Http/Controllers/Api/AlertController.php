<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use App\Models\Device;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    public function index(Request $request, Device $device): JsonResponse
    {
        $this->ensureDeviceOwner($request, $device);

        $query = $device->alerts()->latest();

        if ($request->boolean('unread')) {
            $query->whereNull('read_at');
        }

        return response()->json([
            'unread_count' => $device->alerts()->whereNull('read_at')->count(),
            'data' => $query->limit(50)->get(),
        ]);
    }

    public function markRead(Request $request, Alert $alert): JsonResponse
    {
        $this->ensureDeviceOwner($request, $alert->device);

        if (! $alert->read_at) {
            $alert->update(['read_at' => now()]);
        }

        return response()->json($alert->fresh());
    }

    public function markAllRead(Request $request, Device $device): JsonResponse
    {
        $this->ensureDeviceOwner($request, $device);

        $count = $device->alerts()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json([
            'message' => 'Semua peringatan ditandai dibaca',
            'updated' => $count,
        ]);
    }

    public function showSettings(Request $request, Device $device): JsonResponse
    {
        $this->ensureDeviceOwner($request, $device);

        $setting = $device->alertSetting ?? $device->alertSetting()->create()->fresh();

        return response()->json($setting);
    }

    public function updateSettings(Request $request, Device $device): JsonResponse
    {
        $this->ensureDeviceOwner($request, $device);

        $data = $request->validate([
            'ph_min' => ['sometimes', 'numeric', 'between:0,14'],
            'ph_max' => ['sometimes', 'numeric', 'between:0,14'],
            'temp_min' => ['sometimes', 'numeric', 'between:0,50'],
            'temp_max' => ['sometimes', 'numeric', 'between:0,50'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $setting = $device->alertSetting ?? $device->alertSetting()->create()->fresh();

        $phMin = $data['ph_min'] ?? $setting->ph_min;
        $phMax = $data['ph_max'] ?? $setting->ph_max;
        $tempMin = $data['temp_min'] ?? $setting->temp_min;
        $tempMax = $data['temp_max'] ?? $setting->temp_max;

        abort_if($phMin >= $phMax, 422, 'ph_min harus lebih kecil dari ph_max.');
        abort_if($tempMin >= $tempMax, 422, 'temp_min harus lebih kecil dari temp_max.');

        $setting->update($data);

        return response()->json($setting->fresh());
    }

    private function ensureDeviceOwner(Request $request, Device $device): void
    {
        abort_unless($device->user_id === $request->user()->id, 403, 'Device bukan milik kamu.');
    }
}