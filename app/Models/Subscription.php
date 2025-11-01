<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    protected $fillable = [
        'school_id',
        'plan', // basic, standard, premium
        'status', // active, cancelled, expired
        'start_date',
        'end_date',
        'amount',
        'payment_method',
        'transaction_id',
        'invoice_number',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the school that owns the subscription.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Check if the subscription is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active' && 
               ($this->end_date === null || $this->end_date->isFuture());
    }

    /**
     * Check if the subscription has expired.
     */
    public function hasExpired(): bool
    {
        return $this->end_date !== null && $this->end_date->isPast();
    }

    /**
     * Get the formatted amount.
     */
    public function getFormattedAmountAttribute(): string
    {
        return number_format($this->amount, 2) . ' MAD';
    }

    /**
     * Get the remaining days.
     */
    public function getRemainingDaysAttribute(): int
    {
        if ($this->end_date === null) {
            return -1; // Unlimited
        }

        return max(0, now()->diffInDays($this->end_date, false));
    }
}
