<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SchoolYear extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'description',
        'is_active',
        'is_archived',
        'school_id',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'is_archived' => 'boolean',
    ];

    /**
     * Get the school classes for this school year.
     */
    public function schoolClasses(): HasMany
    {
        return $this->hasMany(SchoolClass::class);
    }

    /**
     * Get the subjects for this school year.
     */
    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class);
    }

    /**
     * Get the grades for this school year.
     */
    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    /**
     * Get the school that owns the school year.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the timetables for this school year.
     */
    public function timetables(): HasMany
    {
        return $this->hasMany(Timetable::class);
    }

    /**
     * Get the bulletins for this school year.
     */
    public function bulletins(): HasMany
    {
        return $this->hasMany(Bulletin::class);
    }

    /**
     * Get the active school year for a specific school.
     *
     * @param int|null $schoolId The ID of the school
     * @return SchoolYear|null
     */
    public static function getActive($schoolId = null)
    {
        $query = self::where('is_active', true);

        if ($schoolId) {
            $query->where('school_id', $schoolId);
        }

        return $query->first();
    }

    /**
     * Archive the school year.
     */
    public function archive()
    {
        $this->is_archived = true;
        $this->is_active = false;
        $this->save();

        return $this;
    }

    /**
     * Activate the school year and deactivate all others in the same school.
     */
    public function activate()
    {
        // Deactivate all other school years in the same school
        self::where('id', '!=', $this->id)
            ->where('school_id', $this->school_id)
            ->update(['is_active' => false]);

        // Activate this school year
        $this->is_active = true;
        $this->save();

        return $this;
    }

    /**
     * Check if the school year is current.
     */
    public function isCurrent(): bool
    {
        $today = now()->startOfDay();
        return $today->between($this->start_date, $this->end_date);
    }

    /**
     * Check if the school year has ended.
     */
    public function hasEnded(): bool
    {
        return now()->startOfDay()->isAfter($this->end_date);
    }

    /**
     * Check if the school year has started.
     */
    public function hasStarted(): bool
    {
        return now()->startOfDay()->isAfterOrEqualTo($this->start_date);
    }
}
