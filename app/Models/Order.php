<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Fillable
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'user_id',
        'total',            // in IDR, integer
        'address',
        'payment_method',   // 'transfer' | 'cod' | 'ewallet'
        'status',           // 'pending' | 'paid' | 'shipped' | 'delivered' | 'cancelled'
        'paid_at',
        'shipped_at',
        'delivered_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | Constants — Status Values
    |--------------------------------------------------------------------------
    */

    const STATUS_PENDING   = 'pending';
    const STATUS_PAID      = 'paid';
    const STATUS_SHIPPED   = 'shipped';
    const STATUS_DELIVERED = 'delivered';
    const STATUS_CANCELLED = 'cancelled';

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'total'        => 'integer',
            'paid_at'      => 'datetime',
            'shipped_at'   => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /** The user who placed this order */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** All line items belonging to this order */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    /** Formatted total, e.g. "Rp. 215.000" */
    public function getFormattedTotalAttribute(): string
    {
        return 'Rp. ' . number_format($this->total, 0, ',', '.');
    }

    /** Human-readable payment method label */
    public function getPaymentLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'transfer' => 'Bank Transfer',
            'cod'      => 'Cash on Delivery',
            'ewallet'  => 'E-Wallet',
            default    => ucfirst($this->payment_method),
        };
    }

    /** Tailwind badge color for the current status */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_DELIVERED => 'text-green-400 bg-green-400/10',
            self::STATUS_SHIPPED   => 'text-blue-400 bg-blue-400/10',
            self::STATUS_PAID      => 'text-secondary bg-secondary/10',
            self::STATUS_CANCELLED => 'text-red-400 bg-red-400/10',
            default                => 'text-gray-400 bg-gray-400/10',  // pending
        };
    }
}