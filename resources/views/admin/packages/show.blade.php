@extends('layouts.admin')

@section('content')
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="invoice p-3 mb-3 shadow-sm">
                        <div class="row">
                            <div class="col-12 border-bottom pb-2 mb-4">
                                <h4>
                                    <i class="fas fa-shipping-fast text-success"></i> Transit-Eye Logistics
                                    <small class="float-right text-muted">Généré le: {{ date('d/m/Y H:i') }}</small>
                                </h4>
                            </div>
                        </div>

                        <div class="row invoice-info">
                            <div class="col-sm-4 invoice-col">
                                <h5 class="text-secondary border-bottom pb-1">EXPÉDITEUR</h5>
                                <address>
                                    <strong>{{ $package->nom_expediteur }}</strong><br>
                                    Agence de Départ: <b>{{ $package->agence->name ?? 'N/A' }}</b><br>
                                    Statut: <span class="badge badge-warning">{{ $package->statut }}</span>
                                </address>
                            </div>

                            <div class="col-sm-4 invoice-col border-left border-right text-center">
                                <h5 class="text-secondary">SUIVI DU COLIS</h5>
                                <h2 class="text-primary font-weight-bold">{{ $package->code_suivi }}</h2>
                                <div class="mt-2">
                                    <small class="text-muted">Scannez ou saisissez ce code pour le traçage</small>
                                </div>
                            </div>

                            <div class="col-sm-4 invoice-col text-right">
                                <h5 class="text-secondary border-bottom pb-1">DESTINATAIRE</h5>
                                <address>
                                    <strong>{{ $package->nom_destinataire }}</strong><br>
                                    <i class="fas fa-phone"></i> {{ $package->telephone_destinataire }}<br>
                                    <b>Date d'envoi:</b>
                                    {{ \Carbon\Carbon::parse($package->date_envoi)->format('d/m/Y H:i') }}
                                </address>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12 table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th>Description du contenu</th>
                                            <th>Poids</th>
                                            <th>Type de Colis</th>
                                            <th>ID Système</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $package->description ?? 'Aucune description fournie' }}</td>
                                            <td><span class="badge badge-info p-2">{{ $package->poids }} kg</span></td>
                                            <td>{{ $package->type_colis }}</td>
                                            <td>#{{ $package->id_colis }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="row no-print mb-3">
                            <div class="col-12 border-top pt-3">
                                <h5>Mettre à jour le statut (Agent uniquement) :</h5>
                                <form action="{{ route('packages.updateStatus', $package->id_colis) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="statut" value="En Transit">
                                    <button type="submit" class="btn btn-warning btn-sm">En Transit</button>
                                </form>

                                <form action="{{ route('packages.updateStatus', $package->id_colis) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="statut" value="Arrivé">
                                    <button type="submit" class="btn btn-primary btn-sm">Arrivé à destination</button>
                                </form>

                                <form action="{{ route('packages.updateStatus', $package->id_colis) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="statut" value="Livré">
                                    <button type="submit" class="btn btn-success btn-sm">Livré au destinataire</button>
                                </form>
                            </div>
                        </div>

                        <div class="row no-print mt-4">
                            <div class="col-12">
                                <a href="javascript:window.print();" class="btn btn-primary">
                                    <i class="fas fa-print"></i> Imprimer le Bordereau
                                </a>
                                <a href="{{ route('packages.index') }}" class="btn btn-secondary float-right">
                                    <i class="fas fa-arrow-left"></i> Retour à la gestion
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
