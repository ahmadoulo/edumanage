<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ville extends Model
{
    use HasFactory;
    
    public function prospects()
    {
        return $this->belongsTo(Prospect::class);
    }

    public function routes()
    {
        return $this->hasMany(Route::class);
    }
}
