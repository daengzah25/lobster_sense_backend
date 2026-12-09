<?php

namespace Database\Seeders;

use App\Models\Alert;
use App\Models\Device;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DummyAlertSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'muhammadhamzahhadromi@gmail.com')->first();
        $device = $user
            ? Device::where('user_id', $user->id)->where('name', 'Kolam Lobster 1')->first()
            : null;

        if (! $device) {
            $this->command->error('Device dummy untuk akun Google belum ditemukan.');

            return;
        }

        $alerts = [
            [
                'type' => 'temp_high',
                'value' => 31.4,
                'limit_value' => 30.0,
                'message' => 'Data demo: suhu tinggi',
                'hours_ago' => 2,
                'read' => false,
            ],
            [
                'type' => 'ph_low',
                'value' => 6.2,
                'limit_value' => 6.5,
                'message' => 'Data demo: pH rendah',
                'hours_ago' => 5,
                'read' => false,
            ],
            [
                'type' => 'ph_high',
                'value' => 8.8,
                'limit_value' => 8.5,
                'message' => 'Data demo: pH tinggi',
                'hours_ago' => 11,
                'read' => false,
            ],
            [
                'type' => 'temp_low',
                'value' => 23.5,
                'limit_value' => 24.0,
                'message' => 'Data demo: suhu rendah',
                'hours_ago' => 20,
                'read' => true,
            ],
        ];

        foreach ($alerts as $data) {
            $createdAt = Carbon::now()->subHours($data['hours_ago']);

            $alert = Alert::updateOrCreate(
                [
                    'device_id' => $device->id,
                    'message' => $data['message'],
                ],
                [
                    'sensor_reading_id' => null,
                    'type' => $data['type'],
                    'value' => $data['value'],
                    'limit_value' => $data['limit_value'],
                    'read_at' => $data['read'] ? $createdAt : null,
                ],
            );

            $alert->forceFill([
                'created_at' => $createdAt,
                'updated_at' => Carbon::now(),
            ])->save();
        }

        $this->command->info('Data dummy peringatan berhasil disimpan: '.count($alerts).' item.');
    }
}
