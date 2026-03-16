@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-danger"><i class="fas fa-exclamation-triangle"></i> Signaler un Incident</h1>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8">
                <div class="card card-danger card-outline">
                    <div class="card-header">
                        <h3 class="card-title">Détails pour le colis : <strong>{{ $id_colis }}</strong></h3>
                    </div>

                    <form action="{{ route('incidents.store') }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <input type="hidden" name="ID_COLIS" value="{{ $id_colis }}">

                            <div class="form-group">
                                <label>Type d'incident</label>
                                <select name="TYPE_INCIDENT" class="form-control" required>
                                    <option value="">-- Sélectionner le type --</option>
                                    <option value="Retard">Retard de livraison</option>
                                    <option value="Dommage">Colis endommagé / Casse</option>
                                    <option value="Perte">Perte de colis</option>
                                    <option value="Vol">Vol</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Date de l'incident</label>
                                <input type="date" name="DATE_INCIDENT" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>

                            <div class="form-group">
                                <label>Description précise</label>
                                <textarea name="DESCRIPTION" class="form-control" rows="4" placeholder="Expliquez ce qu'il s'est passé..." required></textarea>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-danger">Enregistrer le signalement</button>
                            <a href="{{ route('packages.index') }}" class="btn btn-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
