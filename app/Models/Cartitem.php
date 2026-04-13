<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Fillable
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'user_id',
        'medicine_id',
        'quantity',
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
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /** The user who owns this cart item */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** The medicine being held in the cart */
    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    /** Subtotal for this line item (quantity × price) */
    public function getSubtotalAttribute(): int
    {
        return $this->quantity * ($this->medicine->price ?? 0);
    }

    /** Formatted subtotal string, e.g. "Rp. 135.000" */
    public function getFormattedSubtotalAttribute(): string
    {
        return 'Rp. ' . number_format($this->subtotal, 0, ',', '.');
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Increment quantity by the given amount (or create the item if new).
     * Prevents accidentally duplicating rows by using updateOrCreate.
     */
    public static function addForUser(int $userId, int $medicineId, int $qty = 1): static
    {
        $item = static::firstOrNew([
            'user_id'     => $userId,
            'medicine_id' => $medicineId,
        ]);

        $item->quantity = ($item->quantity ?? 0) + $qty;
        $item->save();

        return $item;
    }

    /** Remove a specific cart item, scoped to the given user for safety */
    public static function removeForUser(int $userId, int $cartItemId): bool
    {
        return (bool) static::where('user_id', $userId)
            ->where('id', $cartItemId)
            ->delete();
    }

    /** Clear the entire cart for a user (called after checkout) */
    public static function clearForUser(int $userId): void
    {
        static::where('user_id', $userId)->delete();
    }

    /** Total item count across all cart items for a user */
    public static function countForUser(int $userId): int
    {
        return (int) static::where('user_id', $userId)->sum('quantity');
    }
}