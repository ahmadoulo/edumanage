<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class School extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'uuid',
        'name',
        'address',
        'city',
        'postal_code',
        'country',
        'phone',
        'email',
        'website',
        'logo',
        'status', // active, inactive, suspended, pending
        'subscription_status', // trial, active, expired, cancelled
        'trial_ends_at',
        'subscription_ends_at',
        'owner_id', // User ID of the school owner
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'trial_ends_at' => 'datetime',
        'subscription_ends_at' => 'datetime',
    ];

    /**
     * Get the owner of the school.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Get the school years for this school.
     */
    public function schoolYears(): HasMany
    {
        return $this->hasMany(SchoolYear::class);
    }

    /**
     * Get the educational levels for this school.
     */
    public function educationalLevels(): HasMany
    {
        return $this->hasMany(EducationalLevel::class);
    }

    /**
     * Get the school classes for this school.
     */
    public function schoolClasses(): HasMany
    {
        return $this->hasMany(SchoolClass::class);
    }

    /**
     * Get the teachers for this school.
     */
    public function teachers(): HasMany
    {
        return $this->hasMany(Teacher::class);
    }

    /**
     * Get the students for this school.
     */
    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    /**
     * Get the guardians for this school.
     */
    public function guardians(): HasMany
    {
        return $this->hasMany(Guardian::class);
    }

    /**
     * Get the subjects for this school.
     */
    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class);
    }

    /**
     * Get the payments for this school.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get the events for this school.
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    /**
     * Get the subscriptions for this school.
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * Check if the school is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if the school subscription is active.
     */
    public function hasActiveSubscription(): bool
    {
        return $this->subscription_status === 'active' &&
            ($this->subscription_ends_at === null || $this->subscription_ends_at->isFuture());
    }

    /**
     * Check if the school is in trial period.
     */
    public function isInTrial(): bool
    {
        return $this->subscription_status === 'trial' &&
            $this->trial_ends_at !== null &&
            $this->trial_ends_at->isFuture();
    }

    /**
     * Check if the school has access to the system.
     */
    public function hasAccess(): bool
    {
        return $this->isActive() && ($this->hasActiveSubscription() || $this->isInTrial());
    }
    public function transport() {
        return $this->hasMany(Transport::class);
    }

}
