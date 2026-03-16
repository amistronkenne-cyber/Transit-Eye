@extends('layouts.admin')

@section('content')
    <div class="card card-success">
        <div class="card-header">
            <h3 class="card-title">Enregistrer une nouvelle expédition - Transit-Eye</h3>
        </div>

        {{-- Affichage des erreurs de validation --}}
        @if ($errors->any())
            <div class="alert alert-danger mt-3 mx-3">
                <strong>Attention !</strong> Le colis n'a pas pu être enregistré :
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('packages.store') }}" method="POST">
            @csrf
            <div class="card-body">
                {{-- SECTION 1 : INFORMATIONS DE SUIVI ET AGENCE --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Code de Suivi</label>
                            <input type="text" class="form-control" value="Génération automatique..." readonly
                                style="background-color: #e9ecef;">
                            <small class="text-muted">Le code unique (ex: TE-2026-XXXX) sera créé à la validation.</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Agence de départ</label>
                            <select name="id_agence" class="form-control" required>
                                <option value="">-- Choisir une agence --</option>
                                @foreach ($agencies as $agency)
                                    <option value="{{ $agency->id }}">{{ $agency->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <hr> {{-- Séparateur visuel --}}

                {{-- SECTION 2 : EXPÉDITEUR ET DESTINATAIRE --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Nom de l'Expéditeur</label>
                            <input type="text" name="nom_expediteur" class="form-control" placeholder="Nom complet de l'envoyeur" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><i class="fas fa-user-tag"></i> Nom du Destinataire</label>
                            <input type="text" name="nom_destinataire" class="form-control" placeholder="Nom complet du receveur" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><i class="fas fa-phone"></i> Téléphone du Destinataire</label>
                            <input type="text" name="telephone_destinataire" class="form-control" placeholder="+237 ..." required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><i class="fas fa-calendar-alt"></i> Date d'envoi</label>
                            <input type="datetime-local" name="date_envoi" class="form-control"
                                value="{{ date('Y-m-d\TH:i') }}">
                        </div>
                    </div>
                </div>

                <hr> {{-- Séparateur visuel --}}

                {{-- SECTION 3 : DÉTAILS DU COLIS --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Type de colis</label>
                            <select name="id_type" class="form-control" required>
                                <option value="">-- Choisir le type --</option>
                                <option value="1">Document / Lettre</option>
                                <option value="2">Colis standard</option>
                                <option value="3">Fragile</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Poids (kg)</label>
                            <input type="number" step="0.01" name="poids" class="form-control" placeholder="0.00"
                                required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Description du contenu</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Détails sur le contenu du colis..."></textarea>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check"></i> Valider l'expédition
                </button>
                <a href="{{ route('packages.index') }}" class="btn btn-default float-right">Annuler</a>
            </div>
        </form>
    </div>
@endsection
