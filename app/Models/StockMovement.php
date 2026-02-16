<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'variant_id',
        'medicine_variant_id',
        'movement_type',
        'quantity',
        'quantity_before',
        'quantity_after',
        'unit_cost',
        'reference_type',
        'reference_id',
        'notes',
        'created_by',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'quantity_before' => 'integer',
            'quantity_after' => 'integer',
            'unit_cost' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    public function medicineVariant(): BelongsTo
    {
        return $this->belongsTo(MedicineVariant::class, 'medicine_variant_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Check if this is a medicine movement
    public function isMedicineMovement(): bool
    {
        return $this->medicine_variant_id !== null;
    }

    // Check if this is a product movement
    public function isProductMovement(): bool
    {
        return $this->variant_id !== null;
    }

    // Get the item (variant or medicine variant)
    public function getItemAttribute()
    {
        return $this->isMedicineMovement() ? $this->medicineVariant : $this->variant;
    }

    public function getItemNameAttribute(): string
    {
        if ($this->isMedicineMovement() && $this->medicineVariant) {
            return $this->medicineVariant->medicine->name . ' - ' . $this->medicineVariant->variant_name;
        }
        if ($this->variant) {
            return $this->variant->product->name . ' - ' . $this->variant->variant_name;
        }
        return 'Unknown';
    }

    // Get the related reference model (stock_entry, order, appointment)
    public function getReference()
    {
        if (!$this->reference_type || !$this->reference_id) {
            return null;
        }

        return match ($this->reference_type) {
            'stock_entry' => StockEntry::find($this->reference_id),
            'order' => Order::find($this->reference_id),
            'appointment' => Appointment::find($this->reference_id),
            default => null,
        };
    }

    // Scopes
    public function scopeStockIn($query)
    {
        return $query->where('movement_type', 'stock_in');
    }

    public function scopeSales($query)
    {
        return $query->where('movement_type', 'sale');
    }

    public function scopeAdjustments($query)
    {
        return $query->where('movement_type', 'adjustment');
    }

    public function scopeReturns($query)
    {
        return $query->where('movement_type', 'return');
    }

    public function scopeDamaged($query)
    {
        return $query->where('movement_type', 'damaged');
    }

    public function scopeExpired($query)
    {
        return $query->where('movement_type', 'expired');
    }

    public function scopeDispensing($query)
    {
        return $query->where('movement_type', 'dispensing');
    }

    public function scopeForVariant($query, int $variantId)
    {
        return $query->where('variant_id', $variantId);
    }

    public function scopeForMedicineVariant($query, int $medicineVariantId)
    {
        return $query->where('medicine_variant_id', $medicineVariantId);
    }

    public function scopeForProduct($query, int $productId)
    {
        return $query->whereHas('variant', function ($q) use ($productId) {
            $q->where('product_id', $productId);
        });
    }

    public function scopeForMedicine($query, int $medicineId)
    {
        return $query->whereHas('medicineVariant', function ($q) use ($medicineId) {
            $q->where('medicine_id', $medicineId);
        });
    }

    public function scopeProducts($query)
    {
        return $query->whereNotNull('variant_id');
    }

    public function scopeMedicines($query)
    {
        return $query->whereNotNull('medicine_variant_id');
    }

    public function scopeInDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    // Helpers
    public function isIncoming(): bool
    {
        return in_array($this->movement_type, ['stock_in', 'return']);
    }

    public function isOutgoing(): bool
    {
        return in_array($this->movement_type, ['sale', 'damaged', 'expired', 'dispensing']);
    }

    public function getMovementTypeLabel(): string
    {
        return match ($this->movement_type) {
            'stock_in' => 'Stock In',
            'sale' => 'Sale',
            'adjustment' => 'Adjustment',
            'return' => 'Return',
            'damaged' => 'Damaged',
            'expired' => 'Expired',
            'dispensing' => 'Dispensing',
            default => ucfirst($this->movement_type),
        };
    }

    // Static helper to create a movement
    public static function record(
        int $variantId,
        string $movementType,
        int $quantity,
        int $createdById,
        ?float $unitCost = null,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?string $notes = null
    ): self {
        $variant = ProductVariant::findOrFail($variantId);
        $quantityBefore = $variant->stock_quantity;

        // Calculate quantity after based on movement type
        if (in_array($movementType, ['stock_in', 'return', 'adjustment'])) {
            $quantityAfter = $quantityBefore + abs($quantity);
            $recordQuantity = abs($quantity);
        } else {
            $quantityAfter = $quantityBefore - abs($quantity);
            $recordQuantity = -abs($quantity);
        }

        // For adjustment, quantity can be positive or negative
        if ($movementType === 'adjustment') {
            $quantityAfter = $quantityBefore + $quantity;
            $recordQuantity = $quantity;
        }

        return self::create([
            'variant_id' => $variantId,
            'movement_type' => $movementType,
            'quantity' => $recordQuantity,
            'quantity_before' => $quantityBefore,
            'quantity_after' => max(0, $quantityAfter),
            'unit_cost' => $unitCost,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'notes' => $notes,
            'created_by' => $createdById,
            'created_at' => now(),
        ]);
    }
}
