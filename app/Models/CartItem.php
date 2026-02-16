<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $fillable = [
        'customer_id',
        'product_id',
        'variant_id',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    public function getSubtotalAttribute(): float
    {
        if ($this->variant) {
            return $this->quantity * $this->variant->selling_price;
        }
        return 0;
    }

    public function getUnitPriceAttribute(): float
    {
        return $this->variant ? $this->variant->selling_price : 0;
    }

    public function getOriginalPriceAttribute(): float
    {
        return $this->variant ? $this->variant->price : 0;
    }

    public function hasDiscount(): bool
    {
        return $this->variant && $this->variant->hasActiveDiscount();
    }

    public function getDiscountAmountAttribute(): float
    {
        if ($this->hasDiscount()) {
            return $this->variant->discount_amount * $this->quantity;
        }
        return 0;
    }

    // Check if item is still available
    public function isAvailable(): bool
    {
        return $this->product
            && $this->product->is_active
            && $this->variant
            && $this->variant->is_active
            && $this->variant->stock_quantity >= $this->quantity;
    }

    // Get available stock
    public function getAvailableStockAttribute(): int
    {
        return $this->variant ? $this->variant->stock_quantity : 0;
    }
}
