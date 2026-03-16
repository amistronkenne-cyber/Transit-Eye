<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Transit-Eye Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/colis">👁️ Transit-Eye</a>
            
            <div class="navbar-nav me-auto">
                <a class="nav-link" href="/colis">📦 Colis</a>
                <a class="nav-link" href="/colis/creer">➕ Nouveau</a>
                <a class="nav-link" href="/suivi">🔍 Suivi</a>
            </div>

            <div class="navbar-nav ms-auto">
                @auth
                    <span class="nav-link text-info me-3">👤 {{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">Déconnexion</button>
                    </form>
                @else
                    <a class="nav-link" href="/login">Connexion</a>
                    <a class="nav-link" href="/register">S'inscrire</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>