@extends('layouts.admin')

@section('page_title', 'Modifier l\'Agence')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-edit mr-2"></i> Modifier l'agence : {{ $agence->name }}</h3>
            </div>
            
            <form action="{{ route('agences.update', $agence->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- Indispensable pour la modification en Laravel --}}
                
                <div class="card-body">
                    <div class="form-group">
                        <label for="name">Nom de l'Agence</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" value="{{ old('name', $agence->name) }}" required>
                        @error('name')
                            <span class="error invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="city">Ville</label>
                        <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" id="city" value="{{ old('city', $agence->city) }}" required>
                        @error('city')
                            <span class="error invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="address">Adresse Email / Contact</label>
                        <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" id="address" value="{{ old('address', $agence->address) }}" required>
                        @error('address')
                            <span class="error invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="card-footer text-right">
                    <a href="{{ route('agences.index') }}" class="btn btn-default">Annuler</a>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-sync-alt mr-1"></i> Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection