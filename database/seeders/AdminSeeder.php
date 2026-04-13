<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@telecare.app'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '+62 800-0000-0001',
                'dob' => '1990-01-01',
                'notification_preferences' => [
                    'email_alerts' => true,
                    'push_alerts' => true,
                    'sms_alerts' => true,
                    'weekly_report' => true,
                ],
            ]
        );

        $this->command->info('  ✔  Admin seeded → admin@telecare.app / admin123');
    }
}
