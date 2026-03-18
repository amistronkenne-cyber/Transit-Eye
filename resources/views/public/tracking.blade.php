@extends('layouts.app') @section('content')
<div class="container py-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-dark text-white p-4">
            <h3 class="mb-0"><i class="fas fa-box me-2"></i> Statut du Colis : {{ $colis->code_suivi }}</h3>
        </div>
        <div class="card-body p-5">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="text-muted">Informations d'expédition</h5>
                    <hr>
                    <p><strong>Expéditeur :</strong> {{ $colis->nom_expediteur }}</p>
                    <p><strong>Destinataire :</strong> {{ $colis->nom_destinataire }}</p>
                    <p><strong>Agence de départ :</strong> 
                        <span class="badge bg-primary">{{ $colis->agence->name ?? 'Non définie' }}</span>
                    </p>
                </div>
                <div class="col-md-6 text-center">
                    <div class="p-4 rounded-circle d-inline-block bg-light border mb-3">
                        @if($colis->statut == 'Livré')
                            <i class="fas fa-check-circle fa-5x text-success"></i>
                        @elseif($colis->statut == 'En transit')
                            <i class="fas fa-truck fa-5x text-warning"></i>
                        @else
                            <i class="fas fa-map-marker-alt fa-5x text-info"></i>
                        @endif
                    </div>
                    <h2 class="fw-bold">{{ $colis->statut }}</h2>
                    <p class="text-muted">Dernière mise à jour : {{ $colis->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
            
            <div class="text-center mt-5">
                <a href="{{ url('/') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Nouvelle recherche
                </a>
            </div>
        </div>
    </div>
</div>
@endsection