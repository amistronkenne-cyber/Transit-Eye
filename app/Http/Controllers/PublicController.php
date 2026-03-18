<?php

namespace App\Http\Controllers;

use App\Models\Colis;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PublicController extends Controller
{
    /**
     * Affiche la page de suivi public pour un client.
     * Accessible via le scan du QR Code ou saisie manuelle du code.
     */
    public function track($code)
    {
        try {
            // 1. Recherche du colis avec ses relations nécessaires
            // On charge 'historiques' (trié par date) et 'agence' pour plus de détails
            $colis = Colis::where('code_suivi', $code)
                ->with(['historiques' => function($query) {
                    $query->orderBy('created_at', 'desc');
                }, 'agence']) 
                ->firstOrFail();

            // 2. Retourne la vue dédiée au client (dossier resources/views/public/)
            return view('public.tracking', compact('colis'));

        } catch (ModelNotFoundException $e) {
            // 3. Si le code est invalide, on redirige vers une page d'accueil ou de recherche
            // avec un message d'erreur clair pour l'utilisateur au Cameroun
            return redirect()->route('home') // Assure-toi d'avoir une route 'home'
                ->with('error', "Désolé, le code de suivi #$code est introuvable. Veuillez vérifier votre reçu.");
        }
    }
}