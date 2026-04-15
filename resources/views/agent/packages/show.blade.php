@php
    use SimpleSoftwareIO\QrCode\Facades\QrCode;
@endphp

@extends('layouts.admin')

@section('content')
    <div class="container-fluid pt-4">
        {{-- Header avec Actions --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="font-weight-bold text-dark mb-0">
                <i class="fas fa-box-open text-primary mr-2"></i> Colis #{{ $package->code_suivi }}
            </h2>
            <div class="btn-group shadow-sm">
                <a href="{{ route('agent.packages.print', $package) }}" target="_blank"
                    class="btn btn-outline-dark bg-white">
                    <i class="fas fa-print mr-1"></i> Imprimer
                </a>
                <a href="{{ route('agent.packages.edit', $package) }}" class="btn btn-outline-primary bg-white">
                    <i class="fas fa-edit mr-1"></i> Modifier
                </a>
                <a href="{{ route('agent.packages.index') }}" class="btn btn-light border">
                    <i class="fas fa-arrow-left mr-1"></i> Retour
                </a>
            </div>
        </div>
        <div class="row">
            {{-- Colonne Gauche : Détails et Historique --}}
            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded-lg mb-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="py-3 px-4 border-0 text-uppercase small text-muted">Informations Expédition</th>
                                        <th class="py-3 px-4 border-0 text-right text-uppercase small text-muted">Détails</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="px-4 py-3"><i class="fas fa-user-circle mr-2 text-muted"></i> Expéditeur</td>
                                        <td class="px-4 py-3 text-right font-weight-bold">{{ $package->nom_expediteur }}</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3"><i class="fas fa-user-tag mr-2 text-muted"></i> Destinataire</td>
                                        <td class="px-4 py-3 text-right font-weight-bold">{{ $package->nom_destinataire }}</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3"><i class="fas fa-phone mr-2 text-muted"></i> Contact Destinataire</td>
                                        <td class="px-4 py-3 text-right font-weight-bold text-primary">{{ $package->telephone_destinataire }}</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3"><i class="fas fa-map-marked-alt mr-2 text-muted"></i> Itinéraire</td>
                                        <td class="px-4 py-3 text-right">
                                            <span class="badge badge-light border px-2 py-2">{{ $package->agenceDepart->ville ?? 'Origine' }}</span>
                                            <i class="fas fa-arrow-right mx-2 text-primary small"></i>
                                            <span class="badge badge-primary px-2 py-2 shadow-sm">{{ $package->agenceDestination->ville ?? 'Destination' }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3"><i class="fas fa-weight mr-2 text-muted"></i> Caractéristiques</td>
                                        <td class="px-4 py-3 text-right">
                                            <span class="badge badge-secondary">{{ $package->poids }} kg</span>
                                            <span class="badge badge-outline-secondary border ml-1">{{ $package->type_colis }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 align-middle"><i class="fas fa-sticky-note mr-2 text-muted"></i> Description</td>
                                        <td class="px-4 py-3 text-right text-muted small">{{ $package->description ?? 'Aucune description fournie.' }}</td>
                                    </tr>
                                    <tr class="bg-light-success">
                                        <td class="px-4 py-4 font-weight-bold">Total Frais d'Envoi</td>
                                        <td class="px-4 py-4 text-right text-success font-weight-bold" style="font-size: 1.4rem;">
                                            {{ number_format($package->prix, 0, ',', ' ') }} <small>FCFA</small>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Timeline / Historique --}}
                <div class="card border-0 shadow-sm rounded-lg">
                    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between">
                        <h5 class="mb-0 font-weight-bold"><i class="fas fa-route mr-2 text-primary"></i>Suivi du Colis</h5>
                        <span class="text-muted small">Dernière mise à jour : {{ $package->updated_at->diffForHumans() }}</span>
                    </div>
                    <div class="card-body">
                        <div class="timeline timeline-inverse">
                            <div class="time-label">
                                <span class="bg-primary shadow-sm px-3 text-white">{{ $package->created_at->format('d M. Y') }}</span>
                            </div>
                            <div>
                                <i class="fas fa-check bg-success text-white shadow-sm"></i>
                                <div class="timeline-item shadow-none border">
                                    <span class="time text-muted"><i class="far fa-clock"></i> {{ $package->created_at->format('H:i') }}</span>
                                    <h3 class="timeline-header border-0 font-weight-bold text-success">Colis Enregistré</h3>
                                    <div class="timeline-body">
                                        Pris en charge à l'agence de <strong>{{ $package->agenceDepart->nom ?? 'Départ' }}</strong>.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Colonne Droite : Statut et QR Code --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-lg bg-dark text-white mb-4">
                    <div class="card-body">
                        <h5 class="font-weight-bold mb-3 small text-uppercase" style="letter-spacing: 1px;">État de livraison</h5>
                        <div class="d-flex align-items-center mb-4 p-3 bg-secondary rounded shadow-inner">
                            <div class="bg-success rounded-circle p-2 mr-3 d-flex align-items-center justify-content-center"
                                style="width: 45px; height: 45px; animation: pulse 2s infinite;">
                                <i class="fas fa-shipping-fast text-white"></i>
                            </div>
                            <div>
                                <h4 class="mb-0 font-weight-bold">{{ $package->statut }}</h4>
                                <small class="text-light-50">Dernière activité : {{ $package->updated_at->format('d/m H:i') }}</small>
                            </div>
                        </div>

                        {{-- Formulaire de mise à jour du statut --}}
                        <form action="{{ route('agent.packages.update-status', $package) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="form-group">
                                <label class="small text-uppercase text-muted font-weight-bold">Modifier le statut</label>
                                <select name="statut" class="form-control custom-select bg-dark border-secondary text-white shadow-none">
                                    <option value="En attente" {{ $package->statut == 'En attente' ? 'selected' : '' }}>🕒 En attente d'expédition</option>
                                    <option value="En cours" {{ $package->statut == 'En cours' ? 'selected' : '' }}>🚚 En cours de transport</option>
                                    <option value="Arrivé" {{ $package->statut == 'Arrivé' ? 'selected' : '' }}>📍 Arrivé à destination</option>
                                    <option value="Livré" {{ $package->statut == 'Livré' ? 'selected' : '' }}>✅ Remis au destinataire</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block font-weight-bold py-2 shadow-sm">
                                <i class="fas fa-sync-alt mr-1"></i> Actualiser le statut
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-lg text-center p-4">
                    <p class="text-muted small mb-3 text-uppercase font-weight-bold" style="letter-spacing: 1px;">Signature Numérique QR</p>
                    <div class="py-3 d-flex justify-content-center bg-light rounded-lg">
                        {{-- QR Code pointant vers la page de suivi publique --}}
                        {!! QrCode::size(160)->margin(1)->color(29, 78, 216)->generate(url('/suivi/' . $package->code_suivi)) !!}
                    </div>
                    <div class="mt-3">
                        <p class="font-weight-bold text-primary mb-0" style="font-size: 1.2rem;">{{ $package->code_suivi }}</p>
                        <small class="text-muted">Scannez pour suivre l'expédition</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .rounded-lg { border-radius: 12px !important; }
        .bg-light-success { background-color: #f0fdf4; }
        .shadow-inner { box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.06); }
        .timeline::before { border-radius: 4px; }
        .btn-primary { background-color: #1d4ed8; border: none; transition: all 0.3s ease; }
        .btn-primary:hover { background-color: #1e40af; transform: translateY(-1px); }
        .bg-primary { background-color: #1d4ed8 !important; }

        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(74, 222, 128, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(74, 222, 128, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(74, 222, 128, 0); }
        }
    </style>
@endsection