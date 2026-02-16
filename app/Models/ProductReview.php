<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductReview extends Model
{
    protected $fillable = [
        'product_id',
        'customer_id',
        'order_id',
        'rating',
        'title',
        'comment',
        'admin_response',
        'admin_response_at',
        'is_reported',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'admin_response_at' => 'datetime',
            'is_reported' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductReviewImage::class, 'review_id');
    }

    public function canBeEdited(): bool
    {
        return $this->created_at->diffInDays(now()) <= 7;
    }

    public function hasAdminResponse(): bool
    {
        return $this->admin_response !== null;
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
