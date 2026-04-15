@extends('layouts.admin')

@section('page_title', 'Modifier l\'Agence')

@section('content')
<div class="container-fluid pt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-warning py-3">
                    <h5 class="m-0 font-weight-bold text-dark">
                        <i class="fas fa-edit mr-2"></i> Modifier : {{ $agence->name }}
                    </h5>
                </div>
                
                <form action="{{ route('admin.agences.update', $agence->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body p-4">
                        <div class="form-group mb-3">
                            <label class="small font-weight-bold">Nom de l'Agence</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $agence->name) }}" required>
                            @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label class="small font-weight-bold">Ville / Ville</label>
                                <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" 
                                       value="{{ old('city', $agence->city) }}" required>
                                @error('city') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 form-group mb-3">
                                <label class="small font-weight-bold">Contact Téléphonique</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light"><i class="fas fa-phone"></i></span>
                                    </div>
                                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                                           value="{{ old('phone', $agence->phone) }}" placeholder="+237 ...">
                                </div>
                                @error('phone') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="small font-weight-bold">Adresse Email / Contact Email</label>
                            <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" 
                                   value="{{ old('address', $agence->address) }}" required>
                            @error('address') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="card-footer bg-light d-flex justify-content-between py-3">
                        <a href="{{ route('admin.agences.index') }}" class="btn btn-secondary px-4">Retour</a>
                        <button type="submit" class="btn btn-warning px-4 font-weight-bold shadow-sm">
                            <i class="fas fa-sync-alt mr-1"></i> Mettre à jour l'agence
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection