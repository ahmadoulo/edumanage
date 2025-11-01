<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BulletinDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'bulletin_id',
        'subject_id',
        'grade',
        'coefficient',
        'weighted_grade',
        'rank',
        'teacher_comment',
    ];

    protected $casts = [
        'grade' => 'decimal:2',
        'coefficient' => 'decimal:1',
        'weighted_grade' => 'decimal:2',
    ];

    public function bulletin()
    {
        return $this->belongsTo(Bulletin::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
