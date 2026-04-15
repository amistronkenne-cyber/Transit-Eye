@extends('layouts.app')

@section('content')
<style>
    .brand-box {
        margin-bottom: 30px;
    }

    .main-logo {
        max-width: 280px;
        height: auto;
        transition: transform 0.3s ease;
    }

    .main-logo:hover {
        transform: scale(1.02);
    }

    .tracking-card {
        border-radius: 24px;
        border: none;
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        background: #ffffff;
    }

    .input-group-custom {
        border: 2px solid #f1f5f9;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .input-group-custom:focus-within {
        border-color: #1d4ed8;
        box-shadow: 0 0 0 4px rgba(29, 78, 216, 0.1);
    }

    .btn-search {
        background-color: #1d4ed8;
        color: white;
        font-weight: 700;
        border-radius: 14px;
        padding: 14px;
        transition: all 0.3s;
    }

    .btn-search:hover {
        background-color: #1e40af;
        transform: translateY(-2px);
        color: white;
    }

    #reader {
        width: 100%;
        border-radius: 16px;
        margin-bottom: 20px;
        display: none;
        border: 2px solid #1d4ed8 !important;
        overflow: hidden;
    }

    /* Animation des résultats */
    .result-box {
        animation: fadeInUp 0.6s ease-out;
        border-left: 5px solid #1d4ed8;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .status-badge {
        padding: 8px 16px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.85rem;
    }
</style>

<div class="row justify-content-center">
    <div class="col-lg-5 col-md-8 text-center">
        
        <div class="brand-box">
            <img src="{{ asset('adminlte/dist/img/transit-eye-logo.png') }}" alt="Transit-Eye" class="main-logo mb-3">
            <h4 class="fw-bold text-dark">Simulateur Transit-Eye</h4>
            <p class="text-muted small">Suivi de colis interurbain en temps réel</p>
        </div>

        <div class="card tracking-card p-4 p-md-5">
            <div class="mb-4">
                <div class="d-inline-block p-3 bg-primary bg-opacity-10 rounded-circle mb-3">
                    <i class="fas fa-search-location fa-2x text-primary"></i>
                </div>
                <h3 class="fw-bold h4">Localiser mon colis</h3>
                <p class="text-muted small">Entrez votre code de suivi pour voir la position actuelle</p>
            </div>

            <div id="reader"></div>

            <form action="{{ route('tracking.search') }}" method="POST" id="search-form">
                @csrf
                <div class="mb-4">
                    <div class="input-group input-group-custom bg-white">
                        <span class="input-group-text bg-transparent border-0 ps-3">
                            <i class="fas fa-hashtag text-muted"></i>
                        </span>
                        <input type="text" name="tracking_code" id="tracking-code" 
                               class="form-control border-0 py-3 shadow-none" 
                               placeholder="Ex: TE-2026-XXXX" 
                               value="{{ old('tracking_code') }}" required>
                        
                        <button type="button" class="btn bg-light border-0 px-3 text-primary" onclick="startScanner()" title="Scanner un QR Code">
                            <i class="fas fa-qrcode fa-lg"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-search w-100 border-0 shadow-sm">
                    RECHERCHER MAINTENANT
                </button>
            </form>

            @if(isset($colis))
                <div class="result-box mt-5 p-4 rounded-4 bg-light text-start shadow-sm">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary text-white rounded-circle p-2 me-3">
                            <i class="fas fa-box"></i>
                        </div>
                        <h6 class="fw-bold mb-0">Détails de l'expédition</h6>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted d-block">Code de suivi</small>
                        <span class="fw-bold text-dark">{{ $colis->code_suivi }}</span>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">Statut actuel</small>
                        <span class="badge bg-success status-badge">
                            <i class="fas fa-check-circle me-1"></i> {{ $colis->statut }}
                        </span>
                    </div>

                    <div class="mb-0">
                        <small class="text-muted d-block">Localisation actuelle</small>
                        <span class="fw-bold text-primary">
                            <i class="fas fa-map-marker-alt me-1"></i> {{ $colis->localisation_actuelle }}
                        </span>
                    </div>
                    
                    <hr class="my-3">
                    <p class="text-center mb-0 small text-muted">
                        <i class="fas fa-sync fa-spin me-1"></i> Mise à jour en direct
                    </p>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger mt-4 rounded-3 small border-0 shadow-sm">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                </div>
            @endif
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    let html5QrcodeScanner;
    function onScanSuccess(decodedText) {
        document.getElementById('tracking-code').value = decodedText;
        if(html5QrcodeScanner) {
            html5QrcodeScanner.clear();
        }
        document.getElementById('reader').style.display = 'none';
        document.getElementById('search-form').submit();
    }
    
    function startScanner() {
        const readerElement = document.getElementById('reader');
        readerElement.style.display = 'block';
        html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 15, qrbox: 250 });
        html5QrcodeScanner.render(onScanSuccess);
    }
</script>
@endsection