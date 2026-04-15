@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0" style="background: #1a202c; color: white; border-radius: 15px;">
                <div class="card-header bg-transparent border-secondary py-3">
                    <h4 class="mb-0 fw-bold text-primary">
                        <i class="fas fa-plus-circle me-2"></i>Enregistrer un nouveau colis
                    </h4>
                </div>
                
                <div class="card-body p-4">
                    {{-- Affichage des erreurs de validation --}}
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-radius: 10px;">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.packages.store') }}" method="POST" id="packageForm">
                        @csrf
                        
                        <div class="row g-4">
                            {{-- SECTION CLIENTS --}}
                            <div class="col-md-6">
                                <div class="p-3 rounded-3 h-100" style="background: #2d3748;">
                                    <h6 class="text-uppercase small fw-bold mb-3 text-info">
                                        <i class="fas fa-user-friends me-2"></i>Coordonnées Clients
                                    </h6>
                                    
                                    {{-- Expéditeur --}}
                                    <div class="mb-3">
                                        <label class="form-label small">Nom de l'expéditeur</label>
                                        <input type="text" name="nom_expediteur" class="form-control bg-dark text-white border-secondary shadow-none" required placeholder="Nom complet de l'envoyeur" value="{{ old('nom_expediteur') }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small">Téléphone de l'Expéditeur</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-secondary border-secondary text-white">+237</span>
                                            <input type="tel" name="telephone_expediteur" class="form-control bg-dark text-white border-secondary shadow-none" required placeholder="6xx xxx xxx" value="{{ old('telephone_expediteur') }}">
                                        </div>
                                    </div>

                                    <hr class="border-secondary my-3">

                                    {{-- Destinataire --}}
                                    <div class="mb-3">
                                        <label class="form-label small">Nom du destinataire</label>
                                        <input type="text" name="nom_destinataire" class="form-control bg-dark text-white border-secondary shadow-none" required placeholder="Qui reçoit le colis ?" value="{{ old('nom_destinataire') }}">
                                    </div>

                                    <div class="mb-0">
                                        <label class="form-label small">Téléphone du Destinataire</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-secondary border-secondary text-white">+237</span>
                                            <input type="tel" name="telephone_destinataire" class="form-control bg-dark text-white border-secondary shadow-none" required placeholder="6xx xxx xxx" value="{{ old('telephone_destinataire') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- SECTION LOGISTIQUE --}}
                            <div class="col-md-6">
                                <div class="p-3 rounded-3 h-100" style="background: #2d3748;">
                                    <h6 class="text-uppercase small fw-bold mb-3 text-info">
                                        <i class="fas fa-shipping-fast me-2"></i>Détails de l'envoi
                                    </h6>
                                    
                                    <div class="mb-3">
                                        <label class="form-label small">Agence de départ</label>
                                        <select name="agence_depart" class="form-select bg-dark text-white border-secondary shadow-none" required>
                                            <option value="" selected disabled>Choisir l'agence d'origine...</option>
                                            @foreach($agencies as $agency)
                                                {{-- Adaptation dynamique de l'ID selon ta structure --}}
                                                <option value="{{ $agency->id ?? $agency->id_agence }}" {{ old('agence_depart') == ($agency->id ?? $agency->id_agence) ? 'selected' : '' }}>
                                                    {{ $agency->nom ?? $agency->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="row">
                                        <div class="col-7 mb-3">
                                            <label class="form-label small">Type de colis</label>
                                            <select name="type_colis" id="type_colis" class="form-select bg-dark text-white border-secondary shadow-none">
                                                <option value="Standard" data-factor="1000">📦 Standard</option>
                                                <option value="Fragile" data-factor="1500">⚠️ Fragile (+50%)</option>
                                                <option value="Express" data-factor="2000">⚡ Express (Double)</option>
                                            </select>
                                        </div>
                                        <div class="col-5 mb-3">
                                            <label class="form-label small">Poids (kg)</label>
                                            <input type="number" step="0.1" name="poids" id="poids" class="form-control bg-dark text-white border-secondary shadow-none" placeholder="1.0" value="{{ old('poids', 1) }}">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small text-warning font-weight-bold">Prix Estimé (FCFA)</label>
                                        {{-- Le champ prix doit être envoyé au serveur, donc on retire 'readonly' ou on s'assure qu'il est bien transmis --}}
                                        <input type="number" name="prix" id="prix" class="form-control bg-dark text-warning border-warning shadow-none fw-bold" value="{{ old('prix', 1000) }}">
                                    </div>

                                    <div class="mb-0">
                                        <label class="form-label small">Description du contenu</label>
                                        <textarea name="description" rows="2" class="form-control bg-dark text-white border-secondary shadow-none" placeholder="Ex: Vêtements, Électronique...">{{ old('description') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ACTIONS --}}
                        <div class="mt-4 d-flex justify-content-end align-items-center">
                            <a href="{{ route('admin.packages.index') }}" class="btn btn-link text-secondary me-3 text-decoration-none">
                                <i class="fas fa-arrow-left me-1"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-primary px-5 py-2 fw-bold shadow">
                                <i class="fas fa-save me-2"></i>Enregistrer le Colis
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT POUR LE CALCUL DYNAMIQUE --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const poidsInput = document.getElementById('poids');
        const typeSelect = document.getElementById('type_colis');
        const prixInput = document.getElementById('prix');

        function calculerPrix() {
            const poids = parseFloat(poidsInput.value) || 0;
            const facteur = typeSelect.options[typeSelect.selectedIndex].getAttribute('data-factor');
            const total = Math.round(poids * facteur);
            prixInput.value = total;
        }

        poidsInput.addEventListener('input', calculerPrix);
        typeSelect.addEventListener('change', calculerPrix);
    });
</script>
@endsection