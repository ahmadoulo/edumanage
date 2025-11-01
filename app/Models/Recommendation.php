<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recommendation extends Model
{
    protected $fillable = [
        'student_id',
        'subject_id',
        'school_id',
        'school_year_id',
        'type',
        'title',
        'description',
        'content',
        'is_completed',
        'completed_at',
        'is_ai_generated',
        'ai_metadata'
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
        'is_ai_generated' => 'boolean',
        'ai_metadata' => 'array'
    ];

    /**
     * Get the student that owns the recommendation.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the subject that the recommendation is for.
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Get the school that owns the recommendation.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the school year that owns the recommendation.
     */
    public function schoolYear(): BelongsTo
    {
        return $this->belongsTo(SchoolYear::class);
    }

    /**
     * Mark the recommendation as completed.
     */
    public function markAsCompleted(): void
    {
        $this->update([
            'is_completed' => true,
            'completed_at' => now()
        ]);
    }

    /**
     * Mark the recommendation as not completed.
     */
    public function markAsNotCompleted(): void
    {
        $this->update([
            'is_completed' => false,
            'completed_at' => null
        ]);
    }
}
