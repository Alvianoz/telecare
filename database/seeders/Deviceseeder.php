<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Device;

class DeviceSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all()->keyBy('email');

        $devices = [
            // ── Alex Johnson (demo user) has two devices ──────────────────────
            [
                'email'          => 'demo@telecare.app',
                'name'           => 'Synawatch Pro 2',
                'serial_number'  => 'SW-PRO-2024-0001',
                'status'         => 'online',
                'battery'        => 67,
                'last_synced_at' => now()->subMinutes(2),
            ],
            [
                'email'          => 'demo@telecare.app',
                'name'           => 'Synaband Lite',
                'serial_number'  => 'SB-LT-2023-0042',
                'status'         => 'offline',
                'battery'        => 12,
                'last_synced_at' => now()->subHours(14),
            ],

            // ── Siti Rahayu ──────────────────────────────────────────────────
            [
                'email'          => 'siti@telecare.app',
                'name'           => 'Synawatch Pro 2',
                'serial_number'  => 'SW-PRO-2024-0078',
                'status'         => 'online',
                'battery'        => 88,
                'last_synced_at' => now()->subMinutes(10),
            ],

            // ── Budi Santoso ─────────────────────────────────────────────────
            [
                'email'          => 'budi@telecare.app',
                'name'           => 'Synawatch Classic',
                'serial_number'  => 'SW-CL-2022-0155',
                'status'         => 'offline',
                'battery'        => 34,
                'last_synced_at' => now()->subDays(2),
            ],

            // ── Dewi Kusuma ──────────────────────────────────────────────────
            [
                'email'          => 'dewi@telecare.app',
                'name'           => 'Synaband Sport',
                'serial_number'  => 'SB-SP-2024-0211',
                'status'         => 'online',
                'battery'        => 55,
                'last_synced_at' => now()->subMinutes(30),
            ],
        ];

        foreach ($devices as $data) {
            $user = $users->get($data['email']);
            if (! $user) continue;

            Device::firstOrCreate(
                ['serial_number' => $data['serial_number']],
                [
                    'user_id'        => $user->id,
                    'name'           => $data['name'],
                    'status'         => $data['status'],
                    'battery'        => $data['battery'],
                    'last_synced_at' => $data['last_synced_at'],
                ]
            );
        }

        $this->command->info('  ✔  Devices seeded (5 total across 4 users)');
    }
}