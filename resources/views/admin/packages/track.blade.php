@extends('layouts.app')

@section('content')
    <div class="text-center mb-5">
        <h1 class="display-5">🔍 Suivi de Colis</h1>
        <p class="text-muted">Entrez votre code de suivi pour localiser votre envoi.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <form action="/suivi" method="GET" class="mb-5">
                <div class="input-group input-group-lg shadow-sm">
                    <input type="text" name="code" class="form-control" placeholder="Ex: TE-2026-JJH9" required>
                    <button class="btn btn-primary px-4" type="submit">Rechercher</button>
                </div>
            </form>

            @if(isset($package))
                <div class="card shadow border-success animate__animated animate__fadeIn">
                    <div class="card-header bg-success text-white d-flex justify-content-between">
                        <span>Colis Trouvé !</span>
                        <strong>{{ $package->tracking_code }}</strong>
                    </div>
                    <div class="card-body text-center py-4">
                        <h4 class="card-title">{{ $package->description }}</h4>
                        <hr>
                        <p class="mb-1 text-muted">Statut Actuel :</p>
                        <h3 class="text-primary mb-4">{{ $package->status }}</h3>
                        <div class="text-muted small">Poids : {{ $package->weight }} kg</div>
                    </div>
                </div>
            @elseif(request()->has('code'))
                <div class="alert alert-danger shadow-sm">
                    ⚠️ Désolé, le code <strong>{{ request('code') }}</strong> ne correspond à aucun colis.
                </div>
            @endif
        </div>
    </div>
@endsection
