@extends('layouts.admin')

@section('page_title', 'Gestion des Colis')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                {{-- Header de la carte --}}
                <div class="card-header bg-navy">
                    <h3 class="card-title"><i class="fas fa-boxes mr-2"></i> Liste des Colis en Transit</h3>
                    <div class="card-tools">
                        <a href="{{ route('packages.create') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-plus"></i> Nouveau Colis
                        </a>
                    </div>
                </div>

                {{-- Alertes de succès --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show m-3">
                        <i class="icon fas fa-check"></i> {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped text-nowrap mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Code Suivi</th>
                                <th>Expéditeur & Destinataire</th>
                                <th>Agence Départ</th>
                                <th>Poids</th>
                                <th style="width: 200px">Statut (Mise à jour rapide)</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($packages as $package)
                                <tr>
                                    {{-- Code Suivi --}}
                                    <td class="align-middle">
                                        <span class="badge badge-dark p-2">{{ $package->code_suivi }}</span>
                                    </td>

                                    {{-- Info Clients --}}
                                    <td class="align-middle">
                                        <small class="d-block"><strong>Exp:</strong> {{ $package->nom_expediteur }}</small>
                                        <small class="d-block text-primary"><strong>Dest:</strong> {{ $package->nom_destinataire }}</small>
                                    </td>

                                    {{-- Agence --}}
                                    <td class="align-middle">{{ $package->agence?->name ?? 'Non définie' }}</td>

                                    {{-- Poids --}}
                                    <td class="align-middle"><span class="text-muted">{{ $package->poids }} kg</span></td>
                                    
                                    {{-- Statut avec Formulaire Auto-Submit --}}
                                    <td class="align-middle">
                                        <form action="{{ route('packages.updateStatus', $package->id_colis) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <select name="statut" onchange="this.form.submit()" 
                                                class="form-control form-control-sm font-weight-bold 
                                                {{ $package->statut == 'Livré' ? 'border-success text-success' : 
                                                   ($package->statut == 'En transit' ? 'border-warning text-warning' : 'border-primary text-primary') }}">
                                                
                                                <option value="En attente" {{ $package->statut == 'En attente' ? 'selected' : '' }}>🕒 En attente</option>
                                                <option value="En transit" {{ $package->statut == 'En transit' ? 'selected' : '' }}>🚚 En transit</option>
                                                <option value="Arrivé" {{ $package->statut == 'Arrivé' ? 'selected' : '' }}>📍 Arrivé</option>
                                                <option value="Livré" {{ $package->statut == 'Livré' ? 'selected' : '' }}>✅ Livré</option>
                                                <option value="Annulé" {{ $package->statut == 'Annulé' ? 'selected' : '' }}>❌ Annulé</option>
                                            </select>
                                        </form>
                                    </td>

                                    {{-- Barre d'actions --}}
                                    <td class="text-center align-middle">
                                        <div class="btn-group">
                                            {{-- NOUVEAU : Bouton PDF --}}
                                            <a href="{{ route('packages.pdf', $package->id_colis) }}" class="btn btn-secondary btn-sm" title="Imprimer le reçu">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                            
                                            <a href="{{ route('packages.show', $package->id_colis) }}" class="btn btn-info btn-sm" title="Détails">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            <a href="{{ route('packages.edit', $package->id_colis) }}" class="btn btn-warning btn-sm" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form action="{{ route('packages.destroy', $package->id_colis) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce colis ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="fas fa-box-open fa-3x d-block mb-3"></i>
                                        Aucun colis trouvé dans le système.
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
@endsection