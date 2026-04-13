<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Device extends Model
{
    use HasFactory, SoftDeletes;

    /*
    |--------------------------------------------------------------------------
    | Fillable
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'user_id',
        'name',
        'serial_number',
        'status',       // 'online' | 'offline'
        'battery',      // integer 0-100, nullable until first sync
        'last_synced_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'battery'       => 'integer',
            'last_synced_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    /** Only devices currently marked as online */
    public function scopeOnline($query)
    {
        return $query->where('status', 'online');
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /** The user who owns this device */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** All health readings sent by this device */
    public function readings(): HasMany
    {
        return $this->hasMany(DeviceReading::class);
    }

    /** The most recent reading from this device */
    public function latestReading()
    {
        return $this->hasOne(DeviceReading::class)->latestOfMany();
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    /** Human-friendly last sync string, e.g. "2 min ago" */
    public function getLastSyncedLabelAttribute(): string
    {
        return $this->last_synced_at
            ? $this->last_synced_at->diffForHumans()
            : 'Never';
    }

    /** True when battery is at or below 20 % */
    public function getIsLowBatteryAttribute(): bool
    {
        return $this->battery !== null && $this->battery <= 20;
    }
}