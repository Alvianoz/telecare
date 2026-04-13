<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Device;
use App\Models\DeviceReading;

class MonitoringController extends Controller
{
    /**
     * Accepts random monitoring data and stores it in the database for the authenticated user.
     */
    public function generateRandom(Request $request)
    {
        $user = Auth::user();
        $device = Device::where('user_id', $user->id)->first();
        if (!$device) {
            return response()->json(['error' => 'No device found'], 400);
        }

        $data = $request->only(['hrv', 'sleep_quality', 'sweat_quality', 'stress_level']);
        $reading = new DeviceReading();
        $reading->user_id = $user->id;
        $reading->device_id = $device->id;
        $reading->hrv = $data['hrv'] ?? 0;
        $reading->sleep_quality = $data['sleep_quality'] ?? 0;
        $reading->sweat_quality = $data['sweat_quality'] ?? 0;
        $reading->stress_level = $data['stress_level'] ?? 0;
        $reading->save();

        return response()->json(['success' => true, 'reading_id' => $reading->id]);
    }
    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    | Fetches the latest health readings from the authenticated user's
    | connected devices and passes them to the monitoring view.
    */

    public function index()
    {
        $user = Auth::user();

        // Get the user's first device (or null if none)
        $device = Device::where('user_id', $user->id)->first();

        // Latest snapshot metrics
        $latest = DeviceReading::where('user_id', $user->id)
            ->latest()
            ->first();

        // Last 14 readings for HRV chart
        $hrvReadings = DeviceReading::where('user_id', $user->id)
            ->latest()
            ->take(14)
            ->get(['hrv', 'created_at'])
            ->reverse()
            ->values();

        // Last 14 readings for Stress chart
        $stressReadings = DeviceReading::where('user_id', $user->id)
            ->latest()
            ->take(14)
            ->get(['stress_level', 'created_at'])
            ->reverse()
            ->values();

        // Last 14 readings for chart JS
        $readings = DeviceReading::where('user_id', $user->id)
            ->latest()
            ->take(14)
            ->get();

        return view('pages.monitoring', [
            'currentHrv'     => $latest?->hrv ?? 0,
            'sleepQuality'   => $latest?->sleep_quality ?? 0,
            'sweatQuality'   => $latest?->sweat_quality ?? 0,
            'hrvReadings'    => $hrvReadings,
            'stressReadings' => $stressReadings,
            'device'         => $device,
            'latest'         => $latest,
            'readings'       => $readings,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | AI Summary (AJAX)
    |--------------------------------------------------------------------------
    | Called when the user clicks "Generate" on the dashboard.
    | Returns a JSON response consumed by the frontend JS.
    */

    public function generateSummary(Request $request)
    {
        $user = Auth::user();

        $readings = DeviceReading::where('user_id', $user->id)
            ->latest()
            ->take(7)
            ->get();

        // Build a simple rule-based summary
        // Replace this section with an actual LLM/AI call if needed
        $avgHrv    = $readings->avg('hrv') ?? 0;
        $avgSleep  = $readings->avg('sleep_quality') ?? 0;
        $avgSweat  = $readings->avg('sweat_quality') ?? 0;
        $avgStress = $readings->avg('stress_level') ?? 0;

        $summary = $this->buildSummary($avgHrv, $avgSleep, $avgSweat, $avgStress);

        return response()->json(['summary' => $summary]);
    }

    /*
    |--------------------------------------------------------------------------
    | Private Helpers
    |--------------------------------------------------------------------------
    */

    private function buildSummary(float $hrv, float $sleep, float $sweat, float $stress): string
    {
        $parts = [];

        // HRV
        if ($hrv >= 70) {
            $parts[] = "Your HRV of <strong>{$hrv} bpm</strong> is excellent — great cardiovascular adaptability.";
        } elseif ($hrv >= 50) {
            $parts[] = "Your HRV of <strong>{$hrv} bpm</strong> is within a normal range. Consistent sleep and exercise can improve it further.";
        } else {
            $parts[] = "Your HRV of <strong>{$hrv} bpm</strong> is lower than ideal. Consider reducing stress and improving your sleep schedule.";
        }

        // Sleep
        if ($sleep >= 85) {
            $parts[] = "Sleep quality at <strong>{$sleep}%</strong> is great — keep your current routine going.";
        } elseif ($sleep >= 70) {
            $parts[] = "Sleep quality at <strong>{$sleep}%</strong> is good. Aim for 85%+ by keeping a consistent bedtime.";
        } else {
            $parts[] = "Sleep quality at <strong>{$sleep}%</strong> needs attention. Avoid screens 1 hour before bed and limit caffeine after 2 PM.";
        }

        // Sweat
        if ($sweat >= 70) {
            $parts[] = "Sweat quality at <strong>{$sweat}%</strong> indicates good hydration levels.";
        } else {
            $parts[] = "Sweat quality at <strong>{$sweat}%</strong> suggests you could be more hydrated. Aim for 2–3 liters of water daily.";
        }

        // Stress
        if ($stress <= 40) {
            $parts[] = "Your stress levels are <strong>low and well-managed</strong>. Keep it up!";
        } elseif ($stress <= 60) {
            $parts[] = "Stress is <strong>moderate at {$stress}</strong>. Try short breathing exercises during high-activity periods.";
        } else {
            $parts[] = "Stress levels are <strong>elevated at {$stress}</strong>. Consider mindfulness sessions or light walks to bring this down.";
        }

        return implode(' ', $parts);
    }
}