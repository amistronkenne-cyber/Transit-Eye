<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agency extends Model
{
    use HasFactory;

    // Laravel cherche par défaut une table "agencies", ce qui est correct ici
    protected $table = 'agencies'; 

    // Liste des colonnes que l'on peut remplir (doit correspondre à phpMyAdmin)
    protected $fillable = [
        'name',
        'city',
        'address',
        'latitude',
        'longitude'
    ];
}