<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicine extends Model
{
    protected $fillable = [
        'medicine_category_id',
        'name',
        'generic_name',
        'dosage_form',
        'strength',
        'manufacturer',
        'requires_prescription',
        'storage_conditions',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'requires_prescription' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    // Dosage form options (keeping as enum since these are standard pharmaceutical forms)
    public const DOSAGE_FORMS = [
        'tablet' => 'Tablet',
        'capsule' => 'Capsule',
        'injection' => 'Injection',
        'syrup' => 'Syrup',
        'suspension' => 'Suspension',
        'cream' => 'Cream',
        'ointment' => 'Ointment',
        'gel' => 'Gel',
        'drops' => 'Drops',
        'spray' => 'Spray',
        'powder' => 'Powder',
        'solution' => 'Solution',
        'other' => 'Other',
    ];

    // Relationships
    public function category(): BelongsTo
    {
        return $this->belongsTo(MedicineCategory::class, 'medicine_category_id');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(MedicineVariant::class);
    }

    public function activeVariants(): HasMany
    {
        return $this->variants()->where('is_active', true);
    }

    public function prescriptionItems(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    public function stockEntryItems(): HasMany
    {
        return $this->hasMany(MedicineStockEntryItem::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeRequiresPrescription($query)
    {
        return $query->where('requires_prescription', true);
    }

    public function scopeInCategory($query, int $categoryId)
    {
        return $query->where('medicine_category_id', $categoryId);
    }

    // Helpers
    public function getCategoryNameAttribute(): ?string
    {
        return $this->category?->name;
    }

    public function getDosageFormLabelAttribute(): string
    {
        return self::DOSAGE_FORMS[$this->dosage_form] ?? $this->dosage_form;
    }

    public function getFullNameAttribute(): string
    {
        $name = $this->name;
        if ($this->strength) {
            $name .= ' ' . $this->strength;
        }
        return $name;
    }

    public function getTotalStockAttribute(): int
    {
        return $this->variants()->sum('stock_quantity');
    }

    public function getMinUnitPriceAttribute(): ?float
    {
        return $this->activeVariants()->min('unit_price');
    }

    public function getMinPackPriceAttribute(): ?float
    {
        return $this->activeVariants()->min('pack_price');
    }

    public function hasLowStock(): bool
    {
        return $this->variants()
            ->whereRaw('stock_quantity <= reorder_level')
            ->exists();
    }

}
