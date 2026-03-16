<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Colis extends Model
{
    protected $table = 'colis'; // Force le nom en minuscules comme dans phpMyAdmin // Nom de ta table SQL
    protected $primaryKey = 'ID_COLIS'; // Ta clé primaire
    public $incrementing = false; // Car c'est un code (ex: COL001)
    protected $keyType = 'string';
    public $timestamps = false; // Pas de created_at/updated_at

    protected $fillable = [
        'id_colis',
        'code_suivi',
        'description',
        'poids',
        'date_envoi',
        'id_agence',
        'id_user'
    ];

    // Relation : Un colis appartient à une Agence
    public function agence()
    {
        return $this->belongsTo(Agency::class, 'ID_AGENCE', 'ID_AGENCE');
    }
}
