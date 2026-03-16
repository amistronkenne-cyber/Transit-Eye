<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Package extends Model
{
    use HasFactory;

    // Dis à Laravel que ce modèle gère la table 'colis'
    protected $table = 'colis';

    // Dis à Laravel que la clé primaire s'appelle 'id_colis' (vu dans tes erreurs précédentes)
    protected $primaryKey = 'id_colis';

    // Liste des champs que Laravel a le droit de remplir (très important !)
    protected $fillable = [
        'code_suivi',
        'agence_depart',
        'type_colis',
        'description',
        'poids',
        'date_envoi',
        'statut',
        'nom_expediteur',      // Nouveau
        'nom_destinataire',    // Nouveau
        'telephone_destinataire' // Nouveau
    ];
    public function agence()
    {
        // On lie le colis à l'agence via la colonne 'agence_depart'
        return $this->belongsTo(Agency::class, 'agence_depart', 'id');
    }
}
