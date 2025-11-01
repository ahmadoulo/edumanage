<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Guardian extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'guardians';

    protected $fillable = [
        'user_id',
        'school_id',
        'first_name',
        'last_name',
        'phone',
        'address',
        'city',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];



    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the school that owns the guardian.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /*************  ✨ Windsurf Command ⭐  *************/
    /**
     * Get the students of the Guardian
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    /*******  96469dfe-67c1-4e7e-ae58-7a73659d5bd5  *******/
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'guardian_student', 'guardian_id', 'student_id')
            ->withTimestamps();
    }
}
