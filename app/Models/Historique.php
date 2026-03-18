<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historique extends Model
{
    // Indique le nom de la table si ce n'est pas "historiques"
    protected $table = 'historiques'; 

    // Autorise l'insertion de ces colonnes
    protected $fillable = [
        'id_colis', 
        'statut', 
        'commentaire'
    ];

    // Relation inverse
    public function colis()
    {
        return $this->belongsTo(Colis::class, 'id_colis', 'id_colis');
    }
}