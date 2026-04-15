@extends('layouts.admin')

@section('content')
    <div class="container-fluid pt-4">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 font-weight-bold">Tableau de Bord Agent</h1>
                <p class="text-muted small">Bienvenue sur l'interface Transit-Eye de votre agence.</p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info shadow-sm border-0">
                    <div class="inner">
                        <h3>{{ $stats['total'] }}</h3>
                        <p>Total Colis Enregistrés</p>
                    </div>
                    <div class="icon"><i class="fas fa-boxes"></i></div>
                    <a href="{{ route('agent.packages.index') }}" class="small-box-footer">Voir tout <i
                            class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning shadow-sm border-0">
                    <div class="inner">
                        <h3>{{ $stats['attente'] }}</h3>
                        <p>En Attente d'Envoi</p>
                    </div>
                    <div class="icon"><i class="fas fa-clock"></i></div>
                    <a href="#" class="small-box-footer">Gérer les envois <i
                            class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-primary shadow-sm border-0">
                    <div class="inner">
                        <h3>{{ $stats['en_cours'] }}</h3>
                        <p>En cours de Transit</p>
                    </div>
                    <div class="icon"><i class="fas fa-truck-loading"></i></div>
                    <a href="#" class="small-box-footer">Suivre le trajet <i
                            class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success shadow-sm border-0">
                    <div class="inner">
                        <h3>{{ $stats['terminé'] }}</h3>
                        <p>Colis Livrés</p>
                    </div>
                    <div class="icon"><i class="fas fa-check-double"></i></div>
                    <a href="#" class="small-box-footer">Historique <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h3 class="card-title font-weight-bold">Enregistrements récents</h3>
                    </div>
                    <div class="card-body p-0 text-nowrap">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Destinataire</th>
                                    <th>Statut</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentPackages as $package)
                                    <tr>
                                        <td><span class="badge badge-light border">{{ $package->tracking_code }}</span></td>
                                        <td>{{ $package->nom_destinataire }}</td>
                                        <td>
                                            <span
                                                class="badge {{ $package->statut == 'Livré' ? 'badge-success' : 'badge-warning' }}">
                                                {{ $package->statut }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('agent.packages.show', $package) }}"
                                                class="btn btn-sm btn-light border">
                                                <i class="fas fa-eye text-primary"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-gradient-dark border-0 shadow-sm text-white">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-plus-circle fa-4x mb-3 text-success"></i>
                        <h4 class="font-weight-bold">Nouveau Colis ?</h4>
                        <p>Enregistrez un nouveau colis en quelques secondes.</p>
                        <a href="{{ route('agent.packages.create') }}"
                            class="btn btn-success btn-lg px-5 font-weight-bold shadow-sm rounded-pill">
                            Démarrer ici
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
