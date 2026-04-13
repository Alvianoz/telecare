<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Doctor extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Fillable
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'user_id',
        'name',
        'medical_field',
        'description',
        'avatar',
        'rating',               // decimal 0.00 – 5.00
        'years_of_experience',
        'is_available',         // boolean — live availability flag
        'consultation_fee',     // in IDR (Rupiah)
    ];

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'rating' => 'float',
            'years_of_experience' => 'integer',
            'is_available' => 'boolean',
            'consultation_fee' => 'integer',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    /** Only doctors currently available */
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_available', true);
    }

    /** Filter by medical specialization */
    public function scopeInField(Builder $query, string $field): Builder
    {
        return $query->where('medical_field', $field);
    }

    /** Full-text search across name, field, and description */
    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
                ->orWhere('medical_field', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%");
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /** The User account linked to this Doctor profile */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** All consultations this doctor has had */
    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    /** Avatar URL with purple-branded fallback */
    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar
            ? asset('storage/' . $this->avatar)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=8B5CF6&color=fff';
    }

    /** Formatted consultation fee, e.g. "Rp. 75.000" */
    public function getFormattedFeeAttribute(): string
    {
        return 'Rp. ' . number_format($this->consultation_fee, 0, ',', '.');
    }

    /** List of all unique medical fields in the database */
    public static function allFields(): array
    {
        return static::distinct()->orderBy('medical_field')->pluck('medical_field')->toArray();
    }
}