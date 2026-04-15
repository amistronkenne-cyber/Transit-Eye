@extends('layouts.admin')

@section('content')
    <div class="container-fluid pt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0">
                    <div class="card-header bg-white border-0 py-3 text-center border-bottom">
                        <h5 class="m-0 font-weight-bold text-info">
                            <i class="fas fa-user-edit mr-2"></i>Modifier l'Agent : {{ $user->name }}
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group mb-3">
                                <label class="small font-weight-bold">Nom de l'Agent</label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $user->name) }}" required>
                            </div>

                            <div class="form-group mb-4">
                                <label class="small font-weight-bold">Email Professionnel</label>
                                <input type="email" name="email" class="form-control"
                                    value="{{ old('email', $user->email) }}" required>
                            </div>

                            {{-- Sélection de l'Agence (pour modification) --}}
                            <div class="form-group mb-3">
                                <label class="small font-weight-bold">Agence d'Affectation</label>
                                <select name="agency_id" class="form-control @error('agency_id') is-invalid @enderror">
                                    @foreach ($agences as $agence)
                                        <option value="{{ $agence->id }}"
                                            {{ $user->agency_id == $agence->id ? 'selected' : '' }}>
                                            {{ $agence->nom }} ({{ $agence->city }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="bg-light p-3 rounded mb-4 border">
                                <p class="small text-muted mb-2"><i class="fas fa-info-circle mr-1"></i> Laissez vide si
                                    vous ne souhaitez pas modifier le mot de passe.</p>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="password" name="password" class="form-control form-control-sm"
                                            placeholder="Nouveau mot de passe">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="password" name="password_confirmation"
                                            class="form-control form-control-sm" placeholder="Confirmer">
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('admin.users.index') }}" class="btn btn-light border">Retour</a>
                                <button type="submit" class="btn btn-info px-4 text-white shadow-sm">Mettre à jour</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
