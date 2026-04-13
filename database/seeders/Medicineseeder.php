<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Medicine;

class MedicineSeeder extends Seeder
{
    public function run(): void
    {
        $medicines = [
            // ── Vitamins ──────────────────────────────────────────────────────
            [
                'name'        => 'VitaBoost D3',
                'type'        => 'Vitamin',
                'description' => 'High-potency Vitamin D3 1000 IU supplement to support bone health, immune function, and mood regulation.',
                'price'       => 45000,
                'stock'       => 150,
                'rating'      => 4.7,
                'sales_count' => 320,
                'requires_rx' => false,
                'tag'         => 'Popular',
            ],
            [
                'name'        => 'ImmunoShield C 1000',
                'type'        => 'Vitamin',
                'description' => 'Effervescent Vitamin C 1000mg with zinc to boost your immune system and fight oxidative stress.',
                'price'       => 55000,
                'stock'       => 200,
                'rating'      => 4.8,
                'sales_count' => 410,
                'requires_rx' => false,
                'tag'         => 'Popular',
            ],
            [
                'name'        => 'VitaB Complex Plus',
                'type'        => 'Vitamin',
                'description' => 'Complete B-vitamin complex (B1, B2, B3, B5, B6, B7, B9, B12) for energy metabolism and nerve health.',
                'price'       => 62000,
                'stock'       => 95,
                'rating'      => 4.5,
                'sales_count' => 185,
                'requires_rx' => false,
                'tag'         => null,
            ],

            // ── Supplements ───────────────────────────────────────────────────
            [
                'name'        => 'SleepEase Forte',
                'type'        => 'Supplement',
                'description' => 'Natural sleep support with melatonin 5mg, magnesium glycinate, and L-theanine. Non-habit forming.',
                'price'       => 78000,
                'stock'       => 80,
                'rating'      => 4.9,
                'sales_count' => 530,
                'requires_rx' => false,
                'tag'         => 'Best Seller',
            ],
            [
                'name'        => 'OmegaPure 1000',
                'type'        => 'Supplement',
                'description' => 'Ultra-pure Omega-3 fish oil 1000mg (EPA 180mg / DHA 120mg) for heart, brain, and joint health.',
                'price'       => 95000,
                'stock'       => 110,
                'rating'      => 4.6,
                'sales_count' => 270,
                'requires_rx' => false,
                'tag'         => 'New',
            ],
            [
                'name'        => 'MindCalm Extract',
                'type'        => 'Supplement',
                'description' => 'Adaptogen blend of Ashwagandha KSM-66, Rhodiola Rosea, and GABA for stress resilience and mental clarity.',
                'price'       => 110000,
                'stock'       => 45,
                'rating'      => 4.8,
                'sales_count' => 190,
                'requires_rx' => false,
                'tag'         => 'Limited',
            ],
            [
                'name'        => 'CollagenBoost Marine',
                'type'        => 'Supplement',
                'description' => 'Hydrolyzed marine collagen peptides 5000mg with Vitamin C for skin elasticity, hair, and nail strength.',
                'price'       => 125000,
                'stock'       => 60,
                'rating'      => 4.7,
                'sales_count' => 215,
                'requires_rx' => false,
                'tag'         => null,
            ],
            [
                'name'        => 'ProbioFlora Advanced',
                'type'        => 'Supplement',
                'description' => '10 billion CFU multi-strain probiotic with prebiotic fiber to support gut microbiome balance and digestion.',
                'price'       => 88000,
                'stock'       => 70,
                'rating'      => 4.5,
                'sales_count' => 160,
                'requires_rx' => false,
                'tag'         => null,
            ],

            // ── OTC (Over the Counter) ─────────────────────────────────────
            [
                'name'        => 'PainRelief Pro 500',
                'type'        => 'OTC',
                'description' => 'Ibuprofen 500mg for fast relief of headaches, muscle aches, fever, and mild to moderate pain.',
                'price'       => 35000,
                'stock'       => 300,
                'rating'      => 4.4,
                'sales_count' => 620,
                'requires_rx' => false,
                'tag'         => null,
            ],
            [
                'name'        => 'DigestEase Plus',
                'type'        => 'OTC',
                'description' => 'Antacid + simethicone combination for fast relief from heartburn, acid reflux, and bloating.',
                'price'       => 42000,
                'stock'       => 180,
                'rating'      => 4.3,
                'sales_count' => 380,
                'requires_rx' => false,
                'tag'         => null,
            ],
            [
                'name'        => 'AllerClear 10mg',
                'type'        => 'OTC',
                'description' => 'Non-drowsy cetirizine 10mg antihistamine for 24-hour relief from seasonal allergies, hay fever, and hives.',
                'price'       => 48000,
                'stock'       => 220,
                'rating'      => 4.6,
                'sales_count' => 290,
                'requires_rx' => false,
                'tag'         => 'Popular',
            ],
            [
                'name'        => 'CoughClear Syrup',
                'type'        => 'OTC',
                'description' => 'Guaifenesin expectorant syrup 100ml for productive cough relief. Loosens and thins mucus secretions.',
                'price'       => 38000,
                'stock'       => 140,
                'rating'      => 4.2,
                'sales_count' => 175,
                'requires_rx' => false,
                'tag'         => null,
            ],

            // ── Prescription ─────────────────────────────────────────────────
            [
                'name'        => 'CardioGuard 500',
                'type'        => 'Prescription',
                'description' => 'Metformin HCl 500mg for type 2 diabetes management. Controls blood glucose levels. Requires valid prescription.',
                'price'       => 120000,
                'stock'       => 75,
                'rating'      => 4.8,
                'sales_count' => 145,
                'requires_rx' => true,
                'tag'         => 'Rx Required',
            ],
            [
                'name'        => 'HyperControl 10mg',
                'type'        => 'Prescription',
                'description' => 'Amlodipine 10mg calcium channel blocker for hypertension and angina. Requires valid prescription.',
                'price'       => 95000,
                'stock'       => 60,
                'rating'      => 4.7,
                'sales_count' => 120,
                'requires_rx' => true,
                'tag'         => 'Rx Required',
            ],
            [
                'name'        => 'NeuroCalm 0.5mg',
                'type'        => 'Prescription',
                'description' => 'Clonazepam 0.5mg benzodiazepine for anxiety disorders and panic attacks. Strict prescription required.',
                'price'       => 145000,
                'stock'       => 30,
                'rating'      => 4.5,
                'sales_count' => 65,
                'requires_rx' => true,
                'tag'         => 'Rx Required',
            ],
        ];

        foreach ($medicines as $medicine) {
            Medicine::firstOrCreate(
                ['name' => $medicine['name']],
                $medicine
            );
        }

        $this->command->info('  ✔  Medicines seeded (15 total: 3 Vitamins, 5 Supplements, 4 OTC, 3 Prescription)');
    }
}