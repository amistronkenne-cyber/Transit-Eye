<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Colis extends Model
{
    use HasFactory;

    protected $table = 'colis';
    protected $primaryKey = 'id_colis';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = true;

    protected $fillable = [
        'code_suivi',
        'agence_depart', // Liaison agence 
        'type_colis',
        'description',
        'poids',
        'date_envoi',
        'statut',
        // AJOUTER CES LIGNES : Sans elles, Laravel ignore l'expéditeur et le destinataire 
        'nom_expediteur',
        'nom_destinataire',
        'telephone_destinataire',
    ];

    /**
     * Liaison avec l'agence de départ
     */
    public function agence()
    {
        // On précise Agency::class et la clé étrangère 'agence_depart' 
        return $this->belongsTo(Agency::class, 'agence_depart', 'id');
    }

    /**
     * Un colis possède plusieurs entrées dans son historique
     */
    public function historiques()
    {
        return $this->hasMany(Historique::class, 'id_colis', 'id_colis');
    }
}