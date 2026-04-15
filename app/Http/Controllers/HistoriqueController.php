<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Historique;
use App\Models\Package; // Changé de Colis à Package pour la cohérence
use Illuminate\Support\Facades\DB;

class HistoriqueController extends Controller
{
    /**
     * Enregistre une nouvelle étape et met à jour le statut du colis.
     */
    public function store(Request $request)
    {
        // 1. Validation (on vérifie sur la table 'packages')
        $request->validate([
            'colis_id'    => 'required|exists:packages,id_colis', 
            'statut'      => 'required|string|max:255',
            'commentaire' => 'nullable|string|max:500',
        ]);

        try {
            // Utilisation d'une transaction pour la sécurité des données
            DB::transaction(function () use ($request) {
                
                // 2. Création de l'historique
                Historique::create([
                    'id_colis'    => $request->colis_id,
                    'statut'      => $request->statut,
                    'commentaire' => $request->commentaire,
                ]);

                // 3. Mise à jour du statut principal du colis
                $package = Package::where('id_colis', $request->colis_id)->firstOrFail();
                $package->update([
                    'statut' => $request->statut
                ]);
            });

            return redirect()->back()->with('success', 'Le parcours du colis a été mis à jour avec succès.');

        } catch (\Exception $e) {
            // En cas d'erreur, Laravel annule tout grâce à la transaction
            return redirect()->back()->with('error', 'Erreur lors de la mise à jour : ' . $e->getMessage());
        }
    }
}