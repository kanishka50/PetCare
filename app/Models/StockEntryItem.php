<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockEntryItem extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'stock_entry_id',
        'product_id',
        'variant_id',
        'medicine_id',
        'medicine_variant_id',
        'quantity',
        'unit_cost',
        'subtotal',
        'expiry_date',
        'batch_number',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_cost' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'expiry_date' => 'date',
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
            // Increment stock when item is created
            if ($model->variant_id) {
                // Product variant
                $variant = ProductVariant::find($model->variant_id);
                if ($variant) {
                    $variant->incrementStock($model->quantity);
                }
            } elseif ($model->medicine_variant_id) {
                // Medicine variant
                $medicineVariant = MedicineVariant::find($model->medicine_variant_id);
                if ($medicineVariant) {
                    $medicineVariant->incrementStock($model->quantity);

                    // Update batch number and expiry if provided
                    if ($model->batch_number || $model->expiry_date) {
                        $medicineVariant->update([
                            'batch_number' => $model->batch_number ?? $medicineVariant->batch_number,
                            'expiry_date' => $model->expiry_date ?? $medicineVariant->expiry_date,
                        ]);
                    }
                }
            }

            // Recalculate entry total
            $model->stockEntry->recalculateTotal();
        });

        static::deleted(function ($model) {
            // Decrement stock on deletion (reversal)
            if ($model->variant_id) {
                $variant = ProductVariant::find($model->variant_id);
                if ($variant) {
                    $variant->decrementStock($model->quantity);
                }
            } elseif ($model->medicine_variant_id) {
                $medicineVariant = MedicineVariant::find($model->medicine_variant_id);
                if ($medicineVariant) {
                    $medicineVariant->decrementStock($model->quantity);
                }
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

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }

    public function medicineVariant(): BelongsTo
    {
        return $this->belongsTo(MedicineVariant::class, 'medicine_variant_id');
    }

    // Check if this is a medicine entry item
    public function isMedicineItem(): bool
    {
        return $this->medicine_id !== null;
    }

    // Check if this is a product entry item
    public function isProductItem(): bool
    {
        return $this->product_id !== null;
    }

    // Display helper
    public function getItemFullNameAttribute(): string
    {
        if ($this->isMedicineItem()) {
            if ($this->medicineVariant) {
                return $this->medicine->name . ' - ' . $this->medicineVariant->variant_name;
            }
            return $this->medicine->name;
        }

        if ($this->variant) {
            return $this->product->name . ' - ' . $this->variant->variant_name;
        }
        return $this->product->name ?? '';
    }

    // Legacy alias
    public function getProductFullNameAttribute(): string
    {
        return $this->getItemFullNameAttribute();
    }
}
