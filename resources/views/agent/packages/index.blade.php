@extends('layouts.admin')

@section('content')
    <div class="container-fluid pt-4">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h1 class="h4 text-gray-800 font-weight-bold">
                    <i class="fas fa-boxes mr-2"></i>Tableau de Bord des Colis
                </h1>
                <a href="{{ route('agent.packages.create') }}" class="btn btn-success shadow-sm">
                    <i class="fas fa-plus-circle mr-1"></i> Nouveau Colis
                </a>
            </div>
        </div>

        <div class="card shadow border-0">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0" style="font-size: 1.1rem;">Liste des Expéditions</h3>
                <div class="card-tools">
                    <span class="badge badge-light p-2">{{ $colis->total() }} Colis enregistrés</span>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-uppercase font-weight-bold" style="font-size: 0.8rem;">
                            <tr>
                                <th class="pl-4">Tracking</th>
                                <th>Destinataire</th>
                                <th>Destination</th>
                                <th>Détails Flux</th>
                                <th>Statut</th>
                                <th class="text-center pr-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($colis as $item)
                                <tr>
                                    <td class="pl-4">
                                        <span class="badge badge-info py-2 px-3 shadow-sm" style="font-family: monospace;">
                                            {{ $item->code_suivi }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="font-weight-bold text-dark">{{ $item->nom_destinataire }}</span>
                                            <small class="text-muted"><i class="fas fa-phone-alt mr-1"></i>{{ $item->telephone_destinataire }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="badge badge-outline-danger border border-danger text-danger px-2">
                                            <i class="fas fa-map-marker-alt mr-1"></i>
                                            {{ $item->agenceDestination->name ?? 'N/A' }}
                                        </div>
                                    </td>
                                    <td>
                                        <small class="d-block text-muted text-uppercase" style="font-size: 0.7rem;">Poids: <strong>{{ $item->poids }} kg</strong></small>
                                        <span class="text-primary font-weight-bold">{{ number_format($item->prix, 0, '.', ' ') }} FCFA</span>
                                    </td>
                                    <td>
                                        @php
                                            $badgeClass = match ($item->statut) {
                                                'En attente' => 'warning',
                                                'En cours', 'En transit' => 'primary',
                                                'Livré' => 'success',
                                                default => 'secondary',
                                            };
                                        @endphp
                                        <span class="badge badge-{{ $badgeClass }} badge-pill px-3 py-1 shadow-sm">
                                            <i class="fas fa-circle mr-1" style="font-size: 0.5rem;"></i> {{ $item->statut }}
                                        </span>
                                    </td>
                                    <td class="text-center pr-4">
                                        <div class="btn-group shadow-sm border rounded">
                                            {{-- BOUTON VOIR (DETAILS) --}}
                                            <a href="{{ route('agent.packages.show', ['package' => $item->id_colis]) }}" 
                                               class="btn btn-sm btn-light text-info" title="Voir les détails">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            {{-- BOUTON IMPRIMER --}}
                                            <a href="{{ route('agent.packages.print', ['package' => $item->id_colis]) }}" 
                                               target="_blank" class="btn btn-sm btn-light text-secondary" title="Imprimer le ticket">
                                                <i class="fas fa-print"></i>
                                            </a>

                                            {{-- BOUTON MODIFIER --}}
                                            <a href="{{ route('agent.packages.edit', ['package' => $item->id_colis]) }}" 
                                               class="btn btn-sm btn-light text-primary" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            {{-- BOUTON SUPPRIMER (UNIQUEMENT SI EN ATTENTE) --}}
                                            @if($item->statut === 'En attente')
                                                <form action="{{ route('agent.packages.destroy', ['package' => $item->id_colis]) }}" 
                                                      method="POST" 
                                                      onsubmit="return confirm('Attention ! Souhaitez-vous vraiment supprimer ce colis ({{ $item->code_suivi }}) ?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-light text-danger" title="Supprimer">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <img src="{{ asset('dist/img/empty-box.png') }}" alt="Vide" style="width: 80px; opacity: 0.3;">
                                        <p class="text-muted mt-3 italic">Aucun colis n'a été trouvé dans votre agence.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($colis->hasPages())
                <div class="card-footer bg-white border-top">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">Affichage de {{ $colis->firstItem() }} à {{ $colis->lastItem() }} sur {{ $colis->total() }} colis</small>
                        <div>{{ $colis->links() }}</div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection