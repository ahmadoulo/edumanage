<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChefourRoute extends Model
{
    use HasFactory;

    protected $table = 'chefour_route'; // Important car ce n'est pas le nom par défaut Laravel

    protected $fillable = [
        'chefour_id',
        'route_id',
    ];

    // Relation vers le chauffeur (Transport)
    public function chauffeur()
    {
        return $this->belongsTo(Transport::class, 'chefour_id');
    }

    // Relation vers le quartier/route
    public function route()
    {
        return $this->belongsTo(Route::class, 'route_id');
    }
}
