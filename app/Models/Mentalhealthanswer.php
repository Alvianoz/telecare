<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MentalHealthAnswer extends Model
{
    protected $fillable = [
        'assessment_id',
        'user_id',
        'question_index',
        'question_text',
        'answer_value',
        'answer_label',
        'is_crisis_question',
    ];

    protected $casts = [
        'is_crisis_question' => 'boolean',
    ];

    // ── Relationships ────────────────────────────────────────────────

    public function assessment(): BelongsTo
    {
        return $this->belongsTo(MentalHealthAssessment::class, 'assessment_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}