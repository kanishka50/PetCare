<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MedicineVariant extends Model
{
    protected $fillable = [
        'medicine_id',
        'variant_name',
        'pack_size',
        'unit',
        'unit_price',      // Price per single unit (tablet, ml, etc.)
        'unit_cost',       // Cost per single unit
        'pack_price',      // Selling price per pack
        'pack_cost',       // Cost per pack
        'stock_quantity',  // Total units in stock (not packs)
        'reorder_level',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'pack_size' => 'integer',
            'unit_price' => 'decimal:2',
            'unit_cost' => 'decimal:2',
            'pack_price' => 'decimal:2',
            'pack_cost' => 'decimal:2',
            'stock_quantity' => 'integer',
            'reorder_level' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }

    public function prescriptionItems(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class, 'variant_id');
    }

    public function stockEntryItems(): HasMany
    {
        return $this->hasMany(MedicineStockEntryItem::class, 'variant_id');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'medicine_variant_id');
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
        return $query->whereRaw('stock_quantity <= reorder_level');
    }

    // Helpers
    public function getFullNameAttribute(): string
    {
        return $this->medicine->name . ' - ' . $this->variant_name;
    }

    public function getDisplayNameAttribute(): string
    {
        $name = $this->variant_name;
        if ($this->medicine->strength) {
            $name .= ' (' . $this->medicine->strength . ')';
        }
        return $name;
    }

    public function getStockDisplayAttribute(): string
    {
        return $this->stock_quantity . ' ' . $this->unit;
    }

    public function getPacksInStockAttribute(): float
    {
        if ($this->pack_size > 0) {
            return round($this->stock_quantity / $this->pack_size, 2);
        }
        return $this->stock_quantity;
    }

    public function isLowStock(): bool
    {
        return $this->stock_quantity <= $this->reorder_level;
    }

    public function getUnitProfitMarginAttribute(): ?float
    {
        if (!$this->unit_cost || $this->unit_cost == 0) {
            return null;
        }
        return (($this->unit_price - $this->unit_cost) / $this->unit_cost) * 100;
    }

    public function getPackProfitMarginAttribute(): ?float
    {
        if (!$this->pack_cost || $this->pack_cost == 0) {
            return null;
        }
        return (($this->pack_price - $this->pack_cost) / $this->pack_cost) * 100;
    }

    // Calculate pack price from unit price
    public function calculatePackPrice(): float
    {
        return $this->unit_price * $this->pack_size;
    }

    // Calculate unit price from pack price
    public function calculateUnitPrice(): float
    {
        if ($this->pack_size > 0) {
            return $this->pack_price / $this->pack_size;
        }
        return $this->pack_price;
    }

    // Stock management (in units)
    public function incrementStock(int $units): void
    {
        $this->increment('stock_quantity', $units);
    }

    public function decrementStock(int $units): void
    {
        $this->decrement('stock_quantity', $units);
    }

    // Add stock by packs (converts to units)
    public function addStockByPacks(int $packs): void
    {
        $units = $packs * $this->pack_size;
        $this->incrementStock($units);
    }

    public function hasEnoughStock(int $requiredUnits): bool
    {
        return $this->stock_quantity >= $requiredUnits;
    }

    // Calculate total value of stock
    public function getStockValueAttribute(): float
    {
        return $this->stock_quantity * ($this->unit_price ?? 0);
    }

    public function getStockCostAttribute(): float
    {
        return $this->stock_quantity * ($this->unit_cost ?? 0);
    }
}
