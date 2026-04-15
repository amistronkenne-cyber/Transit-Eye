@php
    $logoPath = "C:/xampp/htdocs/transit-eye/public/adminlte/dist/img/transit-eye-logo.png";
    $logoData = '';
    if (file_exists($logoPath)) {
        $logoData = base64_encode(file_get_contents($logoPath));
    }
@endphp

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 0; }
        body { 
            font-family: 'Helvetica', Arial, sans-serif; 
            margin: 0; padding: 30px; font-size: 10px; color: #1a202c; 
        }

        .ticket-container {
            border: 1px solid #cbd5e0;
            border-radius: 8px;
            width: 100%;
            background: white;
        }

        /* HEADER CORRIGÉ */
        .header {
            background: #1a365d;
            color: #ffffff;
            padding: 20px;
            min-height: 70px; /* Plus d'espace pour le logo */
        }

        .logo-container {
            float: left;
            width: 250px; /* Largeur fixe pour le logo */
        }

        .logo-img {
            width: 200px; /* On définit une largeur explicite */
            display: block;
        }

        .tracking-section {
            float: right;
            text-align: right;
            width: 180px;
        }

        .tracking-box {
            background: rgba(255,255,255,0.15);
            padding: 10px;
            border-radius: 5px;
            margin-top: 5px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        /* GRILLE INFOS */
        .content-grid { width: 100%; border-collapse: collapse; clear: both; }
        .info-pane { padding: 15px 20px; vertical-align: top; border-bottom: 1px solid #edf2f7; width: 50%; }
        .pane-title { 
            font-size: 9px; font-weight: bold; color: #3182ce; text-transform: uppercase; 
            margin-bottom: 8px; border-bottom: 1px solid #ebf4ff; padding-bottom: 3px; display: block;
        }

        .data-label { font-size: 7px; color: #718096; text-transform: uppercase; font-weight: bold; }
        .data-value { font-size: 11px; font-weight: 600; color: #2d3748; display: block; margin-bottom: 5px; }

        /* SPECIFICATIONS */
        .details-section { padding: 15px 20px; border-bottom: 1px solid #edf2f7; }
        
        /* FOOTER */
        .footer-grid { width: 100%; background: #f7fafc; padding: 15px 20px; border-collapse: collapse; }
        .qr-box { width: 80px; }
        .price-display { text-align: right; vertical-align: middle; }
        .price-value { font-size: 24px; font-weight: 800; color: #1a365d; }

        .instructions {
            background: #fffaf0; border-left: 4px solid #ed8936;
            padding: 12px; margin: 15px 20px; font-size: 8px; line-height: 1.4;
        }

        .signature-container { width: 100%; padding: 10px 20px 40px 20px; }
        .sig-block { float: left; width: 45%; text-align: center; border-top: 1px solid #cbd5e0; padding-top: 10px; }
        
        .sys-footer {
            clear: both; text-align: center; font-size: 7px; color: #a0aec0; padding: 15px;
        }
    </style>
</head>
<body>

<div class="ticket-container">
    <div class="header">
        <div class="logo-container">
            @if($logoData)
                {{-- Utilisation d'une largeur fixe pour forcer DomPDF à afficher l'image --}}
                <img src="data:image/png;base64,{{ $logoData }}" class="logo-img">
            @else
                <h1 style="margin:0; font-size:24px;">TRANSIT-EYE</h1>
            @endif
            <div style="font-size: 8px; margin-top: 5px; opacity: 0.9;">TRACKING • LOGISTICS • INTELLIGENCE</div>
        </div>
        
        <div class="tracking-section">
            <span style="font-size: 8px; text-transform: uppercase;">N° de suivi officiel</span>
            <div class="tracking-box">
                <span style="font-size: 14px; font-weight: bold; letter-spacing: 1px;">{{ $package->code_suivi }}</span>
            </div>
        </div>
    </div>

    <table class="content-grid">
        <tr>
            <td class="info-pane" style="border-right: 1px solid #edf2f7;">
                <span class="pane-title">Expéditeur</span>
                <span class="data-label">Nom Complet:</span> <span class="data-value">{{ $package->nom_expediteur }}</span>
                <span class="data-label">Contact:</span> <span class="data-value">{{ $package->telephone_expediteur }}</span>
                <span class="data-label">Agence:</span> <span class="data-value">{{ $package->agence->nom ?? 'Agence Centrale' }}</span>
            </td>
            <td class="info-pane">
                <span class="pane-title">Destinataire</span>
                <span class="data-label">Nom Complet:</span> <span class="data-value">{{ $package->nom_destinataire }}</span>
                <span class="data-label">Contact:</span> <span class="data-value">{{ $package->telephone_destinataire }}</span>
                <span class="data-label">Date de dépôt:</span> <span class="data-value">{{ \Carbon\Carbon::parse($package->date_envoi)->format('d F Y') }}</span>
            </td>
        </tr>
    </table>

    <div class="details-section">
        <span class="pane-title">Spécifications du chargement</span>
        <table style="width: 100%;">
            <tr>
                <td><span class="data-label">Nature:</span> <span class="data-value">{{ $package->type_colis }}</span></td>
                <td style="text-align: center;"><span class="data-label">Poids Certifié:</span> <span class="data-value">{{ $package->poids }} KG</span></td>
                <td style="text-align: right;"><span class="data-label">État du suivi:</span> <span class="data-value" style="color: #38a169;">● {{ $package->statut }}</span></td>
            </tr>
        </table>
    </div>

    <table class="footer-grid">
        <tr>
            <td class="qr-box">
                <img src="data:image/svg+xml;base64,{{ $qrcode }}" style="width: 70px;">
            </td>
            <td class="price-display">
                <span class="data-label">Net à payer (TTC)</span><br>
                <span class="price-value">{{ number_format($package->prix, 0, ',', ' ') }} FCFA</span>
            </td>
        </tr>
    </table>

    <div class="instructions">
        <strong>IMPORTANT :</strong> Présentation de la CNI originale obligatoire. Signalez tout dommage avant signature.
    </div>

    <div class="signature-container">
        <div class="sig-block">Visa Agence</div>
        <div class="sig-block" style="float: right;">Signature Client</div>
    </div>

    <div class="sys-footer">
        Généré par Transit-Eye Logix v2.0 | Kenne Souffo Amstron Dessaïe
    </div>
</div>

</body>
</html>