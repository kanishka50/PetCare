<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockEntry extends Model
{
    protected $fillable = [
        'entry_number',
        'entry_type', // 'product' or 'medicine'
        'supplier_name',
        'supplier_contact',
        'total_amount',
        'notes',
        'received_date',
        'received_by',
    ];

    // Entry type constants
    public const TYPE_PRODUCT = 'product';
    public const TYPE_MEDICINE = 'medicine';

    public const ENTRY_TYPES = [
        self::TYPE_PRODUCT => 'Product',
        self::TYPE_MEDICINE => 'Medicine',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'received_date' => 'date',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->entry_number) {
                $model->entry_number = self::generateEntryNumber();
            }
        });
    }

    public static function generateEntryNumber(): string
    {
        $prefix = 'SE-';
        $date = now()->format('Ymd');

        $lastEntry = self::where('entry_number', 'like', $prefix . $date . '%')
            ->orderBy('entry_number', 'desc')
            ->first();

        if ($lastEntry) {
            $lastNumber = (int) substr($lastEntry->entry_number, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . $date . '-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    // Relationships for product stock entries
    public function productItems(): HasMany
    {
        return $this->hasMany(ProductStockEntryItem::class);
    }

    // Relationships for medicine stock entries
    public function medicineItems(): HasMany
    {
        return $this->hasMany(MedicineStockEntryItem::class);
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    // Recalculate total from items (based on entry type)
    public function recalculateTotal(): void
    {
        if ($this->isProductEntry()) {
            $this->total_amount = $this->productItems()->sum('subtotal');
        } else {
            $this->total_amount = $this->medicineItems()->sum('subtotal');
        }
        $this->save();
    }

    // Get item count (based on entry type)
    public function getItemCountAttribute(): int
    {
        if ($this->isProductEntry()) {
            return $this->productItems()->count();
        }
        return $this->medicineItems()->count();
    }

    // Get total quantity (based on entry type)
    public function getTotalQuantityAttribute(): int
    {
        if ($this->isProductEntry()) {
            return $this->productItems()->sum('quantity');
        }
        return $this->medicineItems()->sum('units_added');
    }

    // Type checks
    public function isProductEntry(): bool
    {
        return $this->entry_type === self::TYPE_PRODUCT;
    }

    public function isMedicineEntry(): bool
    {
        return $this->entry_type === self::TYPE_MEDICINE;
    }

    public function getEntryTypeLabelAttribute(): string
    {
        return self::ENTRY_TYPES[$this->entry_type] ?? $this->entry_type;
    }

    // Scopes
    public function scopeProducts($query)
    {
        return $query->where('entry_type', self::TYPE_PRODUCT);
    }

    public function scopeMedicines($query)
    {
        return $query->where('entry_type', self::TYPE_MEDICINE);
    }
}
