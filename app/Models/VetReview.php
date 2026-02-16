<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VetReview extends Model
{
    protected $fillable = [
        'vet_id',
        'customer_id',
        'appointment_id',
        'rating',
        'comment',
        'vet_response',
        'vet_response_at',
        'is_reported',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'vet_response_at' => 'datetime',
            'is_reported' => 'boolean',
        ];
    }

    public function vet(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vet_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function canBeEdited(): bool
    {
        return $this->created_at->diffInDays(now()) <= 7;
    }

    public function hasVetResponse(): bool
    {
        return $this->vet_response !== null;
    }

    // Scopes
    public function scopeReported($query)
    {
        return $query->where('is_reported', true);
    }

    public function scopeNotReported($query)
    {
        return $query->where('is_reported', false);
    }
}
