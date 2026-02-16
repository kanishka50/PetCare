<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail, FilamentUser
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Role check methods
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isVet(): bool
    {
        return $this->role === 'vet';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function isPharmacy(): bool
    {
        return $this->role === 'pharmacy';
    }

    public function isCashier(): bool
    {
        return $this->role === 'cashier';
    }

    // Check if user can access internal features (non-customer)
    public function isInternalUser(): bool
    {
        return in_array($this->role, ['admin', 'vet', 'pharmacy', 'cashier']);
    }

    // Relationships

    // Veterinarian profile (for vets only)
    public function veterinarianProfile(): HasOne
    {
        return $this->hasOne(VeterinarianProfile::class);
    }

    // Pets owned by this customer
    public function pets(): HasMany
    {
        return $this->hasMany(Pet::class, 'owner_id');
    }

    // Cart items
    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class, 'customer_id');
    }

    // Saved addresses
    public function addresses(): HasMany
    {
        return $this->hasMany(CustomerAddress::class, 'customer_id');
    }

    // Default address
    public function defaultAddress(): HasOne
    {
        return $this->hasOne(CustomerAddress::class, 'customer_id')->where('is_default', true);
    }

    // Orders placed by this customer
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

    // Appointments booked by this customer
    public function customerAppointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'customer_id');
    }

    // Appointments assigned to this vet
    public function vetAppointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'vet_id');
    }

    // Services offered by this vet
    public function vetServices(): HasMany
    {
        return $this->hasMany(VetService::class, 'vet_id');
    }

    // Weekly schedule for this vet
    public function vetSchedules(): HasMany
    {
        return $this->hasMany(VetSchedule::class, 'vet_id');
    }

    // Prescriptions issued by this vet
    public function issuedPrescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class, 'vet_id');
    }

    // Prescriptions received by this customer
    public function receivedPrescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class, 'customer_id');
    }

    // Product reviews written by this customer
    public function productReviews(): HasMany
    {
        return $this->hasMany(ProductReview::class, 'customer_id');
    }

    // Vet reviews written by this customer
    public function writtenVetReviews(): HasMany
    {
        return $this->hasMany(VetReview::class, 'customer_id');
    }

    // Reviews received by this vet
    public function receivedVetReviews(): HasMany
    {
        return $this->hasMany(VetReview::class, 'vet_id');
    }

    // Vaccinations administered by this vet
    public function administeredVaccinations(): HasMany
    {
        return $this->hasMany(PetVaccination::class, 'vet_id');
    }

    // Filament panel access control
    public function canAccessPanel(Panel $panel): bool
    {
        if (!$this->is_active) {
            return false;
        }

        return match ($panel->getId()) {
            'admin' => $this->isAdmin(),
            'vet' => $this->isVet(),
            'cashier' => in_array($this->role, ['cashier', 'admin']),
            'pharmacy' => in_array($this->role, ['pharmacy', 'admin']),
            default => false,
        };
    }
}
