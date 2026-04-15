<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Support\Facades\Auth;

class AgentDashboardController extends Controller
{
    public function __construct() {}

    public function index()
    {
        $agencyId = Auth::user()->agency_id;

        // Statistiques pour l'agence de l'agent
        $stats = [
            'total' => Package::where('agence_depart', $agencyId)->count(),
            'attente' => Package::where('agence_depart', $agencyId)->where('statut', 'En attente')->count(),
            'en_cours' => Package::where('agence_depart', $agencyId)->where('statut', 'En cours')->count(),
            'terminé' => Package::where('agence_depart', $agencyId)->where('statut', 'Livré')->count(),
        ];

        // On récupère les 5 derniers colis enregistrés pour l'affichage rapide
        $recentPackages = Package::where('agence_depart', $agencyId)
            ->latest()
            ->take(5)
            ->get();

        return view('agent.dashboard', compact('stats', 'recentPackages'));
    }
}
