<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\School;

class Timetable extends Model
{
    protected $fillable = ['school_class_id', 'school_year_id', 'subject_id', 'teacher_id', 'day', 'start_time', 'end_time', 'room', 'school_id'];

    protected $casts = [
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function schoolYear()
    {
        return $this->belongsTo(SchoolYear::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Get the school that owns the timetable.
     */
    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
