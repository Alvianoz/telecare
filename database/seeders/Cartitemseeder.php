<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Medicine;
use App\Models\CartItem;

class CartItemSeeder extends Seeder
{
    public function run(): void
    {
        $demo = User::where('email', 'demo@telecare.app')->first();
        $dewi = User::where('email', 'dewi@telecare.app')->first();

        if (! $demo) {
            $this->command->warn('  ⚠  Skipping CartItemSeeder — demo user not found.');
            return;
        }

        // Helper closure to get medicine by name safely
        $med = fn(string $name) => Medicine::where('name', $name)->first();

        // ── Demo user (Alex) cart — 3 items ───────────────────────────────────
        $demoCart = [
            ['medicine' => $med('SleepEase Forte'),    'quantity' => 2],
            ['medicine' => $med('OmegaPure 1000'),      'quantity' => 1],
            ['medicine' => $med('ImmunoShield C 1000'), 'quantity' => 3],
        ];

        foreach ($demoCart as $item) {
            if (! $item['medicine']) continue;

            CartItem::firstOrCreate(
                [
                    'user_id'     => $demo->id,
                    'medicine_id' => $item['medicine']->id,
                ],
                ['quantity' => $item['quantity']]
            );
        }

        // ── Dewi Kusuma cart — 2 items ────────────────────────────────────────
        if ($dewi) {
            $dewiCart = [
                ['medicine' => $med('CollagenBoost Marine'), 'quantity' => 1],
                ['medicine' => $med('VitaBoost D3'),          'quantity' => 2],
            ];

            foreach ($dewiCart as $item) {
                if (! $item['medicine']) continue;

                CartItem::firstOrCreate(
                    [
                        'user_id'     => $dewi->id,
                        'medicine_id' => $item['medicine']->id,
                    ],
                    ['quantity' => $item['quantity']]
                );
            }
        }

        $this->command->info('  ✔  Cart items seeded (' . CartItem::count() . ' total across 2 users)');
    }
}