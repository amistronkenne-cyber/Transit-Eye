@extends('layouts.admin')

@section('page_title', 'Liste des Agences')

@section('content')
    {{-- Message de succès après un ajout, une modif ou une suppression --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="icon fas fa-check"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-navy">
            <h3 class="card-title">Registre des Agences Partenaires</h3>
            <div class="card-tools">
                <a href="{{ route('agences.create') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-plus-circle"></i> Ajouter une Agence
                </a>
            </div>
        </div>

        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 80px" class="text-center">ID</th>
                        <th>Nom de l'Agence</th>
                        <th>Ville / Localisation</th>
                        <th style="width: 150px" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($agences as $agence)
                        <tr>
                            <td class="text-center font-weight-bold">#{{ $agence->id }}</td>
                            <td>
                                <i class="fas fa-building text-primary mr-2"></i>
                                <span class="text-uppercase font-weight-bold">{{ $agence->name }}</span>
                            </td>
                            <td>
                                <i class="fas fa-map-marker-alt text-danger mr-2"></i>
                                {{ $agence->city }}
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="{{ route('agences.show', $agence->id) }}" class="btn btn-info btn-sm" title="Voir détails">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('agences.edit', $agence->id) }}" class="btn btn-warning btn-sm" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('agences.destroy', $agence->id) }}" method="POST"
                                          class="d-inline" onsubmit="return confirm('Voulez-vous vraiment supprimer cette agence ?');">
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
                            <td colspan="4" class="text-center py-4 text-muted">
                                <i class="fas fa-info-circle mr-1"></i> Aucune agence enregistrée pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection