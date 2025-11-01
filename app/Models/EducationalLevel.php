<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EducationalLevel extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'educational_levels';

    protected $fillable = [
        'name',
        'description',
        'order',
        'school_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];


    public function schoolClasses(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'educational_level_id');
    }

    /**
     * Get the school that owns the educational level.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
