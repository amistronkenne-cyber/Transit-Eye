<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transit-Eye | Suivi de Colis</title>
    
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    
    <style>
        :root {
            --te-blue: #1d4ed8;
            --te-dark: #0a0e1a;
            --te-orange: #ff6b00;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
        }

        /* Navbar ultra-épurée */
        .navbar-custom {
            background-color: var(--te-dark);
            padding: 15px 0;
            border-bottom: 3px solid var(--te-orange);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .navbar-brand img {
            height: 45px;
            width: auto;
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover img {
            transform: scale(1.05);
        }

        .main-content {
            flex-grow: 1;
            display: flex;
            align-items: center; /* Centre le simulateur verticalement */
            padding: 60px 0; /* Un peu plus d'espace */
        }

        footer {
            padding: 25px 0;
            border-top: 1px solid rgba(0,0,0,0.05);
            background: white;
            margin-top: auto;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-custom">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('adminlte/dist/img/transit-eye-logo.png') }}" alt="Transit-Eye Logo">
            </a>

            <span class="text-white-50 small d-none d-sm-inline">Simulateur de Suivi</span>
        </div>
    </nav>

    <main class="main-content">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer class="text-center">
        <div class="container">
            <p class="small text-muted mb-0">
                &copy; 2026 <strong>Transit-Eye Logix</strong> 
                <span class="mx-2 text-secondary">•</span> 
                Développé par <strong>Kenne Souffo Amstron Dessaïe</strong>
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>