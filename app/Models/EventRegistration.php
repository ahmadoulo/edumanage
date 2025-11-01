<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\School;
use App\Models\SchoolYear;

class EventRegistration extends Model
{
    protected $fillable = [
        'event_id',
        'student_id',
        'status',
        'payment_required',
        'payment_completed',
        'notes',
        'school_id',
        'school_year_id'
    ];

    protected $casts = [
        'payment_required' => 'boolean',
        'payment_completed' => 'boolean',
    ];

    /**
     * Get the event that the registration belongs to.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the student that the registration belongs to.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the payment for the registration.
     */
    public function payment(): HasOne
    {
        return $this->hasOne(EventPayment::class);
    }

    /**
     * Check if the registration has a payment.
     */
    public function hasPayment(): bool
    {
        return $this->payment()->exists();
    }

    /**
     * Check if the registration requires payment.
     */
    public function requiresPayment(): bool
    {
        return $this->payment_required;
    }

    /**
     * Mark the registration as payment completed.
     */
    public function markPaymentCompleted(): void
    {
        $this->update([
            'payment_completed' => true,
            'status' => 'confirmed'
        ]);
    }

    /**
     * Get the school that owns the registration.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the school year that owns the registration.
     */
    public function schoolYear(): BelongsTo
    {
        return $this->belongsTo(SchoolYear::class);
    }
}
