@extends('layouts.admin')

@section('page_title', 'Détails de l\'Agence')

@section('content')
<div class="container-fluid pt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-navy py-3">
                    <h3 class="card-title m-0 font-weight-bold">
                        <i class="fas fa-info-circle mr-2 text-info"></i> Informations de l'Agence
                    </h3>
                </div>
                
                <div class="card-body p-4">
                    <div class="row">
                        {{-- Colonne Gauche : Icône --}}
                        <div class="col-md-3 text-center mb-4 mb-md-0">
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center border shadow-sm" style="width: 100px; height: 100px;">
                                <i class="fas fa-building fa-3x text-navy"></i>
                            </div>
                            <h5 class="mt-3 font-weight-bold text-dark">{{ $agence->name }}</h5>
                            <span class="badge badge-pill bg-soft-primary border px-3 py-2">ID #{{ $agence->id }}</span>
                        </div>

                        {{-- Colonne Droite : Données --}}
                        <div class="col-md-9 border-left pl-md-5">
                            <div class="row mb-3">
                                <div class="col-sm-5 text-muted small text-uppercase font-weight-bold">Ville / Localisation</div>
                                <div class="col-sm-7 font-weight-bold text-dark">
                                    <i class="fas fa-map-marker-alt text-danger mr-1"></i> {{ $agence->city }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-5 text-muted small text-uppercase font-weight-bold">Contact Téléphonique</div>
                                <div class="col-sm-7 text-dark">
                                    <i class="fas fa-phone-alt text-success mr-1"></i> {{ $agence->phone ?? 'Aucun contact enregistré' }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-5 text-muted small text-uppercase font-weight-bold">Adresse Complète</div>
                                <div class="col-sm-7 text-dark">
                                    <i class="fas fa-envelope-open-text text-warning mr-1"></i> {{ $agence->address ?? 'Non renseignée' }}
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-sm-5 text-muted small text-uppercase font-weight-bold">Date de création</div>
                                <div class="col-sm-7 small text-secondary">
                                    <i class="fas fa-calendar-alt mr-1"></i> 
                                    {{ $agence->created_at ? $agence->created_at->format('d/m/Y à H:i') : 'Inconnue' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light d-flex justify-content-between">
                    <a href="{{ route('admin.agences.index') }}" class="btn btn-outline-secondary px-4 shadow-sm">
                        <i class="fas fa-arrow-left mr-1"></i> Retour à la liste
                    </a>
                    <a href="{{ route('admin.agences.edit', $agence->id) }}" class="btn btn-warning px-4 shadow-sm font-weight-bold">
                        <i class="fas fa-edit mr-1"></i> Modifier l'Agence
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-navy { background-color: #001f3f; color: white; }
    .bg-soft-primary { background-color: #eef2f7; color: #001f3f; }
    .card { border-radius: 12px; overflow: hidden; }
</style>
@endsection