<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pet extends Model
{
    protected $fillable = [
        'owner_id',
        'name',
        'species',
        'breed',
        'date_of_birth',
        'gender',
        'weight',
        'color',
        'photo',
        'microchip_number',
        'special_notes',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'weight' => 'decimal:2',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function vaccinations(): HasMany
    {
        return $this->hasMany(PetVaccination::class)->orderByDesc('date_administered');
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    // Calculate age
    public function getAgeAttribute(): ?string
    {
        if (!$this->date_of_birth) {
            return null;
        }

        $now = now();
        $years = (int) $this->date_of_birth->diffInYears($now);
        $months = (int) $this->date_of_birth->copy()->addYears($years)->diffInMonths($now);

        if ($years > 0 && $months > 0) {
            return $years . 'y ' . $months . 'm';
        } elseif ($years > 0) {
            return $years . ' year' . ($years > 1 ? 's' : '');
        } elseif ($months > 0) {
            return $months . ' month' . ($months > 1 ? 's' : '');
        }

        // Less than a month old
        $days = (int) $this->date_of_birth->diffInDays($now);
        return $days . ' day' . ($days !== 1 ? 's' : '');
    }

    // Get upcoming vaccinations
    public function upcomingVaccinations()
    {
        return $this->vaccinations()
            ->whereNotNull('next_due_date')
            ->where('next_due_date', '>=', now())
            ->orderBy('next_due_date');
    }
}
