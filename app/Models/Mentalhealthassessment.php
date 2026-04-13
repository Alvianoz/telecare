<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MentalHealthAssessment extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'score',
        'max_score',
        'score_pct',
        'level',
        'recommendation',
        'crisis_flag',
        'crisis_question_index',
        'assessed_at',
    ];

    protected $casts = [
        'crisis_flag'           => 'boolean',
        'score_pct'             => 'decimal:2',
        'assessed_at'           => 'datetime',
    ];

    // ── Relationships ────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(MentalHealthAnswer::class, 'assessment_id')
                    ->orderBy('question_index');
    }

    // ── Scopes ───────────────────────────────────────────────────────

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeCrisis($query)
    {
        return $query->where('crisis_flag', true);
    }

    // ── Accessors ────────────────────────────────────────────────────

    /** Colour key for badge/chart rendering in Blade views. */
    public function getLevelColorAttribute(): string
    {
        return match (true) {
            $this->score <= 4  => 'green',
            $this->score <= 9  => 'purple',
            $this->score <= 14 => 'amber',
            $this->score <= 19 => 'red',
            default            => 'red',
        };
    }
}