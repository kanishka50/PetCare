<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VeterinarianProfile extends Model
{
    protected $fillable = [
        'user_id',
        'slvc_registration_number',
        'nic_number',
        'specialization',
        'qualifications',
        'years_of_experience',
        'profile_photo',
    ];

    protected function casts(): array
    {
        return [
            'years_of_experience' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
