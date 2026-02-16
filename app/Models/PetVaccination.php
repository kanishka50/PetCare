<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PetVaccination extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'pet_id',
        'vet_id',
        'appointment_id',
        'appointment_service_id',
        'vaccine_name',
        'date_administered',
        'next_due_date',
        'batch_number',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'date_administered' => 'date',
            'next_due_date' => 'date',
            'created_at' => 'datetime',
        ];
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }

    public function vet(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vet_id');
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function appointmentService(): BelongsTo
    {
        return $this->belongsTo(AppointmentService::class);
    }

    public function isDue(): bool
    {
        return $this->next_due_date && $this->next_due_date->isPast();
    }

    public function isDueSoon(int $days = 30): bool
    {
        return $this->next_due_date && $this->next_due_date->isBetween(now(), now()->addDays($days));
    }

    // Scopes
    public function scopeDue($query)
    {
        return $query->whereNotNull('next_due_date')
            ->where('next_due_date', '<=', now());
    }

    public function scopeDueSoon($query, int $days = 30)
    {
        return $query->whereNotNull('next_due_date')
            ->whereBetween('next_due_date', [now(), now()->addDays($days)]);
    }
}
