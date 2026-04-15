@extends('layouts.admin')

@section('content')
<div class="container-fluid pt-3">
    
    {{-- 1. EN-TÊTE DU DASHBOARD --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between bg-white p-3 shadow-sm rounded border-left border-primary">
                <div>
                    <h1 class="h4 m-0 text-dark font-weight-bold">Tableau de Bord Directeur</h1>
                    <small class="text-muted">Statistiques en temps réel de Transit-Eye Logistics</small>
                </div>
                <div class="text-right d-none d-md-block">
                    <span class="badge badge-light border text-muted">
                        <i class="far fa-clock mr-1"></i> Mise à jour : {{ now()->format('d/m/Y H:i') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. CARTES DE STATISTIQUES (KPIs) --}}
    <div class="row">
        @php
            $stats = [
                ['label' => 'Agences Actives', 'count' => $countAgences, 'color' => 'primary', 'icon' => 'fa-city', 'route' => 'admin.agences.index'],
                ['label' => 'Flux Total Colis', 'count' => $countColis, 'color' => 'info', 'icon' => 'fa-boxes', 'route' => 'admin.packages.index'],
                ['label' => 'En Cours de Route', 'count' => $countEnTransit, 'color' => 'warning', 'icon' => 'fa-truck-moving', 'route' => 'admin.packages.index', 'params' => ['statut' => 'En transit']],
                ['label' => 'Livraisons Réussies', 'count' => $countLivres, 'color' => 'success', 'icon' => 'fa-check-circle', 'route' => 'admin.packages.index', 'params' => ['statut' => 'Livré']],
            ];
        @endphp

        @foreach($stats as $stat)
        <div class="col-lg-3 col-6">
            <div class="small-box bg-{{ $stat['color'] }} shadow-sm">
                <div class="inner">
                    <h3>{{ $stat['count'] }}</h3>
                    <p>{{ $stat['label'] }}</p>
                </div>
                <div class="icon">
                    <i class="fas {{ $stat['icon'] }}"></i>
                </div>
                <a href="{{ route($stat['route'], $stat['params'] ?? []) }}" class="small-box-footer">
                    Gérer <i class="fas fa-arrow-circle-right ml-1"></i>
                </a>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row mt-3">
        {{-- 3. GRAPHIQUE DE RÉPARTITION --}}
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-pie mr-2 text-warning"></i>Répartition des Statuts
                    </h6>
                </div>
                <div class="card-body d-flex flex-column justify-content-between">
                    <div style="position: relative; height: 250px;">
                        <canvas id="colisPieChart"></canvas>
                    </div>
                    <div class="mt-4">
                        <div class="p-3 bg-light rounded text-center border">
                            <small class="text-muted d-block mb-1">Taux d'efficacité globale</small>
                            <h4 class="text-success font-weight-bold mb-0">{{ $tauxLivraison }}%</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 4. DERNIÈRES ACTIVITÉS --}}
        <div class="col-md-7 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-history mr-2 text-info"></i>Derniers Colis Enregistrés
                    </h6>
                    <a href="{{ route('admin.packages.index') }}" class="btn btn-xs btn-outline-primary">Voir tout</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 text-uppercase small font-weight-bold">Code</th>
                                    <th class="border-0 text-uppercase small font-weight-bold">Expéditeur</th>
                                    <th class="border-0 text-uppercase small font-weight-bold">Statut</th>
                                    <th class="border-0 text-center text-uppercase small font-weight-bold">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentPackages as $p)
                                    <tr>
                                        {{-- Correction : tracking_number correspond au champ code de ton projet --}}
                                        <td class="py-3 font-weight-bold text-dark">{{ $p->code_suivi }}</td>
                                        <td class="py-3">{{ Str::limit($p->nom_expediteur, 20) }}</td>
                                        <td class="py-3">
                                            @php
                                                $badgeClass = match ($p->statut) {
                                                    'Livré' => 'success',
                                                    'En transit' => 'warning',
                                                    'En attente' => 'info',
                                                    default => 'secondary',
                                                };
                                            @endphp
                                            <span class="badge badge-{{ $badgeClass }} px-3 py-2" style="min-width: 90px; border-radius: 30px;">
                                                {{ $p->statut }}
                                            </span>
                                        </td>
                                        <td class="py-3 text-center">
                                            <a href="{{ route('admin.packages.show', $p->id_colis) }}" 
                                               class="btn btn-sm btn-light border shadow-sm text-info"
                                               title="Voir les détails">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            <i class="fas fa-box-open fa-2x mb-3 d-block"></i>
                                            Aucune activité récente.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('colisPieChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['En Transit', 'Livrés', 'En Attente'],
                datasets: [{
                    data: [{{ $countEnTransit }}, {{ $countLivres }}, {{ $countEnAttente }}],
                    backgroundColor: ['#f39c12', '#28a745', '#17a2b8'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, padding: 15, font: { size: 12 } }
                    }
                }
            }
        });
    });
</script>
@endpush