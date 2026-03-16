@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    {{-- Bouton pour retourner à la liste --}}
    <div class="mb-3">
        <a href="{{ route('packages.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour à la gestion des colis
        </a>
    </div>

    <div class="card card-warning">
        <div class="card-header">
            <h3 class="card-title">Modifier le colis #{{ $package->code_suivi }}</h3>
        </div>

        <form action="{{ route('packages.update', $package->id_colis) }}" method="POST">
            @csrf
            @method('PUT') {{-- Indispensable pour la mise à jour dans Laravel --}}

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nom Expéditeur</label>
                            <input type="text" name="nom_expediteur" class="form-control" value="{{ $package->nom_expediteur }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nom Destinataire</label>
                            <input type="text" name="nom_destinataire" class="form-control" value="{{ $package->nom_destinataire }}" required>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Poids (kg)</label>
                            <input type="number" name="poids" class="form-control" value="{{ $package->poids }}" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Agence de départ</label>
                            <select name="id_agence" class="form-control">
                                @foreach($agencies as $agency)
                                    <option value="{{ $agency->id }}" {{ $package->id_agence == $agency->id ? 'selected' : '' }}>
                                        {{ $agency->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Statut</label>
                            <select name="statut" class="form-control">
                                <option value="En attente" {{ $package->statut == 'En attente' ? 'selected' : '' }}>En attente</option>
                                <option value="En Transit" {{ $package->statut == 'En Transit' ? 'selected' : '' }}>En Transit</option>
                                <option value="Arrivé" {{ $package->statut == 'Arrivé' ? 'selected' : '' }}>Arrivé</option>
                                <option value="Livré" {{ $package->statut == 'Livré' ? 'selected' : '' }}>Livré</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer text-right">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save"></i> Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
