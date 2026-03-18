<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi de Colis | Transit-Eye</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .timeline { border-left: 3px solid #007bff; position: relative; list-style: none; padding-left: 20px; }
        .timeline-item { position: relative; margin-bottom: 20px; }
        .timeline-item::before {
            content: ""; background: #007bff; border: 2px solid #fff; border-radius: 50%;
            display: inline-block; position: absolute; left: -28px; width: 15px; height: 15px; top: 5px;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary shadow-sm">
    <div class="container">
        <span class="navbar-brand mb-0 h1"><i class="fas fa-eye"></i> Transit-Eye</span>
    </div>
</nav>

<div class="container py-4">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body text-center">
            <h5 class="text-muted">Code de suivi</h5>
            <h2 class="fw-bold text-primary">{{ $colis->code_suivi }}</h2>
            <hr>
            <div class="row">
                <div class="col-6 border-end">
                    <small class="text-muted d-block">Destinataire</small>
                    <strong>{{ $colis->nom_destinataire }}</strong>
                </div>
                <div class="col-6">
                    <small class="text-muted d-block">État Actuel</small>
                    <span class="badge bg-warning text-dark">{{ $colis->statut }}</span>
                </div>
            </div>
        </div>
    </div>

    <h5 class="mb-3"><i class="fas fa-route text-primary"></i> Historique du trajet</h5>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <ul class="timeline">
                @forelse($colis->historiques as $historique)
                <li class="timeline-item">
                    <div class="d-flex justify-content-between">
                        <strong class="text-dark">{{ $historique->statut }}</strong>
                        <small class="text-muted">{{ $historique->created_at->format('d/m/Y H:i') }}</small>
                    </div>
                    <p class="mb-0 text-muted small">{{ $historique->commentaire }}</p>
                </li>
                @empty
                <p class="text-center text-muted">Aucun historique disponible pour le moment.</p>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="/" class="btn btn-outline-secondary btn-sm">Retour à l'accueil</a>
    </div>
</div>

</body>
</html>