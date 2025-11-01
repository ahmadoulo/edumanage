<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Progress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'content_id',
        'watched_at',
    ];

    protected $casts = [
        'watched_at' => 'datetime',
    ];

    // Disable timestamps since we only use watched_at
    public $timestamps = false;

    /**
     * Get the user that made the progress.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the course for the progress.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the content that was watched.
     */
    public function content()
    {
        return $this->belongsTo(CourseContent::class, 'content_id');
    }

    /**
     * Scope for progress by user.
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope for progress by course.
     */
    public function scopeByCourse($query, $courseId)
    {
        return $query->where('course_id', $courseId);
    }

    /**
     * Get progress percentage for a user and course.
     */
    public static function getProgressPercentage($userId, $courseId)
    {
        $totalContents = CourseContent::where('course_id', $courseId)->count();
        
        if ($totalContents === 0) {
            return 0;
        }

        $watchedContents = self::where('user_id', $userId)
            ->where('course_id', $courseId)
            ->count();

        return round(($watchedContents / $totalContents) * 100, 2);
    }
}
