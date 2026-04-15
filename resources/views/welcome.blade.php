<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transit-Eye Cameroon | Logistique & Suivi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap">
    
    <style>
        :root {
            --te-blue: #1d4ed8;
            --te-dark: #0a0e1a;
            --te-orange: #ff6b00;
            --te-white: #ffffff;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: var(--te-dark);
        }

        .navbar {
            background: var(--te-dark);
            border-bottom: 3px solid var(--te-orange);
            padding: 12px 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }

        .navbar-brand img {
            height: 45px;
            width: auto;
        }

        .hero-section {
            background: linear-gradient(rgba(10, 14, 26, 0.75), rgba(10, 14, 26, 0.75)),
                        url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 140px 0 100px;
        }

        .tracking-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 45px;
            border-radius: 28px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            margin-top: -80px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .input-group-premium {
            background: #f1f5f9;
            border-radius: 18px;
            padding: 8px;
            border: 2px solid transparent;
            transition: all 0.3s;
        }

        .input-group-premium:focus-within {
            border-color: var(--te-blue);
            background: white;
            box-shadow: 0 0 0 5px rgba(29, 78, 216, 0.1);
        }

        .form-control-te {
            border: none !important;
            background: transparent !important;
            box-shadow: none !important;
            font-weight: 600;
            padding-left: 15px;
        }

        .btn-transit {
            background: var(--te-blue);
            color: white;
            border-radius: 14px;
            padding: 12px 35px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
        }

        .btn-transit:hover {
            background: #1e40af;
            transform: translateY(-2px);
            color: white;
        }

        #reader {
            width: 100%;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 20px;
            display: none;
            border: 2px solid var(--te-blue) !important;
        }

        footer {
            background: var(--te-dark);
            color: #94a3b8;
            padding: 60px 0 30px;
            border-top: 4px solid var(--te-orange);
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('adminlte/dist/img/transit-eye-logo.png') }}" alt="Transit-Eye">
            </a>
            <div class="ms-auto d-flex align-items-center">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/admin/dashboard') }}" class="btn btn-outline-light btn-sm rounded-pill px-3">Tableau de bord</a>
                    @else
                        <a href="{{ route('login') }}" class="nav-link text-white me-3 small fw-bold">CONNEXION</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-transit btn-sm px-4">S'INSCRIRE</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <header class="hero-section text-center">
        <div class="container">
            <h1 class="display-3 fw-bold mb-3">Logistique Interurbaine <span style="color: var(--te-orange);">Intelligente</span></h1>
            <p class="lead mb-5 opacity-75">La solution n°1 pour la gestion et le suivi des colis au Cameroun.</p>
        </div>
    </header>

    <section class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-10 tracking-card">
                <h4 class="text-dark mb-4 text-center fw-bold">LOCALISER MON COLIS</h4>
                
                <div id="reader" class="mb-3"></div>

                {{-- AFFICHAGE DES ERREURS --}}
                @if(session('error'))
                    <div class="alert alert-danger rounded-pill text-center small mb-3">
                        <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    </div>
                @endif

                {{-- CORRECTION ICI : method="GET" et suppression de @csrf --}}
                <form action="{{ route('tracking.search') }}" method="GET" id="tracking-form">
                    <div class="input-group input-group-premium shadow-sm">
                        <span class="input-group-text bg-transparent border-0 ps-3">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        {{-- Vérifie que le name est bien "code" pour correspondre à ta route --}}
                        <input type="text" name="code" id="tracking_code" 
                               class="form-control form-control-te form-control-lg"
                               placeholder="Entrez le code TE-2026-..." 
                               value="{{ request('code') }}" required>
                        
                        <button type="button" class="btn bg-white border-0 text-primary px-3 rounded-3 me-2 shadow-sm" 
                                onclick="startScanner()" title="Scanner un QR Code">
                            <i class="fas fa-qrcode fa-lg"></i>
                        </button>
                        
                        <button type="submit" class="btn btn-transit shadow-sm">SUIVRE</button>
                    </div>
                </form>
                
                <div class="d-flex justify-content-center align-items-center mt-4">
                    <div class="small text-muted bg-light px-3 py-2 rounded-pill">
                        <i class="fas fa-shield-halved text-success me-2"></i>
                        Système de suivi sécurisé par QR Code
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://unpkg.com/html5-qrcode"></script>
    <script>
        let html5QrcodeScanner;

        function onScanSuccess(decodedText) {
            let code = decodedText;
            // Si le QR code est une URL (ex: http://.../recherche-suivi?code=XYZ)
            if (decodedText.includes('code=')) {
                const urlParams = new URLSearchParams(decodedText.split('?')[1]);
                code = urlParams.get('code');
            }
            
            document.getElementById('tracking_code').value = code;
            
            if(html5QrcodeScanner) {
                html5QrcodeScanner.clear().then(() => {
                    document.getElementById('reader').style.display = 'none';
                    document.getElementById('tracking-form').submit();
                });
            } else {
                document.getElementById('tracking-form').submit();
            }
        }

        function startScanner() {
            const readerElement = document.getElementById('reader');
            readerElement.style.display = 'block';
            // Utilisation d'une configuration plus stable pour le scanner
            html5QrcodeScanner = new Html5QrcodeScanner("reader", { 
                fps: 10, 
                qrbox: {width: 250, height: 250},
                aspectRatio: 1.0 
            });
            html5QrcodeScanner.render(onScanSuccess);
        }
    </script>
</body>
</html>