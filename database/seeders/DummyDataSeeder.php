<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\SensorReading;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'muhammadhamzahhadromi@gmail.com'],
            ['name' => 'Daeng', 'password' => 'password123'],
        );

        $device = Device::firstOrCreate(
            ['user_id' => $user->id, 'name' => 'Kolam Lobster 1'],
            [
                'location' => 'Lobster Blue Farm Subang',
                'api_key' => 'lobster_'.Str::random(32),
            ],
        );

        $device->readings()->delete();

        $start = now()->subHours(48);
        $rows = [];

        for ($i = 0; $i <= 96; $i++) {
            $time = $start->copy()->addMinutes($i * 30);

            $local = $time->copy()->setTimezone('Asia/Jakarta');
            $hour = $local->hour + $local->minute / 60;
            $daylight = max(0, sin(($hour - 6) / 12 * M_PI));

            $rows[] = [
                'device_id' => $device->id,
                'ph' => round(7.2 + mt_rand(-4, 4) / 10, 2),
                'temperature' => round(27 + 1.5 * $daylight + mt_rand(-3, 3) / 10, 2),
                'light' => min(4095, (int) round(4000 * $daylight) + mt_rand(0, 50)),
                'recorded_at' => $time->toDateTimeString(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        SensorReading::insert($rows);

        $device->update(['last_seen_at' => now()]);

        $this->command->info('Device: '.$device->name);
        $this->command->info('API key: '.$device->api_key);
        $this->command->info('Data sensor dummy: '.count($rows).' baris');
    }
}
