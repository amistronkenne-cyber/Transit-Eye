@extends('layouts.admin')

@section('page_title', 'Détails du Colis')

@section('content')
    <div class="container-fluid">
        <div class="row">
            {{-- Colonne de gauche : Informations du Colis --}}
            <div class="col-md-5">
                <div class="card card-navy shadow">
                    <div class="card-header">
                        <h3 class="card-title">Détails de l'expédition</h3>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <span class="badge badge-dark p-2" style="font-size: 1.2rem;">
                                {{ $colis->code_suivi }}
                            </span>
                        </div>
                        <hr>
                        <strong><i class="fas fa-user mr-1"></i> Expéditeur</strong>
                        <p class="text-muted">
                            {{ $colis->nom_expediteur }}
                            @if ($colis->telephone_expediteur)
                                (Tel: {{ $colis->telephone_expediteur }})
                            @endif
                        </p>

                        <strong><i class="fas fa-user-tag mr-1"></i> Destinataire</strong>
                        <p class="text-muted">{{ $colis->nom_destinataire }} (Tel: {{ $colis->telephone_destinataire }})</p>

                        <strong><i class="fas fa-map-marker-alt mr-1"></i> Agence de Départ</strong>
                        <p class="text-muted">{{ $colis->agence->name ?? 'Agence non définie' }}</p>

                        <strong><i class="fas fa-info-circle mr-1"></i> État Actuel</strong>
                        <p>
                            @if ($colis->statut == 'Livré')
                                <span class="badge badge-success" style="font-size: 0.9rem; padding: 8px;">
                                    <i class="fas fa-check-circle"></i> Livré
                                </span>
                            @elseif($colis->statut == 'En cours' || $colis->statut == 'En transit')
                                <span class="badge badge-warning" style="font-size: 0.9rem; padding: 8px;">
                                    <i class="fas fa-truck"></i> {{ $colis->statut }}
                                </span>
                            @else
                                <span class="badge badge-secondary" style="font-size: 0.9rem; padding: 8px;">
                                    {{ $colis->statut }}
                                </span>
                            @endif
                        </p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('packages.pdf', $colis->id_colis) }}"
                            class="btn btn-secondary btn-block shadow-sm">
                            <i class="fas fa-print"></i> Télécharger le Reçu PDF
                        </a>
                        @if (session('waUrl') || isset($colis))
                            @php
                                $message =
                                    'Bonjour ' .
                                    $colis->nom_destinataire .
                                    ', votre colis Transit-Eye (#' .
                                    $colis->code_suivi .
                                    ') est prêt. Suivez-le ici : ' .
                                    route('public.track', $colis->code_suivi);
                                $waUrl =
                                    'https://wa.me/237' .
                                    $colis->telephone_destinataire .
                                    '?text=' .
                                    urlencode($message);
                            @endphp

                            <a href="{{ $waUrl }}" target="_blank" class="btn btn-success btn-block mt-2 shadow-sm">
                                <i class="fab fa-whatsapp"></i> Envoyer le suivi par WhatsApp
                            </a>
                        @endif
                        <a href="{{ route('packages.index') }}" class="btn btn-default btn-block mt-2">
                            <i class="fas fa-arrow-left"></i> Retour à la liste
                        </a>
                    </div>
                </div>
            </div>

            {{-- Colonne de droite : Mise à jour + Historique --}}
            <div class="col-md-7">
                {{-- BLOC NOUVEAU : Formulaire de mise à jour rapide --}}
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title"><i class="fas fa-edit mr-2"></i> Mettre à jour le suivi</h3>
                    </div>
                    <form action="{{ route('historiques.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="colis_id" value="{{ $colis->id_colis }}">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Nouveau Statut</label>
                                        <select name="statut" class="form-control select2" required>
                                            <option value="En attente"
                                                {{ $colis->statut == 'En attente' ? 'selected' : '' }}>En attente</option>
                                            <option value="En cours" {{ $colis->statut == 'En cours' ? 'selected' : '' }}>
                                                En cours</option>
                                            <option value="En transit"
                                                {{ $colis->statut == 'En transit' ? 'selected' : '' }}>En transit</option>
                                            <option value="Arrivé à l'agence"
                                                {{ $colis->statut == "Arrivé à l'agence" ? 'selected' : '' }}>Arrivé à
                                                l'agence</option>
                                            <option value="Livré" {{ $colis->statut == 'Livré' ? 'selected' : '' }}>Livré
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Commentaire / Lieu</label>
                                        <input type="text" name="commentaire" class="form-control"
                                            placeholder="Ex: Arrivé à l'agence de Douala" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-right">
                            <button type="submit" class="btn btn-primary shadow-sm">
                                <i class="fas fa-save mr-1"></i> Enregistrer l'étape
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Historique des Statuts (Timeline) --}}
                <div class="card shadow">
                    <div class="card-header bg-light">
                        <h3 class="card-title text-navy font-weight-bold">
                            <i class="fas fa-history mr-2"></i> Historique du parcours
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            @forelse($colis->historiques as $historique)
                                <div>
                                    <i
                                        class="fas {{ $historique->statut == 'Livré' ? 'fa-check bg-success' : 'fa-truck bg-info' }}"></i>
                                    <div class="timeline-item shadow-sm">
                                        <span class="time"><i class="fas fa-clock"></i>
                                            {{ $historique->created_at->format('d/m/Y H:i') }}</span>
                                        <h3 class="timeline-header font-weight-bold">{{ $historique->statut }}</h3>
                                        <div class="timeline-body text-muted">
                                            {{ $historique->commentaire }}
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <i class="fas fa-info-circle fa-2x text-light mb-2"></i>
                                    <p class="text-muted">Aucun historique de parcours pour le moment.</p>
                                </div>
                            @endforelse
                            <div>
                                <i class="fas fa-dot-circle bg-gray"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
