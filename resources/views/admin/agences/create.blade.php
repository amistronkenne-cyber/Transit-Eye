@extends('layouts.admin')

@section('page_title', 'Ajouter une Agence')

@section('content')
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-plus-circle mr-2"></i> Nouvelle Agence</h3>
                </div>

                <form action="{{ route('agences.store') }}" method="POST">
                    @csrf
                    <div class="card-body">

                        <div class="form-group">
                            <label for="name">Nom de l'Agence</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                id="name" placeholder="Ex: Generale Express" value="{{ old('name') }}" required>
                            @error('name')
                                <span class="error invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="city">Ville</label>
                            <input type="text" name="city" class="form-control @error('city') is-invalid @enderror"
                                id="city" placeholder="Ex: Douala" value="{{ old('city') }}" required>
                            @error('city')
                                <span class="error invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="address">Adresse Email</label>
                            <input type="text" name="address" class="form-control @error('address') is-invalid @enderror"
                                id="address" placeholder="Ex: agence@gmail.com" value="{{ old('address') }}" required>
                            @error('address')
                                <span class="error invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    <div class="card-footer text-right">
                        <a href="{{ route('agences.index') }}" class="btn btn-default">Annuler</a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save mr-1"></i> Enregistrer l'Agence
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
