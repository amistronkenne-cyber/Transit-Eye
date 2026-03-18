<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transit-Eye Cameroon | Logistique & Suivi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #004085;
            --dark-bg: #1a202c;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: var(--dark-bg);
            border-bottom: 3px solid var(--primary-color);
        }

        .hero-section {
            background: linear-gradient(rgba(26, 32, 44, 0.8), rgba(26, 32, 44, 0.8)),
                url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 120px 0;
        }

        .tracking-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            margin-top: -50px;
        }

        .btn-transit {
            background: var(--primary-color);
            color: white;
            border-radius: 50px;
            padding: 12px 30px;
        }

        .btn-transit:hover {
            background: #003366;
            color: white;
        }

        .feature-icon {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 20px;
        }

        footer {
            background: var(--dark-bg);
            color: #ccc;
            padding: 40px 0;
            border-top: 5px solid var(--primary-color);
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fas fa-eye me-2"></i>TRANSIT-EYE
            </a>
            <div class="ms-auto">
                @if (Route::has('login'))
                    @auth
                        <span class="text-white">État : {{ Auth::check() ? 'Connecté' : 'Déconnecté' }}</span>
                        <a href="{{ url('/admin/dashboard') }}" class="btn btn-outline-light btn-sm">Mon Tableau de bord</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm me-2">
                            <i class="fas fa-sign-in-alt me-1"></i> Connexion
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-transit btn-sm">
                                <i class="fas fa-user-plus me-1"></i> S'inscrire
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <header class="hero-section text-center">
        <div class="container">
            <h1 class="display-3 fw-bold mb-3">Logistique Interurbaine intelligente</h1>
            <p class="lead mb-5">Expédiez vos colis en toute sérénité à travers tout le Cameroun.</p>
        </div>
    </header>

    <section class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8 tracking-card">
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <h4 class="text-dark mb-4 text-center fw-bold">SUIVRE MON COLIS</h4>
                <form action="{{ route('tracking.search') }}" method="GET" class="row g-2">
                    <div class="col-sm-9">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i
                                    class="fas fa-search text-muted"></i></span>
                            <input type="text" name="tracking_code"
                                class="form-control form-control-lg border-start-0" placeholder="Ex: TE-2026-3MV5"
                                required>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <button type="submit" class="btn btn-transit btn-lg w-100 fw-bold">SUIVRE</button>
                    </div>
                </form>
                <p class="text-muted small mt-3 text-center">
                    <i class="fas fa-info-circle me-1"></i> Scannez votre bordereau ou entrez manuellement le code.
                </p>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="mb-5 fw-bold">Nos Services Professionnels</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="p-4 bg-white rounded shadow-sm h-100">
                        <i class="fas fa-truck-moving feature-icon"></i>
                        <h5>Transport Interurbain</h5>
                        <p class="text-muted">Liaisons rapides entre Douala, Yaoundé, Bafoussam et Ngaoundéré.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 bg-white rounded shadow-sm h-100">
                        <i class="fas fa-qrcode feature-icon"></i>
                        <h5>Suivi QR Code</h5>
                        <p class="text-muted">Chaque colis possède son identité numérique pour un traçage en temps réel.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 bg-white rounded shadow-sm h-100">
                        <i class="fas fa-building feature-icon"></i>
                        <h5>Réseau d'Agences</h5>
                        <p class="text-muted">Partenariats avec les plus grandes agences de voyages du pays.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="text-center">
        <div class="container">
            <div class="mb-4">
                <h4 class="fw-bold text-white">Transit-Eye Cameroon</h4>
                <p>La solution n°1 pour la gestion des colis en Afrique Centrale.</p>
            </div>
            <hr class="bg-secondary">
            <p class="mb-0 small">© 2026 Transit-Eye - Développé par Kenne Souffo Amstron Dessaïe</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
