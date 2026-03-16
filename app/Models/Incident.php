<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    use HasFactory;

    // On autorise Laravel à remplir ces colonnes
    protected $fillable = [
        'ID_COLIS',
        'TYPE_INCIDENT',
        'DESCRIPTION',
        'DATE_INCIDENT',
    ];

    // Relation pour retrouver le colis lié à l'incident
    public function package()
    {
        return $this->belongsTo(Package::class, 'ID_COLIS', 'ID_COLIS');
    }
}
