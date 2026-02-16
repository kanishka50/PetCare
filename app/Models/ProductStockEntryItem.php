<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductStockEntryItem extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'stock_entry_id',
        'product_id',
        'variant_id',
        'quantity',
        'unit_cost',
        'subtotal',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_cost' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->created_at) {
                $model->created_at = now();
            }
            // Auto-calculate subtotal
            $model->subtotal = $model->unit_cost * $model->quantity;
        });

        static::created(function ($model) {
            $variant = ProductVariant::find($model->variant_id);
            if ($variant) {
                // Calculate weighted average cost before adding stock
                $variant->updateCostPrice($model->unit_cost, $model->quantity);

                // Increment stock
                $variant->incrementStock($model->quantity);
            }

            // Recalculate entry total
            $model->stockEntry->recalculateTotal();
        });

        static::deleted(function ($model) {
            // Decrement stock on deletion (reversal)
            $variant = ProductVariant::find($model->variant_id);
            if ($variant) {
                $variant->decrementStock($model->quantity);
            }

            // Recalculate entry total
            $model->stockEntry->recalculateTotal();
        });
    }

    public function stockEntry(): BelongsTo
    {
        return $this->belongsTo(StockEntry::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    // Display helper
    public function getItemNameAttribute(): string
    {
        $name = $this->product->name ?? 'Unknown';
        if ($this->variant) {
            $name .= ' - ' . $this->variant->variant_name;
        }
        return $name;
    }
}
