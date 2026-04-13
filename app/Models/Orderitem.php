<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Fillable
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'order_id',
        'medicine_id',
        'quantity',
        'price',    // Snapshot of the price at the time of purchase (in IDR)
    ];

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'price' => 'integer',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /** The parent order this item belongs to */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * The medicine that was ordered.
     * Uses withTrashed() so the item still loads even if the medicine
     * has been soft-deleted from the catalog.
     */
    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class)->withTrashed();
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    /** Subtotal for this line (quantity × snapshot price) */
    public function getSubtotalAttribute(): int
    {
        return $this->quantity * $this->price;
    }

    /** Formatted subtotal, e.g. "Rp. 90.000" */
    public function getFormattedSubtotalAttribute(): string
    {
        return 'Rp. ' . number_format($this->subtotal, 0, ',', '.');
    }

    /** Formatted snapshot price, e.g. "Rp. 45.000" */
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp. ' . number_format($this->price, 0, ',', '.');
    }
}