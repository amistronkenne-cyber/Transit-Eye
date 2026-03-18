<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Historique;
use App\Models\Colis;

class HistoriqueController extends Controller
{
    /**
     * Enregistre une nouvelle étape dans l'historique et met à jour le statut du colis.
     */
    public function store(Request $request)
    {
        // 1. Validation des données entrantes
        $request->validate([
            'colis_id'    => 'required|exists:colis,id_colis',
            'statut'      => 'required|string|max:255',
            'commentaire' => 'nullable|string|max:500',
        ]);

        try {
            // 2. Création de la ligne dans la table historiques
            Historique::create([
                'id_colis'    => $request->colis_id,
                'statut'      => $request->statut,
                'commentaire' => $request->commentaire,
            ]);

            // 3. Mise à jour synchronisée du statut dans la table colis
            $colis = Colis::where('id_colis', $request->colis_id)->firstOrFail();
            $colis->update([
                'statut' => $request->statut
            ]);

            return redirect()->back()->with('success', 'Le parcours du colis a été mis à jour avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la mise à jour : ' . $e->getMessage());
        }
    }
}