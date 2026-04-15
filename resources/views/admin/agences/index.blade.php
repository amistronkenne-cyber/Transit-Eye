@extends('layouts.admin')

@section('page_title', 'Registre des Agences')

@section('content')
<div class="container-fluid pt-3">
    

    <div class="card shadow border-0">
        <div class="card-header bg-navy py-3 d-flex align-items-center justify-content-between">
            <h3 class="card-title m-0 font-weight-bold">
                <i class="fas fa-map-marked-alt mr-2"></i> Registre des Agences Partenaires
            </h3>
            <a href="{{ route('admin.agences.create') }}" class="btn btn-success btn-sm px-3 shadow-sm">
                <i class="fas fa-plus-circle mr-1"></i> Ajouter une Agence
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 border-0 text-muted small text-uppercase">ID</th>
                            <th class="border-0 text-muted small text-uppercase">Informations Agence</th>
                            <th class="border-0 text-muted small text-uppercase">Localisation</th>
                            <th class="border-0 text-center text-muted small text-uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($agences as $agence)
                            <tr>
                                <td class="px-4 py-3 font-weight-bold text-secondary">#{{ $agence->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-soft-primary p-2 rounded mr-3 text-navy border">
                                            <i class="fas fa-building"></i>
                                        </div>
                                        <div>
                                            <div class="font-weight-bold text-dark mb-0">{{ $agence->name }}</div>
                                            <small class="text-muted"><i class="fas fa-phone-alt mr-1"></i> {{ $agence->phone ?? 'Aucun contact' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-pill bg-light border text-dark px-3 py-2">
                                        <i class="fas fa-map-marker-alt text-danger mr-1"></i> {{ $agence->city }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    {{-- BLOC ACTIONS CORRIGÉ --}}
                                    <div class="btn-group shadow-sm rounded border">
                                        {{-- Bouton Détail --}}
                                        <a href="{{ route('admin.agences.show', $agence->id) }}" class="btn btn-white btn-sm text-info border-right" title="Voir les détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        {{-- Bouton Modifier --}}
                                        <a href="{{ route('admin.agences.edit', $agence->id) }}" class="btn btn-white btn-sm text-warning border-right" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        {{-- Bouton Supprimer --}}
                                        <form action="{{ route('admin.agences.destroy', $agence->id) }}" method="POST" onsubmit="return confirm('Supprimer cette agence ?');" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-white btn-sm text-danger" title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/4076/4076549.png" width="80" class="mb-3 opacity-50">
                                    <p class="h5 text-muted">Aucune agence enregistrée</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if (method_exists($agences, 'hasPages') && $agences->hasPages())
            <div class="card-footer bg-white border-top py-3">
                <div class="d-flex justify-content-center text-sm">
                    {{ $agences->links() }}
                </div>
            </div>
        @endif
    </div>
</div>

<style>
    .bg-soft-primary { background-color: #eef2f7; }
    .bg-navy { background-color: #001f3f; }
    .btn-white { background-color: #fff; color: #444; border: none; }
    .btn-white:hover { background-color: #f8f9fa; color: #000; }
</style>
@endsection