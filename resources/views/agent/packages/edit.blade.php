@extends('layouts.admin')

@section('content')
    <div class="container-fluid pt-4">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card card-outline card-primary shadow">
                    <div class="card-header">
                        <h3 class="card-title text-bold">
                            <i class="fas fa-edit mr-2"></i> Modifier le Colis : {{ $package->code_suivi }}
                        </h3>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger mx-3 mt-3">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('agent.packages.update', $package) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Numéro de Suivi (Non modifiable)</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                            </div>
                                            <input type="text" class="form-control bg-light" value="{{ $package->code_suivi }}" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Agence de Destination</label>
                                        <select name="agence_destination"
                                            class="form-control @error('agence_destination') is-invalid @enderror" required>
                                            <option value="">Sélectionner une agence</option>
                                            @foreach ($agences as $agence)
                                                <option value="{{ $agence->id }}" 
                                                    {{ (old('agence_destination', $package->agence_destination) == $agence->id) ? 'selected' : '' }}>
                                                    {{ $agence->name }} ({{ $agence->city }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('agence_destination')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                {{-- Section Expéditeur --}}
                                <div class="col-md-6">
                                    <div class="card card-light shadow-sm">
                                        <div class="card-header">
                                            <h3 class="card-title font-weight-bold">Expéditeur</h3>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Nom complet</label>
                                                <input type="text" name="nom_expediteur" class="form-control"
                                                    value="{{ old('nom_expediteur', $package->nom_expediteur) }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Téléphone</label>
                                                <input type="text" name="telephone_expediteur" class="form-control"
                                                    value="{{ old('telephone_expediteur', $package->telephone_expediteur) }}" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Section Destinataire --}}
                                <div class="col-md-6">
                                    <div class="card card-light shadow-sm">
                                        <div class="card-header">
                                            <h3 class="card-title font-weight-bold">Destinataire</h3>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Nom complet</label>
                                                <input type="text" name="nom_destinataire" class="form-control"
                                                    value="{{ old('nom_destinataire', $package->nom_destinataire) }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Téléphone</label>
                                                <input type="text" name="telephone_destinataire" class="form-control"
                                                    value="{{ old('telephone_destinataire', $package->telephone_destinataire) }}" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Type de Colis</label>
                                        <select name="type_colis" class="form-control" required>
                                            @foreach(['Standard', 'Fragile', 'Document', 'Électronique'] as $type)
                                                <option value="{{ $type }}" {{ old('type_colis', $package->type_colis) == $type ? 'selected' : '' }}>
                                                    {{ $type }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Poids (kg)</label>
                                        <input type="number" step="0.1" name="poids" class="form-control"
                                            value="{{ old('poids', $package->poids) }}" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Prix (FCFA)</label>
                                        <input type="number" name="prix" class="form-control" 
                                            value="{{ old('prix', $package->prix) }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Description / État du colis</label>
                                <textarea name="description" class="form-control" rows="2">{{ old('description', $package->description) }}</textarea>
                            </div>
                        </div>

                        <div class="card-footer text-right bg-white">
                            <a href="{{ route('agent.packages.index') }}" class="btn btn-default shadow-sm">Annuler</a>
                            <button type="submit" class="btn btn-primary px-4 font-weight-bold shadow-sm">
                                <i class="fas fa-save mr-1"></i> Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection