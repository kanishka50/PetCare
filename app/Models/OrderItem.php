<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'product_id',
        'variant_id',
        'product_name',
        'variant_name',
        'quantity',
        'unit_price',
        'unit_cost',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'unit_cost' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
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
    public function getFullProductNameAttribute(): string
    {
        if ($this->variant_name && $this->variant_name !== 'Standard') {
            return $this->product_name . ' - ' . $this->variant_name;
        }
        return $this->product_name;
    }

    // Profit helpers
    public function getProfitAttribute(): float
    {
        return round(($this->unit_price - $this->unit_cost) * $this->quantity, 2);
    }

    public function getProfitMarginAttribute(): float
    {
        if ($this->unit_cost <= 0) {
            return 0;
        }
        return round((($this->unit_price - $this->unit_cost) / $this->unit_cost) * 100, 2);
    }

    public function getCostTotalAttribute(): float
    {
        return round($this->unit_cost * $this->quantity, 2);
    }
}
