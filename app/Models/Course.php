<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'price',
        'category_id',
        'teacher_id',
        'thumbnail',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    /**
     * Get the category that owns the course.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the teacher that owns the course.
     */
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Get the contents for the course.
     */
    public function contents()
    {
        return $this->hasMany(CourseContent::class)->orderBy('position');
    }

    /**
     * Get the purchases for the course.
     */
    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    /**
     * Get the enrollment requests for the course.
     */
    public function enrollmentRequests()
    {
        return $this->hasMany(CourseEnrollmentRequest::class);
    }

    /**
     * Get the ratings for the course.
     */
    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    /**
     * Get the progress records for the course.
     */
    public function progress()
    {
        return $this->hasMany(Progress::class);
    }

    /**
     * Check if a user has purchased this course or has an approved enrollment request.
     */
    public function isPurchasedBy(User $user)
    {
        // Check for completed purchases (old system)
        $hasPurchase = $this->purchases()
            ->where('user_id', $user->id)
            ->where('payment_status', 'completed')
            ->exists();

        // Check for approved enrollment requests (new system)
        $hasApprovedEnrollment = $this->enrollmentRequests()
            ->where('user_id', $user->id)
            ->where('status', 'approved')
            ->exists();

        return $hasPurchase || $hasApprovedEnrollment;
    }

    /**
     * Check if a user has a pending enrollment request for this course.
     */
    public function hasPendingRequestBy(User $user)
    {
        return $this->enrollmentRequests()
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->exists();
    }

    /**
     * Get the enrollment request for a specific user.
     */
    public function getEnrollmentRequestBy(User $user)
    {
        return $this->enrollmentRequests()
            ->where('user_id', $user->id)
            ->first();
    }

    /**
     * Get the average rating for the course.
     */
    public function getAverageRatingAttribute()
    {
        return $this->ratings()->avg('rating') ?? 0;
    }

    /**
     * Get the total number of students enrolled.
     */
    public function getStudentsCountAttribute()
    {
        // Count both completed purchases and approved enrollment requests
        $purchasesCount = $this->purchases()->where('payment_status', 'completed')->count();
        $enrollmentsCount = $this->enrollmentRequests()->where('status', 'approved')->count();
        
        return $purchasesCount + $enrollmentsCount;
    }

    /**
     * Get the total duration of the course in seconds.
     */
    public function getTotalDurationAttribute()
    {
        return $this->contents()->sum('duration') ?? 0;
    }
}
