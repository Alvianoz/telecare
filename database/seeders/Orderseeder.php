<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use App\Models\User;
use App\Models\Medicine;
use App\Models\Order;
use App\Models\OrderItem;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $demo = User::where('email', 'demo@telecare.app')->first();
        $siti = User::where('email', 'siti@telecare.app')->first();
        $budi = User::where('email', 'budi@telecare.app')->first();
        $dewi = User::where('email', 'dewi@telecare.app')->first();

        // Helper to get medicine by name
        $med = fn(string $name) => Medicine::where('name', $name)->first();

        $orders = [
            // ── Alex Johnson — 3 orders ───────────────────────────────────────

            // Order 1: Delivered (oldest)
            [
                'user'           => $demo,
                'payment_method' => 'transfer',
                'status'         => 'delivered',
                'address'        => 'Jl. Sudirman No. 45, Jakarta Pusat, DKI Jakarta 10220',
                'created_at'     => Carbon::now()->subDays(28),
                'paid_at'        => Carbon::now()->subDays(27),
                'shipped_at'     => Carbon::now()->subDays(26),
                'delivered_at'   => Carbon::now()->subDays(24),
                'items' => [
                    ['medicine' => $med('VitaBoost D3'),        'qty' => 2],
                    ['medicine' => $med('ImmunoShield C 1000'), 'qty' => 1],
                    ['medicine' => $med('PainRelief Pro 500'),  'qty' => 3],
                ],
            ],

            // Order 2: Shipped (in transit)
            [
                'user'           => $demo,
                'payment_method' => 'ewallet',
                'status'         => 'shipped',
                'address'        => 'Jl. Sudirman No. 45, Jakarta Pusat, DKI Jakarta 10220',
                'created_at'     => Carbon::now()->subDays(5),
                'paid_at'        => Carbon::now()->subDays(5),
                'shipped_at'     => Carbon::now()->subDays(3),
                'delivered_at'   => null,
                'items' => [
                    ['medicine' => $med('SleepEase Forte'), 'qty' => 1],
                    ['medicine' => $med('MindCalm Extract'), 'qty' => 1],
                ],
            ],

            // Order 3: Pending (just placed)
            [
                'user'           => $demo,
                'payment_method' => 'cod',
                'status'         => 'pending',
                'address'        => 'Jl. Sudirman No. 45, Jakarta Pusat, DKI Jakarta 10220',
                'created_at'     => Carbon::now()->subHours(2),
                'paid_at'        => null,
                'shipped_at'     => null,
                'delivered_at'   => null,
                'items' => [
                    ['medicine' => $med('OmegaPure 1000'), 'qty' => 2],
                ],
            ],

            // ── Siti Rahayu — 2 orders ────────────────────────────────────────

            [
                'user'           => $siti,
                'payment_method' => 'transfer',
                'status'         => 'delivered',
                'address'        => 'Jl. Gatot Subroto No. 12, Bandung, Jawa Barat 40261',
                'created_at'     => Carbon::now()->subDays(15),
                'paid_at'        => Carbon::now()->subDays(14),
                'shipped_at'     => Carbon::now()->subDays(13),
                'delivered_at'   => Carbon::now()->subDays(11),
                'items' => [
                    ['medicine' => $med('CollagenBoost Marine'), 'qty' => 1],
                    ['medicine' => $med('VitaB Complex Plus'),   'qty' => 2],
                ],
            ],
            [
                'user'           => $siti,
                'payment_method' => 'ewallet',
                'status'         => 'paid',
                'address'        => 'Jl. Gatot Subroto No. 12, Bandung, Jawa Barat 40261',
                'created_at'     => Carbon::now()->subDays(1),
                'paid_at'        => Carbon::now()->subDays(1),
                'shipped_at'     => null,
                'delivered_at'   => null,
                'items' => [
                    ['medicine' => $med('AllerClear 10mg'),   'qty' => 1],
                    ['medicine' => $med('DigestEase Plus'),   'qty' => 2],
                ],
            ],

            // ── Budi Santoso — 1 cancelled order ─────────────────────────────
            [
                'user'           => $budi,
                'payment_method' => 'transfer',
                'status'         => 'cancelled',
                'address'        => 'Jl. Ahmad Yani No. 88, Surabaya, Jawa Timur 60235',
                'created_at'     => Carbon::now()->subDays(7),
                'paid_at'        => null,
                'shipped_at'     => null,
                'delivered_at'   => null,
                'items' => [
                    ['medicine' => $med('CardioGuard 500'), 'qty' => 1],
                ],
            ],

            // ── Dewi Kusuma — 1 delivered order ──────────────────────────────
            [
                'user'           => $dewi,
                'payment_method' => 'ewallet',
                'status'         => 'delivered',
                'address'        => 'Jl. Diponegoro No. 33, Yogyakarta, DIY 55231',
                'created_at'     => Carbon::now()->subDays(20),
                'paid_at'        => Carbon::now()->subDays(19),
                'shipped_at'     => Carbon::now()->subDays(18),
                'delivered_at'   => Carbon::now()->subDays(16),
                'items' => [
                    ['medicine' => $med('ProbioFlora Advanced'), 'qty' => 2],
                    ['medicine' => $med('VitaBoost D3'),          'qty' => 1],
                    ['medicine' => $med('CoughClear Syrup'),      'qty' => 1],
                ],
            ],
        ];

        foreach ($orders as $orderData) {
            $user = $orderData['user'];
            if (! $user) continue;

            // Calculate total from items
            $total = 0;
            foreach ($orderData['items'] as $itemData) {
                if ($itemData['medicine']) {
                    $total += $itemData['medicine']->price * $itemData['qty'];
                }
            }

            $order = Order::create([
                'user_id'        => $user->id,
                'total'          => $total,
                'address'        => $orderData['address'],
                'payment_method' => $orderData['payment_method'],
                'status'         => $orderData['status'],
                'paid_at'        => $orderData['paid_at'],
                'shipped_at'     => $orderData['shipped_at'],
                'delivered_at'   => $orderData['delivered_at'],
                'created_at'     => $orderData['created_at'],
                'updated_at'     => $orderData['created_at'],
            ]);

            // Create the line items
            foreach ($orderData['items'] as $itemData) {
                if (! $itemData['medicine']) continue;

                OrderItem::create([
                    'order_id'    => $order->id,
                    'medicine_id' => $itemData['medicine']->id,
                    'quantity'    => $itemData['qty'],
                    'price'       => $itemData['medicine']->price, // snapshot
                ]);

                // Increment sales_count on the medicine
                $itemData['medicine']->increment('sales_count', $itemData['qty']);
            }
        }

        $this->command->info('  ✔  Orders seeded (' . Order::count() . ' orders, ' . OrderItem::count() . ' line items)');
    }
}