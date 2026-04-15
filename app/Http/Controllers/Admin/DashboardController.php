<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agence;
use App\Models\Package; // On garde Package car c'est le nom de ton fichier Model
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Affiche les statistiques et les activités récentes sur le tableau de bord.
     */
    public function index(): View
    {
        // 1. Comptages globaux
        // Utilisation de count() directement pour la performance
        $countAgences = Agence::count();
        $countColis = Package::count();

        // 2. Statistiques par statut
        // On s'assure que les chaînes de caractères correspondent exactement à tes ENUM/Statuts en base
        $countEnTransit = Package::where('statut', 'En transit')->count();
        $countLivres = Package::where('statut', 'Livré')->count();
        $countEnAttente = Package::where('statut', 'En attente')->count();

        // 3. Indicateur de performance (Kpis)
        $tauxLivraison = $countColis > 0 
            ? round(($countLivres / $countColis) * 100, 1) 
            : 0;

        // 4. Activités récentes (Eager Loading de la relation 'agence')
        // Rappel : La relation dans Package.php doit s'appeler 'agence'
        $recentPackages = Package::with('agence')
            ->latest()
            ->limit(5)
            ->get();

        // 5. Données pour Chart.js (Dashboard AdminLTE)
        $chartData = [
            'labels' => ['En transit', 'Livré', 'En attente'],
            'values' => [$countEnTransit, $countLivres, $countEnAttente]
        ];

        return view('admin.dashboard', compact(
            'countAgences',
            'countColis',
            'countEnTransit',
            'countLivres',
            'countEnAttente',
            'tauxLivraison',
            'recentPackages',
            'chartData'
        ));
    }

    /**
     * Affiche la liste des notifications de l'utilisateur connecté.
     */
    public function notifications(): View
    {
        $notifications = Auth::user()->notifications()->paginate(15);

        // Assure-toi que le dossier existe : resources/views/admin/notifications/index.blade.php
        return view('admin.notifications.index', compact('notifications'));
    }
}