<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Run with:  php artisan db:seed
     * Fresh run: php artisan migrate:fresh --seed
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,         // 0. Admin account (always first)
            DoctorSeeder::class,        // Moved to top as requested
            UserSeeder::class,          // 1. Users first (no dependencies)
            MedicineSeeder::class,      // 3. Medicines (no dependencies)
            DeviceSeeder::class,        // 4. Devices (depends on users)
            DeviceReadingSeeder::class, // 5. Readings (depends on users + devices)
            ConsultationSeeder::class,  // 6. Consultations (depends on users + doctors)
            CartItemSeeder::class,      // 7. Cart items (depends on users + medicines)
            OrderSeeder::class,         // 8. Orders + order items (depends on users + medicines)
        ]);
    }
}