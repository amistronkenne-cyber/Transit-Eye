<?php

namespace App\Models;

use App\Models\Package;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agence extends Model
{
    use HasFactory;

    protected $table = 'agencies'; 

    protected $fillable = [
        'name',
        'city',
        'address',
        'latitude',
        'longitude',
        'phone'
    ];

    /**
     * Relation inverse : Une agence possède plusieurs colis
     */
    public function colis()
    {
        // On lie l'ID de l'agence à la colonne agence_depart de la table colis
        return $this->hasMany(Package::class, 'agence_depart', 'id');
    }

    public $timestamps = true;
}