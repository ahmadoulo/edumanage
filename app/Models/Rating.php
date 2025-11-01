<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'rating',
        'comment',
        'teacher_response',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    /**
     * Get the user that made the rating.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the course that was rated.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Scope for ratings with comments.
     */
    public function scopeWithComments($query)
    {
        return $query->whereNotNull('comment')->where('comment', '!=', '');
    }

    /**
     * Scope for ratings by rating value.
     */
    public function scopeByRating($query, $rating)
    {
        return $query->where('rating', $rating);
    }

    /**
     * Scope for ratings with teacher responses.
     */
    public function scopeWithTeacherResponses($query)
    {
        return $query->whereNotNull('teacher_response')->where('teacher_response', '!=', '');
    }

    /**
     * Get star display for rating.
     */
    public function getStarsAttribute()
    {
        return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }

    /**
     * Check if teacher has responded to this rating.
     */
    public function hasTeacherResponse()
    {
        return !empty($this->teacher_response);
    }
}
