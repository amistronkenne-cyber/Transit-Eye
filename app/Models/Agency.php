<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agency extends Model
{
    use HasFactory;

    protected $table = 'agencies'; 

    protected $fillable = [
        'name',
        'city',
        'address',
        'latitude',
        'longitude'
    ];

    /**
     * Relation inverse : Une agence possède plusieurs colis
     */
    public function colis()
    {
        // On lie l'ID de l'agence à la colonne agence_depart de la table colis
        return $this->hasMany(Colis::class, 'agence_depart', 'id');
    }

    public $timestamps = true;
}