<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    protected $fillable = [
        'name',
    ];

    public function transport() {
        return $this->belongsToMany(Transport::class);
    }

    public function villes() {
        return $this->belongsTo(Ville::class);
    }

}
