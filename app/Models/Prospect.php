<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prospect extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_school',
        'name',
        'telephone',
        'ville',
        'niveau_scolaire',
        'ancien_etablissement',
    ];

    public function school()
    {
        return $this->belongsTo(School::class, 'id_school');
    }

    public function ville()
    {
        return $this->hasOne(Ville::class, 'ville');
    }
}
