<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'variant_name',
        'price',
        'cost_price',
        'stock_quantity',
        'discount_percentage',
        'discount_start_date',
        'discount_end_date',
        'reorder_level',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'discount_percentage' => 'decimal:2',
            'discount_start_date' => 'date',
            'discount_end_date' => 'date',
            'reorder_level' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class, 'variant_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'variant_id');
    }

    public function appointmentProducts(): HasMany
    {
        return $this->hasMany(AppointmentProduct::class, 'variant_id');
    }

    public function stockEntryItems(): HasMany
    {
        return $this->hasMany(ProductStockEntryItem::class, 'variant_id');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'variant_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock_quantity', '>', 0);
    }

    public function scopeLowStock($query)
    {
        return $query->whereColumn('stock_quantity', '<=', 'reorder_level')
            ->where('stock_quantity', '>', 0);
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('stock_quantity', '<=', 0);
    }

    // Discount helpers
    public function hasActiveDiscount(): bool
    {
        if (!$this->discount_percentage || $this->discount_percentage <= 0) {
            return false;
        }

        $today = now()->toDateString();

        if ($this->discount_start_date && $today < $this->discount_start_date->toDateString()) {
            return false;
        }

        if ($this->discount_end_date && $today > $this->discount_end_date->toDateString()) {
            return false;
        }

        return true;
    }

    public function getSellingPriceAttribute(): float
    {
        if ($this->hasActiveDiscount()) {
            return round($this->price * (1 - $this->discount_percentage / 100), 2);
        }
        return (float) $this->price;
    }

    public function getDiscountAmountAttribute(): float
    {
        if ($this->hasActiveDiscount()) {
            return round($this->price * ($this->discount_percentage / 100), 2);
        }
        return 0;
    }

    // Stock helpers
    public function isInStock(): bool
    {
        return $this->stock_quantity > 0;
    }

    public function isLowStock(): bool
    {
        return $this->stock_quantity <= $this->reorder_level && $this->stock_quantity > 0;
    }

    public function isOutOfStock(): bool
    {
        return $this->stock_quantity <= 0;
    }

    public function decrementStock(int $quantity): bool
    {
        if ($this->stock_quantity < $quantity) {
            return false;
        }

        $this->decrement('stock_quantity', $quantity);
        return true;
    }

    public function incrementStock(int $quantity): void
    {
        $this->increment('stock_quantity', $quantity);
    }

    // Display helpers
    public function getFullNameAttribute(): string
    {
        return $this->product->name . ' - ' . $this->variant_name;
    }

    // Profit helpers
    public function getProfitMarginAttribute(): float
    {
        if ($this->cost_price <= 0) {
            return 0;
        }
        return round((($this->selling_price - $this->cost_price) / $this->cost_price) * 100, 2);
    }

    public function getProfitAmountAttribute(): float
    {
        return round($this->selling_price - $this->cost_price, 2);
    }

    // Update cost price using weighted average when new stock arrives
    public function updateCostPrice(float $newUnitCost, int $newQuantity): void
    {
        $currentStock = $this->stock_quantity;
        $currentCost = $this->cost_price ?? 0;

        if ($currentStock + $newQuantity > 0) {
            $weightedAverage = (($currentCost * $currentStock) + ($newUnitCost * $newQuantity)) / ($currentStock + $newQuantity);
            $this->update(['cost_price' => round($weightedAverage, 2)]);
        }
    }
}
