<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicineStockEntryItem extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'stock_entry_id',
        'medicine_id',
        'variant_id',
        'packs_received',
        'units_added',
        'pack_cost',
        'subtotal',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'packs_received' => 'integer',
            'units_added' => 'integer',
            'pack_cost' => 'decimal:2',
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

            // Calculate units_added if not set (packs_received x pack_size)
            if (!$model->units_added && $model->variant_id) {
                $variant = MedicineVariant::find($model->variant_id);
                if ($variant) {
                    $model->units_added = $model->packs_received * $variant->pack_size;
                }
            }

            // Auto-calculate subtotal (packs x pack_cost)
            $model->subtotal = $model->pack_cost * $model->packs_received;
        });

        static::created(function ($model) {
            $variant = MedicineVariant::find($model->variant_id);
            if ($variant) {
                // Calculate weighted average cost
                $currentStock = $variant->stock_quantity;
                $currentUnitCost = $variant->unit_cost ?? 0;
                $newUnits = $model->units_added;
                $newUnitCost = $model->unit_cost; // Uses the accessor

                if ($currentStock + $newUnits > 0) {
                    // Weighted Average Formula:
                    // New Avg = (Current Stock × Current Cost + New Units × New Cost) / Total Units
                    $weightedAvgUnitCost = (($currentStock * $currentUnitCost) + ($newUnits * $newUnitCost))
                                           / ($currentStock + $newUnits);

                    // Round to 2 decimal places
                    $weightedAvgUnitCost = round($weightedAvgUnitCost, 2);

                    // Calculate pack cost from unit cost
                    $weightedAvgPackCost = round($weightedAvgUnitCost * $variant->pack_size, 2);

                    // Update variant with new weighted average costs
                    $variant->unit_cost = $weightedAvgUnitCost;
                    $variant->pack_cost = $weightedAvgPackCost;
                }

                // Increment stock (add units)
                $variant->stock_quantity += $newUnits;
                $variant->save();
            }

            // Recalculate entry total
            $model->stockEntry->recalculateTotal();
        });

        static::deleted(function ($model) {
            // Decrement stock on deletion (reversal)
            $variant = MedicineVariant::find($model->variant_id);
            if ($variant) {
                $variant->decrementStock($model->units_added);
            }

            // Recalculate entry total
            $model->stockEntry->recalculateTotal();
        });
    }

    public function stockEntry(): BelongsTo
    {
        return $this->belongsTo(StockEntry::class);
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(MedicineVariant::class, 'variant_id');
    }

    // Display helper
    public function getItemNameAttribute(): string
    {
        $name = $this->medicine->name ?? 'Unknown';
        if ($this->variant) {
            $name .= ' - ' . $this->variant->variant_name;
        }
        return $name;
    }

    // Get unit cost (calculated from pack cost)
    public function getUnitCostAttribute(): float
    {
        if ($this->variant && $this->variant->pack_size > 0) {
            return $this->pack_cost / $this->variant->pack_size;
        }
        return $this->pack_cost;
    }
}
