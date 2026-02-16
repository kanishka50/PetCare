<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Prescription extends Model
{
    protected $fillable = [
        'prescription_number',
        'appointment_id',
        'pet_id',
        'customer_id',
        'vet_id',
        'diagnosis',
        'instructions',
        'status',
        'issued_by',
        'issued_at',
        'valid_until',
        'qr_code_token',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'date',
            'valid_until' => 'date',
        ];
    }

    // Status constants
    public const STATUS_DRAFT = 'draft';
    public const STATUS_ISSUED = 'issued';
    public const STATUS_PARTIALLY_DISPENSED = 'partially_dispensed';
    public const STATUS_DISPENSED = 'dispensed';

    public const STATUSES = [
        self::STATUS_DRAFT => 'Draft',
        self::STATUS_ISSUED => 'Issued',
        self::STATUS_PARTIALLY_DISPENSED => 'Partially Dispensed',
        self::STATUS_DISPENSED => 'Dispensed',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($prescription) {
            if (empty($prescription->qr_code_token)) {
                $prescription->qr_code_token = Str::random(64);
            }
            if (empty($prescription->status)) {
                $prescription->status = self::STATUS_DRAFT;
            }
        });
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function vet(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vet_id');
    }

    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    // Status checks
    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function isIssued(): bool
    {
        return $this->status === self::STATUS_ISSUED;
    }

    public function isPartiallyDispensed(): bool
    {
        return $this->status === self::STATUS_PARTIALLY_DISPENSED;
    }

    public function isDispensed(): bool
    {
        return $this->status === self::STATUS_DISPENSED;
    }

    public function isValid(): bool
    {
        return $this->valid_until->isFuture() || $this->valid_until->isToday();
    }

    public function isExpired(): bool
    {
        return $this->valid_until->isPast() && !$this->valid_until->isToday();
    }

    public function canBeDispensed(): bool
    {
        return $this->isIssued() && $this->isValid();
    }

    // Status transitions
    public function markAsIssued(int $issuedByUserId): void
    {
        $this->update([
            'status' => self::STATUS_ISSUED,
            'issued_by' => $issuedByUserId,
            'issued_at' => now(),
        ]);
    }

    public function updateDispenseStatus(): void
    {
        $totalItems = $this->items()->count();
        $dispensedItems = $this->items()->where('is_dispensed', true)->count();

        if ($dispensedItems === 0) {
            // Still issued, nothing dispensed
            return;
        }

        if ($dispensedItems < $totalItems) {
            $this->update(['status' => self::STATUS_PARTIALLY_DISPENSED]);
        } else {
            $this->update(['status' => self::STATUS_DISPENSED]);
        }
    }

    // Totals calculation
    public function getTotalAmountAttribute(): float
    {
        return $this->items()->sum('subtotal');
    }

    public function getItemCountAttribute(): int
    {
        return $this->items()->count();
    }

    public function getDispensedItemCountAttribute(): int
    {
        return $this->items()->where('is_dispensed', true)->count();
    }

    public function getVerificationUrl(): string
    {
        return url('/verify/' . $this->prescription_number);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    // Scopes
    public function scopeValid($query)
    {
        return $query->where('valid_until', '>=', now()->toDateString());
    }

    public function scopeExpired($query)
    {
        return $query->where('valid_until', '<', now()->toDateString());
    }

    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeDraft($query)
    {
        return $query->where('status', self::STATUS_DRAFT);
    }

    public function scopeIssued($query)
    {
        return $query->where('status', self::STATUS_ISSUED);
    }

    public function scopePendingDispensing($query)
    {
        return $query->whereIn('status', [self::STATUS_ISSUED, self::STATUS_PARTIALLY_DISPENSED])
            ->where('valid_until', '>=', now()->toDateString());
    }

    public function scopeDispensed($query)
    {
        return $query->where('status', self::STATUS_DISPENSED);
    }

    // Generate prescription number
    public static function generatePrescriptionNumber(): string
    {
        $year = date('Y');
        $lastPrescription = self::whereYear('created_at', $year)->orderBy('id', 'desc')->first();
        $nextNumber = $lastPrescription ? (int) substr($lastPrescription->prescription_number, -4) + 1 : 1;
        return sprintf('RX-%s-%04d', $year, $nextNumber);
    }
}
