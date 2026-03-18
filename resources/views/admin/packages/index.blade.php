@extends('layouts.admin')

@section('page_title', 'Gestion des Colis')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    {{-- Header --}}
                    <div class="card-header bg-navy d-flex align-items-center">
                        <h3 class="card-title"><i class="fas fa-boxes mr-2"></i> Liste des Colis en Transit</h3>
                        <div class="card-tools ml-auto">
                            <a href="{{ route('packages.create') }}" class="btn btn-success btn-sm shadow-sm">
                                <i class="fas fa-plus-circle"></i> Nouveau Colis
                            </a>
                        </div>
                    </div>

                    {{-- Notifications --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show m-3">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h5><i class="icon fas fa-check"></i> Succès !</h5>
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="card-body p-0">
                        {{-- Filtres --}}
                        <div class="p-3 border-bottom bg-light">
                            <form action="{{ route('packages.index') }}" method="GET" class="row gx-2">
                                <div class="col-md-5 mb-2 mb-md-0">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                                        </div>
                                        <input type="text" name="search" class="form-control"
                                            placeholder="Code suivi, expéditeur ou destinataire..."
                                            value="{{ request('search') }}">
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2 mb-md-0">
                                    <select name="statut" class="form-control">
                                        <option value="">Tous les statuts</option>
                                        @foreach (['En attente', 'En transit', 'Arrivé', 'Livré', 'Annulé'] as $st)
                                            <option value="{{ $st }}"
                                                {{ request('statut') == $st ? 'selected' : '' }}>{{ $st }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-primary btn-block shadow-sm">
                                        <i class="fas fa-filter"></i> Filtrer les résultats
                                    </button>
                                </div>
                            </form>
                        </div>

                        {{-- Tableau --}}
                        <div class="table-responsive">
                            <table class="table table-hover table-striped text-nowrap mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-top-0">Code Suivi</th>
                                        <th class="border-top-0">Expéditeur & Destinataire</th>
                                        <th class="border-top-0">Agence Départ</th>
                                        <th class="border-top-0">Poids</th>
                                        <th class="border-top-0" style="width: 200px">Statut (MàJ)</th>
                                        <th class="border-top-0 text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($colis as $package)
                                        <tr>
                                            {{-- Code Suivi --}}
                                            <td class="align-middle">
                                                <span class="badge badge-dark p-2"
                                                    style="font-size: 0.9rem; letter-spacing: 0.5px;">
                                                    <i class="fas fa-barcode mr-1"></i> {{ $package->code_suivi }}
                                                </span>
                                            </td>

                                            {{-- Clients --}}
                                            <td class="align-middle">
                                                <div class="d-flex flex-column">
                                                    <span class="text-sm"><strong><i
                                                                class="fas fa-user-arrow-up text-muted mr-1"></i>De:</strong>
                                                        {{ $package->nom_expediteur }}</span>
                                                    <span class="text-sm text-primary"><strong><i
                                                                class="fas fa-user-arrow-down mr-1"></i>À:</strong>
                                                        {{ $package->nom_destinataire }}</span>
                                                </div>
                                            </td>

                                            {{-- Agence --}}
                                            <td class="align-middle text-muted">
                                                <i class="fas fa-map-marker-alt mr-1"></i>
                                                {{-- On remplace 'nom_agence' par 'nom' --}}
                                                ID: {{ $package->agence_depart }}
                                            </td>

                                            {{-- Poids --}}
                                            <td class="align-middle">
                                                <span class="badge badge-light border font-weight-bold">
                                                    {{ $package->poids }} kg
                                                </span>
                                            </td>

                                            {{-- Statut Auto-Submit --}}
                                            <td class="align-middle">
                                                <form action="{{ route('packages.updateStatus', $package->id_colis) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="statut" onchange="this.form.submit()"
                                                        class="form-control form-control-sm font-weight-bold 
                                                        {{ $package->statut == 'Livré'
                                                            ? 'text-success border-success'
                                                            : ($package->statut == 'En transit'
                                                                ? 'text-warning border-warning'
                                                                : ($package->statut == 'Annulé'
                                                                    ? 'text-danger border-danger'
                                                                    : 'text-primary border-primary')) }}">

                                                        <option value="En attente"
                                                            {{ $package->statut == 'En attente' ? 'selected' : '' }}>🕒 En
                                                            attente</option>
                                                        <option value="En transit"
                                                            {{ $package->statut == 'En transit' ? 'selected' : '' }}>🚚 En
                                                            transit</option>
                                                        <option value="Arrivé"
                                                            {{ $package->statut == 'Arrivé' ? 'selected' : '' }}>📍 Arrivé
                                                        </option>
                                                        <option value="Livré"
                                                            {{ $package->statut == 'Livré' ? 'selected' : '' }}>✅ Livré
                                                        </option>
                                                        <option value="Annulé"
                                                            {{ $package->statut == 'Annulé' ? 'selected' : '' }}>❌ Annulé
                                                        </option>
                                                    </select>
                                                </form>
                                            </td>

                                            {{-- Actions --}}
                                            <td class="text-center align-middle">
                                                <div class="btn-group shadow-sm">
                                                    <a href="{{ route('packages.pdf', $package->id_colis) }}"
                                                        class="btn btn-default btn-sm" title="Reçu PDF">
                                                        <i class="fas fa-file-pdf text-danger"></i>
                                                    </a>
                                                    <a href="{{ route('packages.show', $package->id_colis) }}"
                                                        class="btn btn-default btn-sm" title="Voir">
                                                        <i class="fas fa-eye text-info"></i>
                                                    </a>
                                                    <a href="{{ route('packages.edit', $package->id_colis) }}"
                                                        class="btn btn-default btn-sm" title="Modifier">
                                                        <i class="fas fa-edit text-warning"></i>
                                                    </a>
                                                    <form action="{{ route('packages.destroy', $package->id_colis) }}"
                                                        method="POST" class="d-inline"
                                                        onsubmit="return confirm('Confirmer la suppression définitive ?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-default btn-sm"
                                                            title="Supprimer">
                                                            <i class="fas fa-trash text-danger"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-5">
                                                <div class="text-muted">
                                                    <i class="fas fa-box-open fa-4x mb-3 text-light"></i>
                                                    <p class="h5">Aucun colis correspondant</p>
                                                    <p class="text-sm">Essayez de modifier vos filtres ou créez un nouveau
                                                        colis.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Pagination --}}
                    @if ($colis->hasPages())
                        <div class="card-footer bg-white border-top">
                            <div class="d-flex justify-content-center">
                                {!! $colis->appends(request()->query())->links() !!}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
