@extends('layouts.admin')

@section('content')
    <div class="container-fluid pt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0">
                    <div class="card-header bg-white border-0 py-3 text-center">
                        <h5 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-user-plus mr-2"></i>Inscrire un Nouvel Agent
                        </h5>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <form action="{{ route('admin.users.store') }}" method="POST">
                            @csrf

                            {{-- 1. Nom Complet --}}
                            <div class="form-group mb-3">
                                <label class="small font-weight-bold">Nom Complet</label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                                    placeholder="Ex: Jean Dupont" required>
                                @error('name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- 2. Email --}}
                            <div class="form-group mb-3">
                                <label class="small font-weight-bold">Adresse Email</label>
                                <input type="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"
                                    placeholder="agent@transit-eye.com" required>
                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- 3. Téléphone --}}
                            <div class="form-group mb-3">
                                <label class="small font-weight-bold text-dark">Numéro de Téléphone</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white border-right-0">
                                            <i class="fas fa-phone-alt text-muted"></i>
                                        </span>
                                    </div>
                                    <input type="text" name="phone"
                                        class="form-control border-left-0 @error('phone') is-invalid @enderror"
                                        value="{{ old('phone') }}" placeholder="Ex: +237 6xx xxx xxx">
                                    @error('phone')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- 4. AJOUT : Sélection de l'Agence --}}
                            <div class="form-group mb-3">
                                <label class="small font-weight-bold text-dark">Agence d'Affectation</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white border-right-0">
                                            <i class="fas fa-building text-muted"></i>
                                        </span>
                                    </div>
                                    <select name="agency_id" class="form-control border-left-0 @error('agency_id') is-invalid @enderror" required>
                                        <option value="" selected disabled>-- Choisir une agence --</option>
                                        @foreach($agences as $agence)
                                            <option value="{{ $agence->id }}" {{ old('agency_id') == $agence->id ? 'selected' : '' }}>
                                                {{ $agence->name }} ({{ $agence->city }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('agency_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- 5. Mots de passe --}}
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="small font-weight-bold">Mot de passe</label>
                                        <input type="password" name="password"
                                            class="form-control @error('password') is-invalid @enderror" required>
                                        @error('password')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label class="small font-weight-bold">Confirmation</label>
                                        <input type="password" name="password_confirmation" class="form-control" required>
                                    </div>
                                </div>
                            </div>

                            {{-- 6. Actions --}}
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('admin.users.index') }}" class="btn btn-light border">Annuler</a>
                                <button type="submit" class="btn btn-primary px-4 shadow-sm">Créer l'Agent</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection