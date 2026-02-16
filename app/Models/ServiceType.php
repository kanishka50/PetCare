<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ServiceType extends Model
{
    protected $fillable = [
        'name',
        'category',
        'description',
        'image',
        'duration_minutes',
        'fee',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'duration_minutes' => 'integer',
            'fee' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function vetServices(): HasMany
    {
        return $this->hasMany(VetService::class);
    }

    public function vets(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'vet_services', 'service_type_id', 'vet_id')
            ->withPivot('is_active')
            ->withTimestamps();
    }

    public function activeVets(): BelongsToMany
    {
        return $this->vets()->wherePivot('is_active', true);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getDurationFormattedAttribute(): string
    {
        $hours = intdiv($this->duration_minutes, 60);
        $minutes = $this->duration_minutes % 60;

        if ($hours > 0 && $minutes > 0) {
            return "{$hours}h {$minutes}m";
        } elseif ($hours > 0) {
            return "{$hours}h";
        }
        return "{$minutes}m";
    }
}
