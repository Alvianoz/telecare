<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Add a demo doctor account so we have someone to test the chat with
        User::firstOrCreate(
            ['email' => 'doctor@telecare.app'],
            [
                'name' => 'Dr. Jane Smith',
                'password' => Hash::make('doctor123'),
                'role' => User::ROLE_DOCTOR,
                'phone' => '+62 811-2222-3333',
                'dob' => '1980-05-15',
                'notification_preferences' => [
                    'email_alerts' => true,
                    'push_alerts' => true,
                    'sms_alerts' => false,
                    'weekly_report' => true,
                ],
            ]
        );

        User::firstOrCreate(
            ['email' => 'doctor2@telecare.app'],
            [
                'name' => 'Dr. Andi Pratama',
                'password' => Hash::make('doctor123'),
                'role' => User::ROLE_DOCTOR,
                'phone' => '+62 822-4444-5555',
                'dob' => '1975-10-20',
                'notification_preferences' => [
                    'email_alerts' => true,
                    'push_alerts' => true,
                    'sms_alerts' => true,
                    'weekly_report' => false,
                ],
            ]
        );

        $this->command->info('  ✔  Doctor accounts seeded (doctor@telecare.app / doctor123)');
    }
}