@extends('layouts.admin')

@section('page_title', 'Détails de l\'Agence')

@section('content')
<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <i class="fas fa-building fa-3x text-primary mb-3"></i>
                </div>

                <h3 class="profile-username text-center">{{ $agence->name }}</h3>
                <p class="text-muted text-center"><i class="fas fa-map-marker-alt"></i> {{ $agence->city }}</p>

                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                        <b>Identifiant (ID)</b> <a class="float-right text-dark">#{{ $agence->id }}</a>
                    </li>
                    <li class="list-group-item">
                        <b>Contact / Email</b> <a class="float-right text-dark">{{ $agence->address }}</a>
                    </li>
                    <li class="list-group-item">
                        <b>Date d'ajout</b> <a class="float-right text-dark">{{ $agence->created_at->format('d/m/Y à H:i') }}</a>
                    </li>
                </ul>

                <div class="row">
                    <div class="col-6">
                        <a href="{{ route('agences.index') }}" class="btn btn-default btn-block">
                            <i class="fas fa-arrow-left mr-1"></i> Retour
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('agences.edit', $agence->id) }}" class="btn btn-warning btn-block text-white">
                            <i class="fas fa-edit mr-1"></i> Modifier
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection