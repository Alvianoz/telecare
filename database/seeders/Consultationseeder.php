<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use App\Models\User;
use App\Models\Doctor;
use App\Models\Consultation;

class ConsultationSeeder extends Seeder
{
    public function run(): void
    {
        $demo  = User::where('email', 'demo@telecare.app')->first();
        $siti  = User::where('email', 'siti@telecare.app')->first();
        $budi  = User::where('email', 'budi@telecare.app')->first();

        $amelia  = Doctor::where('name', 'Dr. Amelia Hart')->first();
        $james   = Doctor::where('name', 'Dr. James Reeves')->first();
        $sofia   = Doctor::where('name', 'Dr. Sofia Chen')->first();
        $marcus  = Doctor::where('name', 'Dr. Marcus Webb')->first();
        $priya   = Doctor::where('name', 'Dr. Priya Sharma')->first();
        $nadia   = Doctor::where('name', 'Dr. Nadia Okafor')->first();

        if (! $demo) {
            $this->command->warn('  ⚠  Skipping ConsultationSeeder — demo user not found.');
            return;
        }

        $consultations = [
            // ── Demo user (Alex) — history of completed consultations ─────────
            [
                'user_id'    => $demo->id,
                'doctor_id'  => $amelia?->id,
                'status'     => 'completed',
                'notes'      => 'Patient reports occasional chest tightness. ECG normal. Advised to monitor HRV trends and reduce caffeine intake. Follow-up in 4 weeks.',
                'started_at' => Carbon::now()->subDays(25)->setTime(10, 0),
                'ended_at'   => Carbon::now()->subDays(25)->setTime(10, 32),
            ],
            [
                'user_id'    => $demo->id,
                'doctor_id'  => $james?->id,
                'status'     => 'completed',
                'notes'      => 'Discussed stress management techniques. CBT exercises recommended. Sleep hygiene improvements discussed. Patient responded positively.',
                'started_at' => Carbon::now()->subDays(18)->setTime(14, 0),
                'ended_at'   => Carbon::now()->subDays(18)->setTime(14, 45),
            ],
            [
                'user_id'    => $demo->id,
                'doctor_id'  => $marcus?->id,
                'status'     => 'completed',
                'notes'      => 'Annual health check. Blood pressure normal. Recommended increasing physical activity to 30 min/day. Vitamin D supplement prescribed.',
                'started_at' => Carbon::now()->subDays(10)->setTime(9, 30),
                'ended_at'   => Carbon::now()->subDays(10)->setTime(9, 55),
            ],
            [
                'user_id'    => $demo->id,
                'doctor_id'  => $sofia?->id,
                'status'     => 'completed',
                'notes'      => 'Referred for headache evaluation. No neurological deficits found. Tension-type headache diagnosed. Lifestyle modifications discussed.',
                'started_at' => Carbon::now()->subDays(5)->setTime(11, 0),
                'ended_at'   => Carbon::now()->subDays(5)->setTime(11, 28),
            ],
            // Upcoming/in-progress consultation for demo user
            [
                'user_id'    => $demo->id,
                'doctor_id'  => $nadia?->id,
                'status'     => 'initiated',
                'notes'      => null,
                'started_at' => Carbon::now()->subMinutes(5),
                'ended_at'   => null,
            ],

            // ── Siti Rahayu — a couple of consultations ───────────────────────
            [
                'user_id'    => $siti?->id,
                'doctor_id'  => $priya?->id,
                'status'     => 'completed',
                'notes'      => 'Mild eczema on forearms. Prescribed topical corticosteroid cream. Avoid known irritants. Review in 2 weeks.',
                'started_at' => Carbon::now()->subDays(12)->setTime(15, 0),
                'ended_at'   => Carbon::now()->subDays(12)->setTime(15, 22),
            ],
            [
                'user_id'    => $siti?->id,
                'doctor_id'  => $marcus?->id,
                'status'     => 'completed',
                'notes'      => 'General check-up. All vitals normal. Iron supplement recommended.',
                'started_at' => Carbon::now()->subDays(3)->setTime(10, 0),
                'ended_at'   => Carbon::now()->subDays(3)->setTime(10, 18),
            ],

            // ── Budi Santoso ──────────────────────────────────────────────────
            [
                'user_id'    => $budi?->id,
                'doctor_id'  => $amelia?->id,
                'status'     => 'completed',
                'notes'      => 'Hypertension follow-up. BP 135/85 — slightly elevated. Medication adjusted. Salt restriction reinforced.',
                'started_at' => Carbon::now()->subDays(8)->setTime(9, 0),
                'ended_at'   => Carbon::now()->subDays(8)->setTime(9, 40),
            ],
            [
                'user_id'    => $budi?->id,
                'doctor_id'  => $james?->id,
                'status'     => 'cancelled',
                'notes'      => 'Patient did not connect.',
                'started_at' => Carbon::now()->subDays(2)->setTime(16, 0),
                'ended_at'   => Carbon::now()->subDays(2)->setTime(16, 0),
            ],
        ];

        foreach ($consultations as $data) {
            if (! $data['user_id'] || ! $data['doctor_id']) continue;

            Consultation::create($data);
        }

        $this->command->info('  ✔  Consultations seeded (' . Consultation::count() . ' total)');
    }
}