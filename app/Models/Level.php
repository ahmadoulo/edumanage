<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'order',
    ];

    /**
     * Get the categories for the level.
     */
    public function categories()
    {
        return $this->hasMany(Category::class);
    }
}
