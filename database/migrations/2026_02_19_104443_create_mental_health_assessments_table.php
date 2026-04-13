<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * mental_health_assessments
     * ─────────────────────────
     * One row per completed questionnaire session.
     * Stores the overall result; individual per-question answers
     * live in mental_health_answers (see next migration).
     *
     * Run: php artisan migrate
     */
    public function up(): void
    {
        Schema::create('mental_health_assessments', function (Blueprint $table) {
            $table->id();

            // ── Ownership ───────────────────────────────────────
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete()
                  ->comment('User who completed the assessment');

            // ── Questionnaire type ──────────────────────────────
            // 'phq9' | 'gad7' | 'pss10' | 'psqi'
            $table->string('type', 20)
                  ->comment('Questionnaire identifier, e.g. phq9');

            // ── Scoring ─────────────────────────────────────────
            // Max score varies by tool:
            //   PHQ-9 → 27  |  GAD-7 → 21  |  PSS-10 → 40  |  PSQI → 21
            $table->unsignedTinyInteger('score')
                  ->comment('Server-calculated total score');

            $table->unsignedTinyInteger('max_score')
                  ->comment('Maximum possible score for this questionnaire type');

            // Percentage for easy chart rendering (score / max_score * 100)
            $table->decimal('score_pct', 5, 2)
                  ->comment('score as a percentage of max_score');

            // ── Interpretation ──────────────────────────────────
            // e.g. 'Minimal', 'Mild', 'Moderate', 'Moderately Severe', 'Severe'
            $table->string('level', 60)
                  ->comment('Human-readable severity label');

            $table->text('recommendation')
                  ->nullable()
                  ->comment('Personalised recommendation text stored at time of assessment');

            // ── Safety flag ─────────────────────────────────────
            // PHQ-9 question 9 (self-harm) answered with value >= 1
            $table->boolean('crisis_flag')
                  ->default(false)
                  ->comment('True if any crisis-indicator question was answered positively');

            // Which question index triggered the crisis flag (nullable)
            $table->unsignedTinyInteger('crisis_question_index')
                  ->nullable()
                  ->comment('0-based index of the crisis question within this questionnaire');

            // ── Timing ──────────────────────────────────────────
            // assessed_at = when user clicked submit (could be passed from frontend)
            // created_at  = when the server saved the record
            $table->timestamp('assessed_at')
                  ->useCurrent()
                  ->comment('When the user finished the assessment');

            $table->timestamps(); // created_at, updated_at

            // ── Indexes ──────────────────────────────────────────
            // Covers: "last 10 PHQ-9 results for user X ordered by date"
            $table->index(['user_id', 'type', 'assessed_at'], 'idx_user_type_date');

            // Covers: "all crisis-flagged records for user X"
            $table->index(['user_id', 'crisis_flag'], 'idx_user_crisis');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mental_health_assessments');
    }
};