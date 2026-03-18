@extends('layouts.admin')

@section('page_title', 'Liste des Agences')

@section('content')
    <div class="container-fluid">
        {{-- Message de succès --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="icon fas fa-check-circle mr-2"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="card shadow-sm">
            {{-- Header avec style Navy --}}
            <div class="card-header bg-navy d-flex align-items-center">
                <h3 class="card-title mb-0"><i class="fas fa-map-marked-alt mr-2"></i> Registre des Agences Partenaires</h3>
                <div class="card-tools ml-auto">
                    <a href="{{ route('agences.create') }}" class="btn btn-success btn-sm shadow-sm">
                        <i class="fas fa-plus-circle"></i> Ajouter une Agence
                    </a>
                </div>
            </div>

            <div class="card-body p-0">
                {{-- Tableau --}}
                <div class="table-responsive">
                    <table class="table table-hover table-striped text-nowrap mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 80px" class="text-center border-top-0">ID</th>
                                <th class="border-top-0">Nom de l'Agence</th>
                                <th class="border-top-0">Ville / Localisation</th>
                                <th style="width: 180px" class="text-center border-top-0">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($agences as $agence)
                                <tr>
                                    {{-- ID --}}
                                    <td class="text-center align-middle font-weight-bold text-muted">
                                        #{{ $agence->id }}
                                    </td>

                                    {{-- Nom Agence --}}
                                    <td class="align-middle">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary-soft rounded-circle p-2 mr-3 text-primary text-center" style="width: 35px; background: rgba(0,123,255,0.1)">
                                                <i class="fas fa-building"></i>
                                            </div>
                                            <span class="text-uppercase font-weight-bold" style="letter-spacing: 0.5px;">
                                                {{ $agence->name }}
                                            </span>
                                        </div>
                                    </td>

                                    {{-- Ville --}}
                                    <td class="align-middle text-muted">
                                        <i class="fas fa-map-marker-alt text-danger mr-1"></i>
                                        {{ $agence->city }}
                                    </td>

                                    {{-- Actions (Style harmonisé avec Colis) --}}
                                    <td class="text-center align-middle">
                                        <div class="btn-group shadow-sm">
                                            {{-- Bouton Voir --}}
                                            <a href="{{ route('agences.show', $agence->id) }}" class="btn btn-default btn-sm" title="Voir les détails">
                                                <i class="fas fa-eye text-info"></i>
                                            </a>

                                            {{-- Bouton Modifier --}}
                                            <a href="{{ route('agences.edit', $agence->id) }}" class="btn btn-default btn-sm" title="Modifier">
                                                <i class="fas fa-edit text-warning"></i>
                                            </a>

                                            {{-- Bouton Supprimer --}}
                                            <form action="{{ route('agences.destroy', $agence->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Attention : Supprimer cette agence peut affecter les colis liés. Confirmer ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-default btn-sm" title="Supprimer">
                                                    <i class="fas fa-trash text-danger"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-store-slash fa-3x mb-3 text-light"></i>
                                            <p class="h5">Aucune agence trouvée</p>
                                            <p class="text-sm">Cliquez sur le bouton vert pour en ajouter une.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Pagination (Optionnelle si tu as beaucoup d'agences) --}}
            @if(method_exists($agences, 'hasPages') && $agences->hasPages())
                <div class="card-footer bg-white border-top">
                    <div class="d-flex justify-content-center">
                        {!! $agences->links() !!}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection