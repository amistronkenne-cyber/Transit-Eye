<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultat du suivi - Transit-Eye</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; padding-top: 50px; }
        .result-card { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .status-tracker { display: flex; justify-content: space-between; margin-top: 30px; position: relative; }
        .step { text-align: center; z-index: 1; }
        .step i { width: 40px; height: 40px; border-radius: 50%; background: #ddd; line-height: 40px; color: white; margin-bottom: 10px; }
        .step.active i { background: #28a745; }
        .step.active p { font-weight: bold; color: #28a745; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="result-card">
                    <div class="text-center mb-4">
                        <h2 class="text-primary">Colis #{{ $package->code_suivi }}</h2>
                        <span class="badge badge-pill badge-success p-2">Statut actuel : {{ $package->statut }}</span>
                    </div>

                    <div class="row border-top pt-3">
                        <div class="col-6">
                            <p><strong><i class="fas fa-map-marker-alt"></i> Expédié de :</strong><br> {{ $package->agence->name ?? 'Agence locale' }}</p>
                        </div>
                        <div class="col-6 text-right">
                            <p><strong><i class="fas fa-calendar-day"></i> Date d'envoi :</strong><br> {{ $package->date_envoi }}</p>
                        </div>
                    </div>

                    {{-- Timeline Visuelle --}}
                    <div class="status-tracker">
                        <div class="step {{ in_array($package->statut, ['En attente', 'En Transit', 'Arrivé', 'Livré']) ? 'active' : '' }}">
                            <i class="fas fa-box"></i>
                            <p>En attente</p>
                        </div>
                        <div class="step {{ in_array($package->statut, ['En Transit', 'Arrivé', 'Livré']) ? 'active' : '' }}">
                            <i class="fas fa-truck"></i>
                            <p>En Transit</p>
                        </div>
                        <div class="step {{ in_array($package->statut, ['Arrivé', 'Livré']) ? 'active' : '' }}">
                            <i class="fas fa-warehouse"></i>
                            <p>Arrivé</p>
                        </div>
                        <div class="step {{ $package->statut == 'Livré' ? 'active' : '' }}">
                            <i class="fas fa-check-circle"></i>
                            <p>Livré</p>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <a href="{{ route('tracking.search') }}" class="btn btn-outline-primary">Effectuer une autre recherche</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
