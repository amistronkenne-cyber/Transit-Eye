@extends('layouts.admin')

@section('page_title', 'Gestion des Colis')

@section('content')
<div class="container-fluid pt-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg border-0" style="border-radius: 15px; overflow: hidden;">
                
                {{-- Header Premium --}}
                <div class="card-header bg-white py-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="card-title text-dark font-weight-bold" style="font-size: 1.5rem;">
                                <i class="fas fa-boxes text-primary mr-2"></i> Gestion et suivi en temps réel des colis
                            </h3>
                        </div>
                        <div class="card-tools">
                            <a href="{{ route('admin.packages.create') }}" class="btn btn-primary px-4 shadow-sm" style="border-radius: 8px;">
                                <i class="fas fa-plus-circle mr-2"></i> Nouveau Colis
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    {{-- Filtres Avancés --}}
                    <div class="px-4 py-3 bg-light-gray border-bottom">
                        <form action="{{ route('admin.packages.index') }}" method="GET" class="row align-items-end">
                            <div class="col-md-5">
                                <label class="small font-weight-bold text-muted">RECHERCHE RAPIDE</label>
                                <div class="input-group border-0 shadow-sm" style="border-radius: 8px; overflow: hidden;">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white border-0"><i class="fas fa-search text-muted"></i></span>
                                    </div>
                                    <input type="text" name="search" class="form-control border-0" 
                                           placeholder="Code, Expéditeur, Destinataire..." value="{{ request('search') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="small font-weight-bold text-muted">FILTRER PAR STATUT</label>
                                <select name="statut" class="form-control border-0 shadow-sm" style="border-radius: 8px;">
                                    <option value="">Tous les statuts</option>
                                    @foreach (['En attente', 'En transit', 'Arrivé', 'Livré', 'Annulé'] as $st)
                                        <option value="{{ $st }}" {{ request('statut') == $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-dark btn-block shadow-sm" style="border-radius: 8px; height: calc(2.25rem + 2px);">
                                    <i class="fas fa-sliders-h mr-2"></i> Appliquer
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Tableau de Bord des Colis --}}
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-white">
                                <tr class="text-muted small text-uppercase">
                                    <th class="border-0 pl-4 py-3">Identifiant</th>
                                    <th class="border-0 py-3">Expédition (Flux)</th>
                                    <th class="border-0 py-3">Agence Relais</th>
                                    <th class="border-0 py-3 text-center">Poids</th>
                                    <th class="border-0 py-3">État Actuel</th>
                                    <th class="border-0 py-3 text-center pr-4">Actions & Documents</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($colis as $package)
                                <tr style="transition: all 0.2s;">
                                    <td class="pl-4">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light p-2 rounded mr-3 text-primary">
                                                <i class="fas fa-barcode"></i>
                                            </div>
                                            <div>
                                                <span class="d-block font-weight-bold text-dark">{{ $package->code_suivi }}</span>
                                                <small class="text-muted">{{ $package->created_at->format('d/m/Y') }}</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex flex-column">
                                            {{-- Section Expéditeur avec Téléphone --}}
                                            <div class="d-flex align-items-start mb-1">
                                                <i class="fas fa-circle text-success mt-1 mr-2" style="font-size: 6px;"></i>
                                                <div class="d-flex flex-column">
                                                    <span class="text-dark font-weight-600" style="line-height: 1.2;">{{ $package->nom_expediteur }}</span>
                                                    <small class="text-muted" style="font-size: 0.75rem;">
                                                        <i class="fas fa-phone-alt mr-1" style="font-size: 9px;"></i> {{ $package->telephone_expediteur ?? 'N/A' }}
                                                    </small>
                                                </div>
                                            </div>
                                            {{-- Flèche de transit --}}
                                            <div class="d-flex align-items-center mt-1">
                                                <i class="fas fa-long-arrow-alt-right text-muted mx-2"></i>
                                                <span class="text-primary" style="font-weight: 500;">{{ $package->nom_destinataire }}</span>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="text-muted font-weight-light">
                                        <i class="fas fa-map-marker-alt text-danger mr-1 small"></i>
                                        {{ $package->agence->name ?? 'Siège Douala' }}
                                    </td>

                                    <td class="text-center">
                                        <span class="badge badge-light border text-dark font-weight-normal px-3 py-2" style="border-radius: 20px;">
                                            {{ $package->poids }} kg
                                        </span>
                                    </td>

                                    <td style="min-width: 160px;">
                                        <form action="{{ route('admin.packages.update', $package->id_colis) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <select name="statut" onchange="this.form.submit()" 
                                                class="form-control form-control-sm border-0 shadow-none font-weight-bold
                                                {{ $package->statut == 'Livré' ? 'text-success' : ($package->statut == 'Annulé' ? 'text-danger' : 'text-warning') }}"
                                                style="background: transparent; cursor: pointer;">
                                                @foreach(['En attente', 'En transit', 'Arrivé', 'Livré', 'Annulé'] as $opt)
                                                    <option value="{{ $opt }}" {{ $package->statut == $opt ? 'selected' : '' }}>
                                                        ● {{ $opt }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </td>

                                    <td class="text-center pr-4">
                                        <div class="btn-group">
                                            <a href="{{ route('admin.packages.pdf', $package->id_colis) }}" 
                                               class="btn btn-sm btn-white border shadow-sm text-danger mr-1" 
                                               title="Générer Reçu PDF" target="_blank">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                            
                                            <a href="{{ route('admin.packages.show', $package->id_colis) }}" class="btn btn-sm btn-white border shadow-sm text-info mr-1">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            <a href="{{ route('admin.packages.edit', $package->id_colis) }}" class="btn btn-sm btn-white border shadow-sm text-warning mr-1">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form action="{{ route('admin.packages.destroy', $package->id_colis) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer définitivement ce colis ?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-white border shadow-sm text-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <img src="https://illustrations.popsy.co/gray/box.svg" alt="Vide" style="height: 150px;" class="mb-3 opacity-50">
                                        <p class="h5 text-muted font-weight-light">Aucun mouvement logistique enregistré.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($colis->hasPages())
                <div class="card-footer bg-white border-top-0 py-4 d-flex justify-content-center">
                    {!! $colis->appends(request()->query())->links() !!}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .bg-light-gray { background-color: #fcfcfc; }
    .font-weight-600 { font-weight: 600; }
    .btn-white { background: white; border-radius: 6px; }
    .btn-white:hover { background: #f8f9fa; }
    .table tbody tr:hover { background-color: rgba(13, 110, 253, 0.02); }
</style>
@endsection