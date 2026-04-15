@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    {{-- Bouton pour retourner à la liste --}}
    <div class="mb-4">
        <a href="{{ route('admin.packages.index') }}" class="btn btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left mr-1"></i> Retour à la gestion des colis
        </a>
    </div>

    <div class="card shadow-lg border-0" style="border-radius: 15px;">
        <div class="card-header bg-warning py-3" style="border-radius: 15px 15px 0 0;">
            <h3 class="card-title text-dark font-weight-bold mb-0">
                <i class="fas fa-edit mr-2"></i> Modifier le colis #{{ $package->code_suivi }}
            </h3>
        </div>

        <form action="{{ route('admin.packages.update', $package->id_colis) }}" method="POST">
            @csrf
            @method('PUT') {{-- Indispensable pour la mise à jour dans Laravel --}}

            <div class="card-body p-4">
                {{-- Affichage des erreurs --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row">
                    {{-- Section Expéditeur --}}
                    <div class="col-md-6 border-right">
                        <h5 class="text-primary border-bottom pb-2 mb-3">Informations Expéditeur</h5>
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Nom Expéditeur</label>
                            <input type="text" name="nom_expediteur" class="form-control shadow-sm" value="{{ old('nom_expediteur', $package->nom_expediteur) }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Téléphone Expéditeur</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light">+237</span>
                                </div>
                                <input type="text" name="telephone_expediteur" class="form-control shadow-sm" value="{{ old('telephone_expediteur', $package->telephone_expediteur) }}" required>
                            </div>
                        </div>
                    </div>

                    {{-- Section Destinataire --}}
                    <div class="col-md-6">
                        <h5 class="text-success border-bottom pb-2 mb-3">Informations Destinataire</h5>
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Nom Destinataire</label>
                            <input type="text" name="nom_destinataire" class="form-control shadow-sm" value="{{ old('nom_destinataire', $package->nom_destinataire) }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Téléphone Destinataire</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light">+237</span>
                                </div>
                                <input type="text" name="telephone_destinataire" class="form-control shadow-sm" value="{{ old('telephone_destinataire', $package->telephone_destinataire) }}" required>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                {{-- Section Logistique --}}
                <div class="row mt-3">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="font-weight-bold">Poids (kg)</label>
                            <input type="number" step="0.1" name="poids" class="form-control shadow-sm" value="{{ old('poids', $package->poids) }}" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="font-weight-bold">Agence de départ</label>
                            <select name="agence_depart" class="form-control shadow-sm" required>
                                @foreach($agencies as $agency)
                                    <option value="{{ $agency->id ?? $agency->id_agence }}" 
                                        {{ (old('agence_depart', $package->agence_depart) == ($agency->id ?? $agency->id_agence)) ? 'selected' : '' }}>
                                        {{ $agency->nom ?? $agency->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="font-weight-bold">Statut du colis</label>
                            <select name="statut" class="form-control shadow-sm font-weight-bold text-primary">
                                @foreach(['En attente', 'En transit', 'Arrivé', 'Livré', 'Annulé'] as $status)
                                    <option value="{{ $status }}" {{ old('statut', $package->statut) == $status ? 'selected' : '' }}>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="font-weight-bold text-danger">Prix de la prestation (FCFA)</label>
                            <input type="number" name="prix" class="form-control shadow-sm border-danger" value="{{ old('prix', $package->prix) }}" required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-light text-right py-3" style="border-radius: 0 0 15px 15px;">
                <button type="submit" class="btn btn-warning btn-lg px-5 shadow-sm font-weight-bold">
                    <i class="fas fa-save mr-2"></i> Mettre à jour le colis
                </button>
            </div>
        </form>
    </div>
</div>
@endsection