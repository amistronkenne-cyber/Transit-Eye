<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historique extends Model
{
    protected $table = 'historiques'; 

    protected $fillable = [
        'id_colis', 
        'statut', 
        'commentaire'
    ];

    public function colis()
    {
        // Utilise Package::class avec une majuscule
        return $this->belongsTo(Package::class, 'id_colis', 'id_colis');
    }
}