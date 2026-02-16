<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrescriptionItem extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'prescription_id',
        'medicine_id',
        'variant_id',
        'medicine_name',
        'dosage',
        'frequency',
        'duration',
        'quantity',
        'dispense_quantity',
        'unit_price',
        'subtotal',
        'special_instructions',
        'product_id', // Legacy - kept for backwards compatibility
        'is_dispensed',
        'dispensed_quantity',
        'dispensed_at',
        'dispensed_by',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'dispense_quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'is_dispensed' => 'boolean',
            'dispensed_quantity' => 'integer',
            'dispensed_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Auto-calculate subtotal
            if ($model->unit_price && $model->dispense_quantity) {
                $model->subtotal = $model->unit_price * $model->dispense_quantity;
            }

            // Auto-set quantity from dispense_quantity if not provided
            if (empty($model->quantity) && $model->dispense_quantity) {
                $model->quantity = (string) $model->dispense_quantity;
            }
        });

        static::updating(function ($model) {
            // Re-calculate subtotal on update
            if ($model->isDirty(['unit_price', 'dispense_quantity'])) {
                $model->subtotal = $model->unit_price * $model->dispense_quantity;
            }

            // Sync quantity with dispense_quantity
            if ($model->isDirty('dispense_quantity') && $model->dispense_quantity) {
                $model->quantity = (string) $model->dispense_quantity;
            }
        });
    }

    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class);
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(MedicineVariant::class, 'variant_id');
    }

    // Legacy relationship - kept for backwards compatibility
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function dispensedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dispensed_by');
    }

    public function hasLinkedMedicine(): bool
    {
        return $this->medicine_id !== null;
    }

    // Legacy method - kept for backwards compatibility
    public function hasLinkedProduct(): bool
    {
        return $this->product_id !== null;
    }

    public function isDispensed(): bool
    {
        return $this->is_dispensed === true;
    }

    public function isPending(): bool
    {
        return !$this->is_dispensed;
    }

    public function isPartiallyDispensed(): bool
    {
        return $this->dispensed_quantity > 0 && $this->dispensed_quantity < $this->dispense_quantity;
    }

    public function isFullyDispensed(): bool
    {
        return $this->dispensed_quantity >= $this->dispense_quantity;
    }

    public function getRemainingQuantityAttribute(): int
    {
        return max(0, $this->dispense_quantity - ($this->dispensed_quantity ?? 0));
    }

    public function markDispensed(int $quantity, int $dispensedById): void
    {
        $this->update([
            'is_dispensed' => true,
            'dispensed_quantity' => $quantity,
            'dispensed_at' => now(),
            'dispensed_by' => $dispensedById,
        ]);

        // Deduct stock from medicine variant
        if ($this->variant_id && $this->variant) {
            $this->variant->decrementStock($quantity);

            // Create stock movement record
            StockMovement::create([
                'medicine_variant_id' => $this->variant_id,
                'movement_type' => 'dispensing',
                'quantity' => -$quantity,
                'quantity_before' => $this->variant->stock_quantity + $quantity,
                'quantity_after' => $this->variant->stock_quantity,
                'unit_cost' => $this->variant->cost_price,
                'reference_type' => 'prescription_item',
                'reference_id' => $this->id,
                'notes' => "Dispensed for prescription #{$this->prescription->prescription_number}",
                'created_by' => $dispensedById,
            ]);
        }

        // Update prescription status
        $this->prescription->updateDispenseStatus();
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('is_dispensed', false);
    }

    public function scopeDispensed($query)
    {
        return $query->where('is_dispensed', true);
    }

    public function scopeWithLinkedMedicine($query)
    {
        return $query->whereNotNull('medicine_id');
    }

    // Legacy scope - kept for backwards compatibility
    public function scopeWithLinkedProduct($query)
    {
        return $query->whereNotNull('product_id');
    }
}
