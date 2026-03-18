@extends('layouts.admin') @section('content')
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
                    <form action="{{ route('packages.store') }}" method="POST">
                        @csrf
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="p-3 rounded-3" style="background: #2d3748;">
                                    <h6 class="text-uppercase small fw-bold mb-3 text-secondary">Coordoonées Clients</h6>
                                    
                                    <div class="mb-3">
                                        <label class="form-label small">Nom de l'expéditeur</label>
                                        <input type="text" name="nom_expediteur" class="form-control bg-dark text-white border-secondary" required placeholder="Nom complet">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small">Nom du destinataire</label>
                                        <input type="text" name="nom_destinataire" class="form-control bg-dark text-white border-secondary" required>
                                    </div>

                                    <div class="mb-0">
                                        <label class="form-label small">Téléphone Destinataire</label>
                                        <input type="tel" name="telephone_destinataire" class="form-control bg-dark text-white border-secondary" required placeholder="Ex: 6xx xxx xxx">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3 rounded-3" style="background: #2d3748;">
                                    <h6 class="text-uppercase small fw-bold mb-3 text-secondary">Détails de l'envoi</h6>
                                    
                                    <div class="mb-3">
                                        <label class="form-label small">Agence de départ</label>
                                        <select name="agence_id" class="form-select bg-dark text-white border-secondary" required>
                                            <option value="">Sélectionner l'agence...</option>
                                            @foreach($agencies as $agency)
                                                <option value="{{ $agency->id }}">{{ $agency->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="row">
                                        <div class="col-7 mb-3">
                                            <label class="form-label small">Type de colis</label>
                                            <select name="type_colis" class="form-select bg-dark text-white border-secondary">
                                                <option value="Standard">📦 Standard</option>
                                                <option value="Fragile">⚠️ Fragile</option>
                                                <option value="Express">⚡ Express</option>
                                            </select>
                                        </div>
                                        <div class="col-5 mb-3">
                                            <label class="form-label small">Poids (kg)</label>
                                            <input type="number" step="0.1" name="poids" class="form-control bg-dark text-white border-secondary" placeholder="0.0">
                                        </div>
                                    </div>

                                    <div class="mb-0">
                                        <label class="form-label small">Description du contenu</label>
                                        <textarea name="description" rows="1" class="form-control bg-dark text-white border-secondary" placeholder="Ex: Habits, Documents..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-end">
                            <a href="{{ route('packages.index') }}" class="btn btn-outline-secondary me-2 px-4">Annuler</a>
                            <button type="submit" class="btn btn-primary px-5 fw-bold">
                                <i class="fas fa-save me-2"></i>Valider l'enregistrement
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection