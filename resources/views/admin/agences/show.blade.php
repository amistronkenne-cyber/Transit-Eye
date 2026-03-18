@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-navy">
            <h3 class="card-title"><i class="fas fa-building mr-2"></i> Détails de l'Agence</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Nom :</strong> {{ $agence->name }}</p>
                    <p><strong>Ville :</strong> {{ $agence->city }}</p>
                    <p><strong>Adresse :</strong> {{ $agence->address ?? 'Non renseignée' }}</p>
                </div>
                <div class="col-md-6">
                    {{-- Ligne 25 (La source de l'erreur) --}}
                    <p><strong>Date d'enregistrement :</strong> 
                        {{ $agence->created_at ? $agence->created_at->format('d/m/Y à H:i') : 'Inconnue' }}
                    </p>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route('agences.index') }}" class="btn btn-secondary">Retour à la liste</a>
            <a href="{{ route('agences.edit', $agence->id) }}" class="btn btn-warning">Modifier</a>
        </div>
    </div>
</div>
@endsection