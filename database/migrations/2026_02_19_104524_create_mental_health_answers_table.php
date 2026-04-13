<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * mental_health_answers
     * ──────────────────────
     * One row per question per completed assessment session.
     * Linked to mental_health_assessments via assessment_id.
     *
     * Storing answers in a separate table (instead of JSON in the parent)
     * lets you query individual question trends over time, e.g.:
     *   "Show me how the user's score on the sleep question changed over 3 months."
     *
     * Run: php artisan migrate
     */
    public function up(): void
    {
        Schema::create('mental_health_answers', function (Blueprint $table) {
            $table->id();

            // ── Parent assessment ────────────────────────────────
            $table->foreignId('assessment_id')
                  ->constrained('mental_health_assessments')
                  ->cascadeOnDelete()
                  ->comment('The session this answer belongs to');

            // Denormalised for easier querying without always joining
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // ── Question identity ────────────────────────────────
            // 0-based position of this question within the questionnaire
            $table->unsignedTinyInteger('question_index')
                  ->comment('0-based position of this question, e.g. 0–8 for PHQ-9');

            // The full question text stored at time of assessment.
            // Storing it here means the history is accurate even if
            // question wording changes in future versions.
            $table->string('question_text', 500)
                  ->comment('Full question text at time of assessment');

            // ── Answer ───────────────────────────────────────────
            // Raw integer answer chosen by the user (e.g. 0–3 for PHQ-9)
            $table->unsignedTinyInteger('answer_value')
                  ->comment('Numeric value selected by user, e.g. 0=Never … 3=Almost every day');

            // The label displayed to the user for that value (e.g. "Some days")
            $table->string('answer_label', 60)
                  ->comment('Display label of the selected option');

            // ── Safety ───────────────────────────────────────────
            // Mark questions that have a crisis-related meaning.
            // Makes it simple to alert staff / log crisis answers without
            // knowing the question index for every questionnaire type.
            $table->boolean('is_crisis_question')
                  ->default(false)
                  ->comment('True if this question screens for self-harm or crisis');

            $table->timestamps();

            // ── Indexes ──────────────────────────────────────────
            // "Get all answers for assessment 42"
            $table->index('assessment_id');

            // "Get all answers to Q8 (self-harm) for user X over time"
            $table->index(['user_id', 'question_index'], 'idx_user_question');

            // Unique: one answer per question per session
            $table->unique(['assessment_id', 'question_index'], 'uniq_assessment_question');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mental_health_answers');
    }
};