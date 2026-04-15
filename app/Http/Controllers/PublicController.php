<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Affiche la page de recherche initiale.
     */
    public function showSearchPage()
    {
        return view('public.tracking'); 
    }

    /**
     * Traite la recherche et redirige vers l'URL de suivi.
     */
    public function trackPublic(Request $request)
    {
        // On accepte 'code' ou 'tracking_code' pour être flexible avec tes formulaires
        $code = $request->input('code') ?? $request->input('tracking_code');
        
        if (!$code) {
            return redirect()->route('home')
                             ->with('error', 'Veuillez entrer un code de suivi.');
        }

        $cleanCode = strtoupper(trim($code));

        return redirect()->route('public.track', ['code' => $cleanCode]);
    }

    /**
     * Affiche les résultats du suivi avec la Timeline.
     */
    public function track($code)
    {
        $cleanCode = strtoupper(trim($code));

        try {
            // Utilisation de 'package' pour correspondre à la variable dans la vue result.blade.php
            $package = Package::where('code_suivi', $cleanCode)
                ->with(['historiques' => function ($query) {
                    $query->orderBy('created_at', 'desc');
                }, 'agence'])
                ->firstOrFail();

            // Si tu as une vue séparée pour les résultats, utilise 'tracking.result'
            // Sinon, si tout est dans la même vue, garde 'public.tracking'
            return view('tracking.result', compact('package'));

        } catch (ModelNotFoundException $e) {
            return redirect()->route('home')
                ->with('error', "Le code #$cleanCode est introuvable dans le système Transit-Eye.");
        }
    }
}