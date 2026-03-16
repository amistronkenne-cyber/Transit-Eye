<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi de Colis - Transit-Eye</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; }
        .search-box { margin-top: 10%; padding: 40px; background: white; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="search-box text-center">
                    <h1 class="mb-4 text-primary"><i class="fas fa-shipping-fast"></i> Transit-Eye</h1>
                    <h3>Suivre mon colis</h3>
                    <p class="text-muted">Entrez votre code de suivi pour connaître l'emplacement de votre colis.</p>

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('tracking.result') }}" method="POST" class="mt-4">
                        @csrf
                        <div class="input-group input-group-lg">
                            <input type="text" name="code_suivi" class="form-control" placeholder="Ex: TE-2026-AB12" required>
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">Rechercher</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
