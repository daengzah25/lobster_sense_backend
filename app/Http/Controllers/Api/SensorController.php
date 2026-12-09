<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use App\Models\Device;
use App\Models\SensorReading;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SensorController extends Controller
{
    private const ALERT_COOLDOWN_MINUTES = 30;

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'ph' => ['required', 'numeric', 'between:0,14'],
            'temperature' => ['required', 'numeric', 'between:-10,60'],
            'light' => ['required', 'integer', 'between:0,4095'],
            'recorded_at' => ['nullable', 'date'],
        ]);

        $device = $request->attributes->get('device');

        $reading = $device->readings()->create([
            'ph' => $data['ph'],
            'temperature' => $data['temperature'],
            'light' => $data['light'],
            'recorded_at' => $data['recorded_at'] ?? now(),
        ]);

        $alerts = $this->checkAlerts($device, $reading);

        return response()->json([
            'message' => 'Data sensor tersimpan',
            'data' => $reading,
            'alerts' => $alerts,
        ], 201);
    }

    private function checkAlerts(Device $device, SensorReading $reading): array
    {
        $setting = $device->alertSetting ?? $device->alertSetting()->create()->fresh();

        if (! $setting->is_active) {
            return [];
        }

        $checks = [
            ['ph_low', $reading->ph < $setting->ph_min, $reading->ph, $setting->ph_min, 'pH terlalu rendah'],
            ['ph_high', $reading->ph > $setting->ph_max, $reading->ph, $setting->ph_max, 'pH terlalu tinggi'],
            ['temp_low', $reading->temperature < $setting->temp_min, $reading->temperature, $setting->temp_min, 'Suhu air terlalu rendah'],
            ['temp_high', $reading->temperature > $setting->temp_max, $reading->temperature, $setting->temp_max, 'Suhu air terlalu tinggi'],
        ];

        $created = [];

        foreach ($checks as [$type, $violated, $value, $limit, $label]) {
            if (! $violated) {
                continue;
            }

            $recent = $device->alerts()
                ->where('type', $type)
                ->where('created_at', '>=', now()->subMinutes(self::ALERT_COOLDOWN_MINUTES))
                ->exists();

            if ($recent) {
                continue;
            }

            $created[] = Alert::create([
                'device_id' => $device->id,
                'sensor_reading_id' => $reading->id,
                'type' => $type,
                'value' => $value,
                'limit_value' => $limit,
                'message' => sprintf('%s: %s (batas %s)', $label, $value, $limit),
            ]);
        }

        return $created;
    }
}