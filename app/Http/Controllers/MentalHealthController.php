<?php

namespace App\Http\Controllers;

use App\Models\MentalHealthAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MentalHealthController extends Controller
{
    // ──────────────────────────────────────────────
    // VIEWS
    // ──────────────────────────────────────────────

    /**
     * GET /mental-health
     * Main mental health hub page.
     * Passes the user's latest PHQ-9 result (if any) to the view.
     */
    public function index()
    {
        // Retrieve the latest PHQ-9 assessment for the current user
        // Replace with your actual model/query when DB is ready:
        // $latestAssessment = MentalHealthAssessment::where('user_id', Auth::id())
        //     ->where('type', 'phq9')
        //     ->latest()
        //     ->first();

        // Placeholder history for the chart (4 most recent scores)
        $scoreHistory = [
            ['label' => 'Jun 1', 'score' => 12],
            ['label' => 'Jun 8', 'score' => 9],
            ['label' => 'Jun 16', 'score' => 6],
            ['label' => 'Jun 24', 'score' => 4],
        ];

        // Placeholder history for UCLA Loneliness Scale
        $uclaHistory = [
            ['label' => 'Jun 2', 'score' => 45],
            ['label' => 'Jun 15', 'score' => 38],
            ['label' => 'Jun 28', 'score' => 30],
            ['label' => 'Jul 10', 'score' => 24],
        ];

        $latestScore = 4;  // last PHQ-9 score
        $wellbeingScore = 70; // overall calculated wellbeing 0–100

        return view('pages.mental-health', compact('scoreHistory', 'uclaHistory', 'latestScore', 'wellbeingScore'));
    }

    /**
     * GET /mental-health/depression-scale
     * Shows the PHQ-9 questionnaire page.
     */
    public function depressionScale()
    {
        return view('pages.depression-scale');
    }

    // ──────────────────────────────────────────────
    // ACTIONS
    // ──────────────────────────────────────────────

    /**
     * POST /mental-health/depression-scale
     * Saves the submitted PHQ-9 answers and calculated score to the database.
     *
     * Expected payload:
     *   answers[0..8] => integer 0–3  (one per question)
     *   total_score   => integer 0–27
     *
     * The scoring, interpretation label, and recommendation are derived
     * server-side to prevent client-side tampering.
     */
    public function storeDepressionScale(Request $request)
    {
        $request->validate([
            'answers' => ['required', 'array', 'size:9'],
            'answers.*' => ['required', 'integer', 'min:0', 'max:3'],
            'total_score' => ['required', 'integer', 'min:0', 'max:27'],
        ]);

        $answers = $request->input('answers');
        $totalScore = array_sum($answers); // recalculate server-side

        $level = $this->interpretScore($totalScore);

        // Save to DB – uncomment and adjust when your model is ready:
        // MentalHealthAssessment::create([
        //     'user_id'    => Auth::id(),
        //     'type'       => 'phq9',
        //     'answers'    => json_encode($answers),
        //     'score'      => $totalScore,
        //     'level'      => $level['label'],
        //     'assessed_at'=> now(),
        // ]);

        // Return the result as JSON so the front-end can display it,
        // OR redirect to a results page if you prefer a server-rendered flow.
        return response()->json([
            'score' => $totalScore,
            'level' => $level['label'],
            'description' => $level['description'],
            'recommendation' => $level['recommendation'],
            'crisis' => $answers[8] >= 1, // Q9 self-harm flag
        ]);
    }

    // ──────────────────────────────────────────────
    // HELPERS
    // ──────────────────────────────────────────────

    /**
     * Map a PHQ-9 total score to its clinical interpretation.
     * Based on Kroenke & Spitzer (2002) thresholds.
     */
    private function interpretScore(int $score): array
    {
        return match (true) {
            $score <= 4 => [
                'label' => 'Minimal or No Depression',
                'description' => 'Your responses suggest little to no depression symptoms at this time.',
                'recommendation' => 'Continue your current healthy habits. Regular check-ins every few weeks will help you stay on top of your mental wellbeing.',
            ],
            $score <= 9 => [
                'label' => 'Mild Depression',
                'description' => 'Some symptoms of depression are present but may not significantly impact daily functioning.',
                'recommendation' => 'Consider lifestyle adjustments: regular exercise, consistent sleep, and social connection. Talking to a counselor can be beneficial.',
            ],
            $score <= 14 => [
                'label' => 'Moderate Depression',
                'description' => 'Moderate depression symptoms are present and may be affecting your daily life.',
                'recommendation' => 'We recommend speaking with a mental health professional. A therapist can provide structured support and discuss treatment options.',
            ],
            $score <= 19 => [
                'label' => 'Moderately Severe Depression',
                'description' => 'Significant depressive symptoms are present and are likely impacting your quality of life.',
                'recommendation' => 'Please consult a mental health professional or your doctor as soon as possible. Active treatment is usually recommended at this level.',
            ],
            default => [
                'label' => 'Severe Depression',
                'description' => 'Severe depressive symptoms are present. This requires prompt professional attention.',
                'recommendation' => 'Please seek professional help immediately. Contact your doctor, a psychiatrist, or a crisis support line today.',
            ],
        };
    }
}