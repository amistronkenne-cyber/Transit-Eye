<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Package extends Model
{
    use HasFactory;

    protected $table = 'colis';

    protected $primaryKey = 'id_colis';

    protected $fillable = [
        'code_suivi',
        'agence_depart',
        'agence_destination',
        'type_colis',
        'description',
        'poids',
        'prix',
        'date_envoi',
        'statut',
        'nom_expediteur',
        'telephone_expediteur',
        'nom_destinataire',
        'telephone_destinataire',
        'user_id',
    ];

    /**
     * RELATION : L'agent qui a créé le colis
     */
    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * RELATION : Agence de Départ
     */
    public function agenceDepart(): BelongsTo
    {
        return $this->belongsTo(Agence::class, 'agence_depart','id');
    }

    /**
     * RELATION : Agence de Destination
     */
    public function agenceDestination(): BelongsTo
    {
        return $this->belongsTo(Agence::class, 'agence_destination', 'id');
    }
    public function user(): BelongsTo
    {
        // On lie la colonne 'user_id' du colis à l'ID de la table 'users'
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * RELATION GÉNÉRIQUE (Cruciale pour ton DashboardController)
     * Elle permet d'appeler $package->agence sans erreur.
     */
    public function agence(): BelongsTo
    {
        return $this->agenceDepart();
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($package) {
            // Génération automatique du code TE-2026-XXXXXX
            if (empty($package->code_suivi)) {
                $package->code_suivi = self::generateUniqueTrackingCode();
            }

            // Statut par défaut si non défini
            $package->statut = $package->statut ?? 'En attente';

            // Date d'envoi automatique
            $package->date_envoi = $package->date_envoi ?? now();
        });
    }

    /**
     * Générateur de code de suivi unique
     */
    public static function generateUniqueTrackingCode()
    {
        $prefix = 'TE-'.date('Y').'-';
        do {
            $random = strtoupper(Str::random(6));
            $code = $prefix.$random;
        } while (self::where('code_suivi', $code)->exists());

        return $code;
    }

    // Dans app/Models/Package.php

    public function historiques()
    {
        // On lie l'id_colis du package à l'id_colis de la table historiques
        return $this->hasMany(Historique::class, 'id_colis', 'id_colis');
    }
}
