<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;

class Medicine extends Model
{
    use HasFactory, SoftDeletes;


    /*
    |--------------------------------------------------------------------------
    | Fillable
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'name',
        'type',             // 'Prescription' | 'OTC' | 'Vitamin' | 'Supplement'
        'description',
        'image',
        'price',            // in IDR (Rupiah), stored as integer
        'stock',
        'rating',           // decimal 0.00 – 5.00
        'sales_count',      // used for "Popular" sorting
        'requires_rx',      // boolean — true for prescription items
        'tag',              // nullable label e.g. 'Popular', 'New', 'Best Seller'
    ];

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
            'rating' => 'float',
            'sales_count' => 'integer',
            'requires_rx' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    /** Filter by medicine type (Prescription, OTC, Vitamin, Supplement) */
    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    /** Only in-stock items */
    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('stock', '>', 0);
    }

    /** Full-text search on name and description */
    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%");
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /** Cart items referencing this medicine */
    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    /** Order line items referencing this medicine */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    /** Full URL for the medicine image, with a default placeholder */
    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : asset('images/medicine-placeholder.png');
    }

    /** Formatted price string, e.g. "Rp. 45.000" */
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp. ' . number_format($this->price, 0, ',', '.');
    }

    /** True when stock is below 10 units */
    public function getIsLowStockAttribute(): bool
    {
        return $this->stock < 10;
    }

    /** All distinct medicine types available in the catalog */
    public static function allTypes(): array
    {
        return static::distinct()->orderBy('type')->pluck('type')->toArray();
    }
}