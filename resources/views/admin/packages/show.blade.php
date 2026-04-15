@extends('layouts.admin')

@section('page_title', 'Détails du Colis ' . $package->code_suivi)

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
                            <span class="badge badge-dark p-2" style="font-size: 1.2rem; letter-spacing: 1px;">
                                <i class="fas fa-barcode mr-2"></i>{{ $package->code_suivi }}
                            </span>
                        </div>
                        <hr>
                        
                        <div class="mb-3">
                            <strong><i class="fas fa-user text-muted mr-1"></i> Expéditeur</strong>
                            <p class="text-dark mb-1">{{ $package->nom_expediteur }}</p>
                            @if ($package->telephone_expediteur)
                                <small class="text-muted"><i class="fas fa-phone-alt mr-1"></i> {{ $package->telephone_expediteur }}</small>
                            @endif
                        </div>

                        <div class="mb-3">
                            <strong><i class="fas fa-user-tag text-primary mr-1"></i> Destinataire</strong>
                            <p class="text-dark mb-1">{{ $package->nom_destinataire }}</p>
                            <small class="text-muted"><i class="fas fa-phone-alt mr-1"></i> {{ $package->telephone_destinataire }}</small>
                        </div>

                        <div class="mb-3">
                            <strong><i class="fas fa-map-marker-alt text-danger mr-1"></i> Agence de Départ</strong>
                            <p class="text-muted">{{ $package->agence->name ?? $package->agence->nom ?? 'Non définie' }}</p>
                        </div>

                        <div class="mb-3">
                            <strong><i class="fas fa-info-circle text-info mr-1"></i> État Actuel</strong>
                            <div>
                                @php
                                    $statusClasses = [
                                        'Livré' => 'badge-success',
                                        'En transit' => 'badge-warning',
                                        'En cours' => 'badge-warning',
                                        'Annulé' => 'badge-danger',
                                        'En attente' => 'badge-primary'
                                    ];
                                    $class = $statusClasses[$package->statut] ?? 'badge-secondary';
                                @endphp
                                <span class="badge {{ $class }}" style="font-size: 0.9rem; padding: 8px 12px;">
                                    {{ $package->statut }}
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-footer bg-white">
                        <a href="{{ route('admin.packages.pdf', $package->id_colis) }}" class="btn btn-outline-danger btn-block shadow-sm">
                            <i class="fas fa-file-pdf mr-1"></i> Télécharger le Reçu PDF
                        </a>

                        @php
                            $phoneClean = preg_replace('/[^0-9]/', '', $package->telephone_destinataire);
                            if(strlen($phoneClean) == 9) $phoneClean = '237' . $phoneClean;

                            $message = "Bonjour " . $package->nom_destinataire . 
                                       ", votre colis Transit-Eye (#" . $package->code_suivi . 
                                       ") est actuellement : " . $package->statut . 
                                       ". Suivez-le ici : " . route('tracking.search', ['code' => $package->code_suivi]);
                            
                            $waUrl = "https://wa.me/" . $phoneClean . "?text=" . urlencode($message);
                        @endphp

                        <a href="{{ $waUrl }}" target="_blank" class="btn btn-success btn-block mt-2 shadow-sm">
                            <i class="fab fa-whatsapp mr-1"></i> Envoyer via WhatsApp
                        </a>
                        
                        <a href="{{ route('admin.packages.index') }}" class="btn btn-default btn-block mt-2">
                            <i class="fas fa-arrow-left mr-1"></i> Retour à la liste
                        </a>
                    </div>
                </div>
            </div>

            {{-- Colonne de droite : Mise à jour + Historique --}}
            <div class="col-md-7">
                <div class="card shadow-sm border-primary">
                    <div class="card-header bg-primary">
                        <h3 class="card-title"><i class="fas fa-sync-alt mr-2"></i> Mettre à jour le parcours</h3>
                    </div>
                    <form action="{{ route('admin.packages.update', $package->id_colis) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Changer le Statut</label>
                                        <select name="statut" class="form-control" required>
                                            @foreach(['En attente', 'En cours', 'En transit', "Arrivé à l'agence", 'Livré', 'Annulé'] as $opt)
                                                <option value="{{ $opt }}" {{ $package->statut == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                {{-- Champs cachés pour conserver les autres données lors de l'update --}}
                                <input type="hidden" name="nom_expediteur" value="{{ $package->nom_expediteur }}">
                                <input type="hidden" name="telephone_expediteur" value="{{ $package->telephone_expediteur }}">
                                <input type="hidden" name="nom_destinataire" value="{{ $package->nom_destinataire }}">
                                <input type="hidden" name="telephone_destinataire" value="{{ $package->telephone_destinataire }}">
                                <input type="hidden" name="agence_depart" value="{{ $package->agence_depart }}">
                                <input type="hidden" name="prix" value="{{ $package->prix }}">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Commentaire (Historique)</label>
                                        <input type="text" name="commentaire_historique" class="form-control" 
                                               placeholder="Ex: Arrivé à l'agence de Douala">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-right bg-light">
                            <button type="submit" class="btn btn-primary font-weight-bold">
                                <i class="fas fa-save mr-1"></i> Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Historique (Timeline) --}}
                <div class="card shadow-sm mt-4">
                    <div class="card-header bg-light">
                        <h3 class="card-title font-weight-bold"><i class="fas fa-history mr-2"></i> Historique du parcours</h3>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            @forelse($package->historiques as $historique)
                                <div>
                                    @if($historique->statut == 'Livré')
                                        <i class="fas fa-check bg-success"></i>
                                    @elseif($historique->statut == 'Annulé')
                                        <i class="fas fa-times bg-danger"></i>
                                    @else
                                        <i class="fas fa-truck bg-info"></i>
                                    @endif
                                    
                                    <div class="timeline-item shadow-sm">
                                        <span class="time"><i class="fas fa-clock mr-1"></i>{{ $historique->created_at->format('d/m/Y H:i') }}</span>
                                        <h3 class="timeline-header font-weight-bold text-primary">{{ $historique->statut }}</h3>
                                        <div class="timeline-body">
                                            {{ $historique->commentaire }}
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4 text-muted">
                                    <i class="fas fa-map-signs fa-3x mb-2 text-light"></i>
                                    <p>Aucun mouvement enregistré.</p>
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