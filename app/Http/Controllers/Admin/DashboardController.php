<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Colis; // Assure-toi que ton modèle Colis s'appelle bien comme ça

class DashboardController extends Controller
{
    /**
     * Affiche les statistiques sur le tableau de bord.
     */
    public function index()
    {
        // On compte les agences (table: agencies)
        $totalAgences = Agency::count();

        // On compte le total des colis (table: colis)
        $totalColis = \App\Models\Colis::count();

        // On utilise 'statut' car c'est le nom exact dans ta base de données
        $enTransit = \App\Models\Colis::where('statut', 'En transit')->count();
        $livres = \App\Models\Colis::where('statut', 'Livré')->count();

        // Données pour le graphique
        $chartData = [$enTransit, $livres];

        return view('admin.dashboard', compact('totalAgences', 'totalColis', 'enTransit', 'livres', 'chartData'));
    }
}
