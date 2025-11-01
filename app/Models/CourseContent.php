<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseContent extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'title',
        'type',
        'file_path',
        'file_type',
        'duration',
        'is_preview',
        'position',
    ];

    protected $casts = [
        'is_preview' => 'boolean',
        'duration' => 'integer',
        'position' => 'integer',
    ];

    /**
     * Get the course that owns the content.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the progress records for the content.
     */
    public function progress()
    {
        return $this->hasMany(Progress::class, 'content_id');
    }

    /**
     * Check if content is accessible by user (preview or purchased).
     */
    public function isAccessibleBy(User $user)
    {
        return $this->is_preview || $this->course->isPurchasedBy($user);
    }

    /**
     * Check if user has watched this content.
     */
    public function isWatchedBy(User $user)
    {
        return $this->progress()
            ->where('user_id', $user->id)
            ->exists();
    }

    /**
     * Get formatted duration.
     */
    public function getFormattedDurationAttribute()
    {
        if (!$this->duration) {
            return 'N/A';
        }

        $hours = floor($this->duration / 3600);
        $minutes = floor(($this->duration % 3600) / 60);
        $seconds = $this->duration % 60;

        if ($hours > 0) {
            return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
        }

        return sprintf('%02d:%02d', $minutes, $seconds);
    }
}
