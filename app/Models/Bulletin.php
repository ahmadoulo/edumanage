<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bulletin extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'class_id',
        'school_year_id',
        'term',
        'academic_year',
        'issue_date',
        'average',
        'rank',
        'teacher_comment',
        'principal_comment',
        'ai_comment',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'average' => 'decimal:2',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function schoolYear()
    {
        return $this->belongsTo(SchoolYear::class);
    }

    public function details()
    {
        return $this->hasMany(BulletinDetail::class);
    }
}
