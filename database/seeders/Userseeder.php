<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ── Demo admin / test account ──────────────────────────────────────────
        User::firstOrCreate(
            ['email' => 'demo@telecare.app'],
            [
                'name'     => 'Alex Johnson',
                'password' => Hash::make('password'),
                'phone'    => '+62 812-3456-7890',
                'dob'      => '1995-04-22',
                'notification_preferences' => [
                    'email_alerts'  => true,
                    'push_alerts'   => true,
                    'sms_alerts'    => false,
                    'weekly_report' => true,
                ],
            ]
        );

        // ── Additional sample users ────────────────────────────────────────────
        $users = [
            [
                'name'     => 'Siti Rahayu',
                'email'    => 'siti@telecare.app',
                'password' => Hash::make('password'),
                'phone'    => '+62 813-9876-5432',
                'dob'      => '1990-08-15',
                'notification_preferences' => [
                    'email_alerts'  => true,
                    'push_alerts'   => false,
                    'sms_alerts'    => true,
                    'weekly_report' => false,
                ],
            ],
            [
                'name'     => 'Budi Santoso',
                'email'    => 'budi@telecare.app',
                'password' => Hash::make('password'),
                'phone'    => '+62 821-5555-1234',
                'dob'      => '1988-12-03',
                'notification_preferences' => [
                    'email_alerts'  => false,
                    'push_alerts'   => true,
                    'sms_alerts'    => false,
                    'weekly_report' => true,
                ],
            ],
            [
                'name'     => 'Dewi Kusuma',
                'email'    => 'dewi@telecare.app',
                'password' => Hash::make('password'),
                'phone'    => '+62 856-7890-3456',
                'dob'      => '2000-02-29',
                'notification_preferences' => [
                    'email_alerts'  => true,
                    'push_alerts'   => true,
                    'sms_alerts'    => true,
                    'weekly_report' => true,
                ],
            ],
        ];

        foreach ($users as $userData) {
            User::firstOrCreate(['email' => $userData['email']], $userData);
        }

        $this->command->info('  ✔  Users seeded (4 total, demo@telecare.app / password)');
    }
}