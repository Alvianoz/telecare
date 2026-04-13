<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    // Role constants
    public const ROLE_USER = 'user';
    public const ROLE_APOTEKER = 'apoteker';
    public const ROLE_DOCTOR = 'doctor';
    public const ROLE_ADMIN = 'admin';
    use HasFactory, Notifiable, SoftDeletes;

    /*
    |--------------------------------------------------------------------------
    | Fillable
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'dob',
        'avatar',
        'notification_preferences',
        'role',
    ];

    /*
    |--------------------------------------------------------------------------
    | Hidden
    |--------------------------------------------------------------------------
    */

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'dob' => 'date',
            'password' => 'hashed',
            'notification_preferences' => 'array',
            'role' => 'string',
        ];
    }
    /**
     * Check if user has a specific role
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Check if user is a doctor
     */
    public function isDoctor(): bool
    {
        return $this->role === self::ROLE_DOCTOR;
    }

    /**
     * Check if user is an apoteker
     */
    public function isApoteker(): bool
    {
        return $this->role === self::ROLE_APOTEKER;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Check if user is a regular user
     */
    public function isUser(): bool
    {
        return $this->role === self::ROLE_USER;
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /** The public Doctor profile (if the user role is doctor) */
    public function doctorProfile()
    {
        return $this->hasOne(Doctor::class);
    }

    /** Devices registered by the user */
    public function devices(): HasMany
    {
        return $this->hasMany(Device::class);
    }

    /** Raw readings coming from the user's devices */
    public function deviceReadings(): HasMany
    {
        return $this->hasMany(DeviceReading::class);
    }

    /** Consultation sessions the user has started */
    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }

    /** Items currently in the user's cart */
    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    /** Orders placed by the user */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Chat / Messages
    |--------------------------------------------------------------------------
    */

    /** Messages sent by the user */
    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /** Messages received by the user */
    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    /** Returns the avatar URL or a placeholder if none is set */
    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar
            ? asset('storage/' . $this->avatar)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=8B5CF6&color=fff';
    }
}