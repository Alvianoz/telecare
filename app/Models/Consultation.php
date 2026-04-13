<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Consultation extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Fillable
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'user_id',
        'doctor_id',
        'status',       // 'initiated' | 'ongoing' | 'completed' | 'cancelled'
        'notes',        // optional post-session notes from the doctor
        'started_at',
        'ended_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ended_at'   => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Constants — Status Values
    |--------------------------------------------------------------------------
    */

    const STATUS_INITIATED = 'initiated';
    const STATUS_ONGOING   = 'ongoing';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    public function scopeRecent($query, int $limit = 5)
    {
        return $query->latest()->take($limit);
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /** The patient who requested the consultation */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** The doctor who handled the consultation */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    /** Duration in minutes, null if not yet ended */
    public function getDurationMinutesAttribute(): ?int
    {
        if (!$this->started_at || !$this->ended_at) {
            return null;
        }

        return (int) $this->started_at->diffInMinutes($this->ended_at);
    }

    /** Human-friendly status label */
    public function getStatusLabelAttribute(): string
    {
        return ucfirst($this->status);
    }

    /** Badge color class (Tailwind-compatible) based on status */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_COMPLETED => 'text-green-400 bg-green-400/10',
            self::STATUS_ONGOING   => 'text-secondary bg-secondary/10',
            self::STATUS_CANCELLED => 'text-red-400 bg-red-400/10',
            default                => 'text-gray-400 bg-gray-400/10',
        };
    }
}