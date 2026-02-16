<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AppointmentService extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'appointment_id',
        'service_type_id',
        'quantity',
        'unit_price',
        'subtotal',
        'notes',
        'performed_by',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->created_at) {
                $model->created_at = now();
            }
            // Auto-calculate subtotal
            $model->subtotal = $model->unit_price * $model->quantity;
        });

        static::created(function ($model) {
            $model->appointment->recalculateTotals();
        });

        static::deleted(function ($model) {
            $model->appointment->recalculateTotals();
        });
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function serviceType(): BelongsTo
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function performer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    public function vaccinations(): HasMany
    {
        return $this->hasMany(PetVaccination::class, 'appointment_service_id');
    }

    // Check if this service is a vaccination
    public function isVaccination(): bool
    {
        return $this->serviceType &&
               str_contains(strtolower($this->serviceType->name), 'vaccin');
    }
}
