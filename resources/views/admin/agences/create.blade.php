@extends('layouts.admin')

@section('content')
<div class="container-fluid pt-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow border-0">
                <div class="card-header bg-success text-white py-3">
                    <h5 class="m-0 font-weight-bold"><i class="fas fa-building mr-2"></i>Nouvelle Agence Partenaire</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.agences.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="small font-weight-bold">Nom de l'Agence</label>
                                <input type="text" name="name" class="form-control" placeholder="Ex: Touristique Express" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="small font-weight-bold">Ville / Localisation</label>
                                <input type="text" name="city" class="form-control" placeholder="Ex: Douala" required>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label class="small font-weight-bold">Numéro de Téléphone</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light"><i class="fas fa-phone-alt text-muted"></i></span>
                                </div>
                                <input type="text" name="phone" class="form-control" placeholder="Ex: +237 6xx xxx xxx">
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="small font-weight-bold">Adresse Physique (Optionnel)</label>
                            <input type="text" name="address" class="form-control" placeholder="Ex: Face boulangerie Zébra">
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('admin.agences.index') }}" class="btn btn-light border">Annuler</a>
                            <button type="submit" class="btn btn-success px-4 shadow-sm">
                                <i class="fas fa-save mr-1"></i> Enregistrer l'Agence
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection