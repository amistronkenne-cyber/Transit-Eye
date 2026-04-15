@extends('layouts.admin')

@section('content')
    <div class="container-fluid pt-4">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card card-outline card-success shadow">
                    <div class="card-header">
                        <h3 class="card-title text-bold"><i class="fas fa-shipping-fast mr-2"></i> Enregistrement d'un nouveau Colis</h3>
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

                    <form action="{{ route('agent.packages.store') }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Numéro de Suivi</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                                            </div>
                                            <input type="text" class="form-control" value="AUTO-GÉNÉRÉ" readonly>
                                        </div>
                                        <small class="text-muted">Format final : TE-2026-XXXXXX</small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Agence de Destination</label>
                                        {{-- MODIFICATION : name="agence_destination" pour correspondre à la DB --}}
                                        <select name="agence_destination"
                                            class="form-control @error('agence_destination') is-invalid @enderror" required>
                                            <option value="">-- Choisir la destination au Cameroun --</option>
                                            @foreach ($agences as $agence)
                                                <option value="{{ $agence->id }}" {{ old('agence_destination') == $agence->id ? 'selected' : '' }}>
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
                                <div class="col-md-6">
                                    <div class="card card-light shadow-sm">
                                        <div class="card-header">
                                            <h3 class="card-title font-weight-bold">Expéditeur</h3>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Nom complet</label>
                                                <input type="text" name="nom_expediteur" class="form-control"
                                                    value="{{ old('nom_expediteur') }}" placeholder="Celui qui envoie" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Téléphone de l'expéditeur</label>
                                                <input type="text" name="telephone_expediteur" class="form-control"
                                                    value="{{ old('telephone_expediteur') }}" placeholder="Ex: 6XXXXXXXX" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="card card-light shadow-sm">
                                        <div class="card-header">
                                            <h3 class="card-title font-weight-bold">Destinataire</h3>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Nom complet</label>
                                                <input type="text" name="nom_destinataire" class="form-control"
                                                    value="{{ old('nom_destinataire') }}" placeholder="Celui qui reçoit" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Téléphone du destinataire</label>
                                                <input type="text" name="telephone_destinataire" class="form-control"
                                                    value="{{ old('telephone_destinataire') }}" placeholder="Ex: 6XXXXXXXX" required>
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
                                            <option value="Standard" {{ old('type_colis') == 'Standard' ? 'selected' : '' }}>Standard</option>
                                            <option value="Fragile" {{ old('type_colis') == 'Fragile' ? 'selected' : '' }}>Fragile</option>
                                            <option value="Document" {{ old('type_colis') == 'Document' ? 'selected' : '' }}>Document</option>
                                            <option value="Électronique" {{ old('type_colis') == 'Électronique' ? 'selected' : '' }}>Électronique</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Poids estimé (kg)</label>
                                        <input type="number" step="0.1" name="poids" class="form-control"
                                            value="{{ old('poids') }}" placeholder="0.0" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Prix de la course (FCFA)</label>
                                        <input type="number" name="prix" class="form-control" 
                                            value="{{ old('prix') }}" placeholder="Ex: 2500" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Description du contenu (Optionnel)</label>
                                <textarea name="description" class="form-control" rows="2" placeholder="Ex: Contient des vêtements...">{{ old('description') }}</textarea>
                            </div>
                        </div>

                        <div class="card-footer text-right bg-white">
                            <a href="{{ route('agent.packages.index') }}" class="btn btn-default shadow-sm">Annuler</a>
                            <button type="submit" class="btn btn-success px-4 font-weight-bold shadow-sm">
                                <i class="fas fa-check-circle mr-1"></i> Enregistrer le colis
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection