<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi Colis - {{ $package->code_suivi }} | Transit-Eye</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --te-blue: #1d4ed8;
            --te-dark: #0a0e1a;
            --te-orange: #ff6b00;
        }

        body { background-color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }

        /* En-tête de la carte style Logistique Pro */
        .tracking-header {
            background: var(--te-dark);
            color: white;
            border-radius: 20px 20px 0 0;
            padding: 40px;
            border-bottom: 4px solid var(--te-orange);
        }

        .main-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            margin-top: -40px;
        }

        /* --- Design de la Timeline (Ligne du temps) --- */
        .timeline {
            position: relative;
            padding: 20px 0 20px 40px;
            list-style: none;
        }

        .timeline::before {
            content: "";
            position: absolute;
            left: 10px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e2e8f0;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 30px;
        }

        .timeline-marker {
            position: absolute;
            left: -38px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #cbd5e1;
            border: 3px solid white;
            box-shadow: 0 0 0 2px #e2e8f0;
        }

        /* Point actif (Statut actuel) */
        .timeline-item.latest .timeline-marker {
            background: var(--te-orange);
            box-shadow: 0 0 0 4px rgba(255, 107, 0, 0.2);
        }

        .timeline-content {
            background: #f8fafc;
            padding: 15px 20px;
            border-radius: 12px;
            border: 1px solid #edf2f7;
        }

        .timeline-item.latest .timeline-content {
            border-left: 4px solid var(--te-orange);
            background: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="tracking-header shadow-lg">
        <div class="row align-items-center">
            <div class="col-md-6">
                <span class="text-uppercase small opacity-75">Numéro de suivi</span>
                <h2 class="fw-bold mb-0">{{ $package->code_suivi }}</h2>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <div class="badge bg-light text-dark p-2 px-3 rounded-pill fw-bold">
                    <i class="fas fa-box me-2 text-primary"></i> {{ $package->statut }}
                </div>
            </div>
        </div>
    </div>

    <div class="card main-card">
        <div class="card-body p-4 p-md-5">
            
            <div class="row mb-5 text-center text-md-start">
                <div class="col-md-4 border-end">
                    <h6 class="text-muted small text-uppercase">Expéditeur</h6>
                    <p class="h5"><strong>{{ $package->nom_expediteur }}</strong></p>
                </div>
                <div class="col-md-4 border-end">
                    <h6 class="text-muted small text-uppercase">Destinataire</h6>
                    <p class="h5"><strong>{{ $package->nom_destinataire }}</strong></p>
                </div>
                <div class="col-md-4">
                    <h6 class="text-muted small text-uppercase">Poids du colis</h6>
                    <p class="h5"><strong>{{ $package->poids }} kg</strong></p>
                </div>
            </div>

            <h4 class="fw-bold mb-4"><i class="fas fa-route text-primary me-2"></i> Étapes de livraison</h4>

            <ul class="timeline">
                {{-- On boucle sur l'historique (du plus récent au plus ancien) --}}
                @forelse($package->historiques->sortByDesc('created_at') as $index => $history)
                    <li class="timeline-item {{ $index == 0 ? 'latest' : '' }}">
                        <div class="timeline-marker"></div>
                        <div class="timeline-content">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h6 class="fw-bold mb-0 text-primary">{{ $history->statut }}</h6>
                                <span class="small text-muted">{{ $history->created_at->format('d M Y à H:i') }}</span>
                            </div>
                            <p class="text-secondary small mb-0">{{ $history->commentaire }}</p>
                        </div>
                    </li>
                @empty
                    <div class="text-center py-4">
                        <i class="fas fa-info-circle fa-2x text-muted mb-3"></i>
                        <p>Le colis a été enregistré. En attente de la première mise à jour.</p>
                    </div>
                @endforelse
            </ul>

            <div class="text-center mt-5">
                <a href="{{ route('home') }}" class="btn btn-outline-primary rounded-pill px-4">
                    <i class="fas fa-arrow-left me-2"></i> Effectuer une autre recherche
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>