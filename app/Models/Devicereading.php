<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceReading extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Table
    |--------------------------------------------------------------------------
    | Readings are append-only — never updated, so no need for SoftDeletes.
    */

    protected $table = 'device_readings';

    /*
    |--------------------------------------------------------------------------
    | Fillable
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'user_id',
        'device_id',
        'hrv',              // Heart Rate Variability in bpm
        'sleep_quality',    // 0-100 percentage
        'sweat_quality',    // 0-100 percentage
        'stress_level',     // 0-100 score
        'recorded_at',      // Timestamp from the device itself (may differ from created_at)
    ];

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'hrv'           => 'float',
            'sleep_quality' => 'float',
            'sweat_quality' => 'float',
            'stress_level'  => 'float',
            'recorded_at'   => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    /** Readings within the last N days */
    public function scopeLastDays($query, int $days = 7)
    {
        return $query->where('recorded_at', '>=', now()->subDays($days));
    }

    /** Readings for a specific user */
    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /** The user this reading belongs to */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** The device that produced this reading */
    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    /** "Good" | "Average" | "Poor" label for sleep quality */
    public function getSleepLabelAttribute(): string
    {
        return match (true) {
            $this->sleep_quality >= 85 => 'Good',
            $this->sleep_quality >= 65 => 'Average',
            default                    => 'Poor',
        };
    }

    /** "Low" | "Moderate" | "High" label for stress level */
    public function getStressLabelAttribute(): string
    {
        return match (true) {
            $this->stress_level <= 40 => 'Low',
            $this->stress_level <= 65 => 'Moderate',
            default                   => 'High',
        };
    }
}