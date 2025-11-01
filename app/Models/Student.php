<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'phone',
        'address',
        'city',
        'postal_code',
        'country',
        'gender',
        'marital_status',
        'nationality',
        'identity_number',
        'matricule',
        'guardian_name',
        'guardian_phone',
        'guardian_address',
        'birth_date',
        'class_id',
        'image',
        'school_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'birth_date' => 'date',
        'class_id' => 'integer',
        'school_id' => 'integer',
        'user_id' => 'integer',
    ];

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::creating(function ($student) {
            // Auto-generate matricule if not provided
            if (empty($student->matricule)) {
                $student->matricule = self::generateUniqueMatricule($student->school_id);
            }
        });
    }

    /**
     * Generate a unique matricule for a student
     *
     * @param int $schoolId
     * @return string
     */
    public static function generateUniqueMatricule($schoolId)
    {
        // Format: SCHOOL-YEAR-SEQUENTIAL-RANDOM
        $school = \App\Models\School::find($schoolId);
        $schoolPrefix = $school ? substr(strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $school->name)), 0, 3) : 'SCH';

        $year = date('Y');

        // Get the count of students in this school and increment by 1
        $studentCount = self::where('school_id', $schoolId)->count() + 1;

        // Generate a random part (3 digits)
        $random = str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);

        // Combine all parts
        $matricule = $schoolPrefix . '-' . $year . '-' . str_pad($studentCount, 4, '0', STR_PAD_LEFT) . '-' . $random;

        // Check if this matricule already exists
        while (self::where('matricule', $matricule)->where('school_id', $schoolId)->exists()) {
            // If it exists, generate a new random part
            $random = str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
            $matricule = $schoolPrefix . '-' . $year . '-' . str_pad($studentCount, 4, '0', STR_PAD_LEFT) . '-' . $random;
        }

        return $matricule;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * Get the school that owns the student.
     */
    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function guardians()
    {
        return $this->belongsToMany(Guardian::class, 'guardian_student');
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function transports()
    {
        return $this->belongsToMany(Transport::class, 'student_transport')
            ->withPivot('start_date', 'status')
            ->withTimestamps();
    }

    public function bulletins()
    {
        return $this->hasMany(Bulletin::class);
    }

    /**
     * Get the recommendations for the student.
     */
    public function recommendations()
    {
        return $this->hasMany(Recommendation::class);
    }
}
