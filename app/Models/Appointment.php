<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Appointment extends Model
{
    protected $fillable = [
        'appointment_number',
        'customer_id',
        'vet_id',
        'pet_id',
        'service_type_id',
        'appointment_date',
        'queue_number',
        'estimated_start_time',
        'consultation_fee',
        'channeling_fee',
        'services_total',
        'medicines_total',
        'grand_total',
        'total_amount',
        'reason_for_visit',
        'notes',
        'status',
        'prescription_status',
        'payment_status',
        'payment_method',
        'paid_at',
        'paid_by',
        'payment_reference',
        'cancellation_reason',
        'cancelled_at',
        'refund_status',
        'refund_notes',
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'estimated_start_time' => 'datetime:H:i',
            'consultation_fee' => 'decimal:2',
            'channeling_fee' => 'decimal:2',
            'services_total' => 'decimal:2',
            'medicines_total' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    // Status constants
    public const STATUS_BOOKED = 'booked';
    public const STATUS_CONSULTED = 'consulted';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_BOOKED => 'Booked',
        self::STATUS_CONSULTED => 'Consulted',
        self::STATUS_COMPLETED => 'Completed',
        self::STATUS_CANCELLED => 'Cancelled',
    ];

    // Prescription status constants
    public const PRESCRIPTION_NONE = 'none';
    public const PRESCRIPTION_ISSUED = 'issued';
    public const PRESCRIPTION_DISPENSED = 'dispensed';

    public const PRESCRIPTION_STATUSES = [
        self::PRESCRIPTION_NONE => 'No Prescription',
        self::PRESCRIPTION_ISSUED => 'Issued',
        self::PRESCRIPTION_DISPENSED => 'Dispensed',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function vet(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vet_id');
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }

    public function serviceType(): BelongsTo
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function paidBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    // Multi-service relationships
    public function services(): HasMany
    {
        return $this->hasMany(AppointmentService::class);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    // Get medicines total from prescriptions
    public function getMedicinesTotalFromPrescriptionsAttribute(): float
    {
        return $this->prescriptions()
            ->with('items')
            ->get()
            ->flatMap(fn($p) => $p->items)
            ->sum('subtotal');
    }

    public function vaccinations(): HasMany
    {
        return $this->hasMany(PetVaccination::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(VetReview::class);
    }

    // Status checks
    public function isBooked(): bool
    {
        return $this->status === self::STATUS_BOOKED;
    }

    public function isConsulted(): bool
    {
        return $this->status === self::STATUS_CONSULTED;
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    public function canBeCancelled(): bool
    {
        if ($this->isCancelled() || $this->isCompleted() || $this->isConsulted()) {
            return false;
        }

        // Can cancel if more than 24 hours before appointment
        $appointmentDateTime = $this->appointment_date->setTimeFromTimeString($this->estimated_start_time->format('H:i:s'));
        return $appointmentDateTime->diffInHours(now()) > 24;
    }

    // Prescription status checks
    public function hasNoPrescription(): bool
    {
        return $this->prescription_status === self::PRESCRIPTION_NONE;
    }

    public function hasPrescriptionIssued(): bool
    {
        return $this->prescription_status === self::PRESCRIPTION_ISSUED;
    }

    public function hasPrescriptionDispensed(): bool
    {
        return $this->prescription_status === self::PRESCRIPTION_DISPENSED;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getPrescriptionStatusLabelAttribute(): string
    {
        return self::PRESCRIPTION_STATUSES[$this->prescription_status] ?? $this->prescription_status;
    }

    // Payment status checks
    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    // Recalculate totals from services and prescriptions
    public function recalculateTotals(): void
    {
        $this->services_total = $this->services()->sum('subtotal') ?? 0;

        // Calculate medicines total from prescription items
        $this->medicines_total = $this->prescriptions()
            ->with('items')
            ->get()
            ->flatMap(fn($p) => $p->items)
            ->sum('subtotal') ?? 0;

        $this->grand_total = ($this->channeling_fee ?? 0) + ($this->services_total ?? 0) + ($this->medicines_total ?? 0);
        $this->save();
    }

    // Mark as consulted (vet finished consultation)
    public function markConsulted(): void
    {
        $this->recalculateTotals();
        $this->status = self::STATUS_CONSULTED;
        $this->save();
    }

    // Mark as completed (payment collected by cashier)
    public function markCompleted(string $paymentMethod, int $paidByUserId): void
    {
        $this->status = self::STATUS_COMPLETED;
        $this->payment_status = 'paid';
        $this->payment_method = $paymentMethod;
        $this->paid_at = now();
        $this->paid_by = $paidByUserId;

        // If there are prescriptions, mark them as issued
        foreach ($this->prescriptions()->where('status', 'draft')->get() as $prescription) {
            $prescription->markAsIssued($paidByUserId);
        }

        // Update prescription status on appointment
        if ($this->prescriptions()->exists()) {
            $this->prescription_status = self::PRESCRIPTION_ISSUED;
        }

        $this->save();
    }

    // Mark as cancelled
    public function markCancelled(string $reason): void
    {
        $this->status = self::STATUS_CANCELLED;
        $this->cancellation_reason = $reason;
        $this->cancelled_at = now();
        $this->save();
    }

    // Update prescription status when all prescriptions are dispensed
    public function updatePrescriptionStatus(): void
    {
        $prescriptions = $this->prescriptions;

        if ($prescriptions->isEmpty()) {
            $this->prescription_status = self::PRESCRIPTION_NONE;
        } elseif ($prescriptions->every(fn($p) => $p->isDispensed())) {
            $this->prescription_status = self::PRESCRIPTION_DISPENSED;
        } else {
            $this->prescription_status = self::PRESCRIPTION_ISSUED;
        }

        $this->save();
    }

    // Scopes
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeForDate($query, $date)
    {
        return $query->whereDate('appointment_date', $date);
    }

    public function scopeForVet($query, int $vetId)
    {
        return $query->where('vet_id', $vetId);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('appointment_date', '>=', now()->toDateString())
            ->where('status', self::STATUS_BOOKED);
    }

    public function scopeConsulted($query)
    {
        return $query->where('status', self::STATUS_CONSULTED);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('appointment_date', now()->toDateString());
    }

    // Generate appointment number
    public static function generateAppointmentNumber(): string
    {
        $year = date('Y');
        $lastAppointment = self::whereYear('created_at', $year)->orderBy('id', 'desc')->first();
        $nextNumber = $lastAppointment ? (int) substr($lastAppointment->appointment_number, -4) + 1 : 1;
        return sprintf('APT-%s-%04d', $year, $nextNumber);
    }
}
