<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // Relationships
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function activeVariants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->where('is_active', true);
    }

    public function defaultVariant(): HasOne
    {
        return $this->hasOne(ProductVariant::class)->where('is_active', true)->orderBy('id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('display_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    /**
     * Get the primary image path (accessor for convenience in views).
     * Falls back to first image if no primary is set.
     */
    public function getImageAttribute(): ?string
    {
        // First try to get the primary image
        $primary = $this->primaryImage;
        if ($primary) {
            return $primary->image_path;
        }

        // Fall back to first image if no primary is set
        $firstImage = $this->images()->first();
        return $firstImage?->image_path;
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function stockEntryItems(): HasMany
    {
        return $this->hasMany(ProductStockEntryItem::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInStock($query)
    {
        return $query->whereHas('variants', function ($q) {
            $q->where('is_active', true)->where('stock_quantity', '>', 0);
        });
    }

    public function scopeOfBrand($query, int $brandId)
    {
        return $query->where('brand_id', $brandId);
    }

    public function scopeInCategory($query, int $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    // Stock helpers (based on variants)
    public function isInStock(): bool
    {
        return $this->variants()->where('is_active', true)->where('stock_quantity', '>', 0)->exists();
    }

    public function getTotalStockAttribute(): int
    {
        return $this->variants()->where('is_active', true)->sum('stock_quantity');
    }

    public function hasLowStock(): bool
    {
        return $this->variants()
            ->whereColumn('stock_quantity', '<=', 'reorder_level')
            ->where('is_active', true)
            ->exists();
    }

    // Price helpers (based on variants)
    public function getMinPriceAttribute(): ?float
    {
        $variant = $this->variants()->where('is_active', true)->orderBy('price')->first();
        return $variant ? $variant->selling_price : null;
    }

    public function getMaxPriceAttribute(): ?float
    {
        $variant = $this->variants()->where('is_active', true)->orderByDesc('price')->first();
        return $variant ? $variant->selling_price : null;
    }

    public function getPriceRangeAttribute(): string
    {
        $min = $this->min_price;
        $max = $this->max_price;

        if (!$min) {
            return 'N/A';
        }

        if ($min === $max) {
            return 'Rs. ' . number_format($min, 2);
        }

        return 'Rs. ' . number_format($min, 2) . ' - Rs. ' . number_format($max, 2);
    }

    // Check if product has any discount
    public function hasActiveDiscount(): bool
    {
        return $this->variants()->where('is_active', true)
            ->whereNotNull('discount_percentage')
            ->where('discount_percentage', '>', 0)
            ->where(function ($q) {
                $q->whereNull('discount_start_date')
                  ->orWhere('discount_start_date', '<=', now()->toDateString());
            })
            ->where(function ($q) {
                $q->whereNull('discount_end_date')
                  ->orWhere('discount_end_date', '>=', now()->toDateString());
            })
            ->exists();
    }

    // Review helpers
    public function getAverageRatingAttribute(): float
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    public function getReviewCountAttribute(): int
    {
        return $this->reviews()->count();
    }
}
