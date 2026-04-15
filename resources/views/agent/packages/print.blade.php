@php
    $logoPath = public_path('adminlte/dist/img/transit-eye-logo.png');
    $logoData = '';
    if (file_exists($logoPath)) {
        $logoData = base64_encode(file_get_contents($logoPath));
    }
@endphp

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bordereau Transit-Eye - {{ $package->code_suivi }}</title>
    <style>
        /* CONFIGURATION DU FORMAT TICKET */
        :root {
            --ticket-width: 100mm; /* Largeur fixe type ticket large */
            --blue-admin: #1a365d; /* Le bleu de la photo 2 */
        }

        body { 
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; 
            margin: 0; 
            padding: 0; 
            background-color: #f4f4f4; /* Gris pour détacher le ticket à l'écran */
            display: flex;
            justify-content: center;
            padding-top: 20px;
        }

        /* Le conteneur qui fige la taille */
        .ticket-compact {
            width: var(--ticket-width);
            background: white;
            border: 1px solid #ddd;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            overflow: hidden; /* Empêche tout dépassement */
            box-sizing: border-box;
        }

        /* HEADER BLEU FONCÉ (Comme Photo 2) */
        .header {
            background-color: var(--blue-admin);
            color: #ffffff;
            padding: 15px;
            overflow: hidden; /* Fix pour les floats */
            position: relative;
        }

        .logo-container {
            float: left;
            width: 60%;
        }

        .logo-img {
            width: 100%; /* S'adapte au container */
            max-width: 150px;
            display: block;
        }

        .tracking-section {
            float: right;
            text-align: right;
            width: 38%;
            margin-top: 5px;
        }

        .tracking-box {
            background: rgba(255,255,255,0.1);
            padding: 5px;
            border-radius: 4px;
            margin-top: 3px;
            border: 1px solid rgba(255,255,255,0.2);
            font-family: 'Courier New', Courier, monospace; /* Style code */
        }

        /* GRILLE D'INFOS COMPACTE */
        .content {
            padding: 15px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            margin-bottom: 10px;
        }

        .info-table td {
            vertical-align: top;
            padding: 4px 0;
        }

        .pane-title { 
            font-size: 10px; 
            font-weight: bold; 
            color: #3182ce; 
            text-transform: uppercase; 
            border-bottom: 1px solid #ebf4ff;
            margin-bottom: 5px;
            display: block;
        }

        .data-label { font-size: 8px; color: #718096; text-transform: uppercase; font-weight: bold; }
        .data-value { font-size: 11px; font-weight: 600; color: #2d3748; display: block; }

        /* TRAJET */
        .route-section {
            background-color: #f8fafc;
            padding: 10px;
            border-radius: 4px;
            margin: 10px 0;
            text-align: center;
            border: 1px solid #edf2f7;
        }

        .route-section strong { font-size: 16px; color: #1a365d; }
        .route-section span { font-size: 18px; color: #4299e1; margin: 0 10px; }

        /* PRIX ET QR */
        .footer-table {
            width: 100%;
            margin-top: 15px;
            border-top: 1px solid #edf2f7;
            padding-top: 10px;
        }

        .price-display {
            text-align: right;
            vertical-align: middle;
        }

        .price-value { 
            font-size: 24px; 
            font-weight: 800; 
            color: var(--blue-admin); 
        }

        /* SIGNATURES */
        .signature-space {
            margin-top: 25px;
            display: flex;
            justify-content: space-between;
            font-size: 9px;
            color: #718096;
            text-align: center;
        }

        .sig-box {
            width: 45%;
            border-top: 1px dashed #cbd5e0;
            padding-top: 5px;
        }

        /* CONFIG PRINT NAVIGATEUR */
        @media print {
            body { 
                background: white; 
                padding: 0; 
                margin: 0;
                display: block; /* Annule le flex */
            }

            .no-print { display: none !important; }

            .ticket-compact {
                width: var(--ticket-width);
                border: none;
                box-shadow: none;
                margin: 0;
                position: absolute;
                top: 0;
                left: 0;
            }

            /* Force l'impression des couleurs d'arrière-plan (Chrome/Edge) */
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body onload="window.print()">

<div class="no-print" style="position: fixed; top: 10px; right: 10px; z-index: 100;">
    <button onclick="window.print()" style="padding: 10px 20px; background: #2b6cb0; color: white; border: none; border-radius: 5px; cursor: pointer; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">
        Imprimer le Ticket
    </button>
</div>

<div class="ticket-compact">
    
    <div class="header">
        <div class="logo-container">
            @if($logoData)
                <img src="data:image/png;base64,{{ $logoData }}" class="logo-img" alt="Transit-Eye Logo">
            @else
                <h1 style="margin:0; font-size:20px;">TRANSIT-EYE</h1>
            @endif
            <div style="font-size: 7px; margin-top: 3px; opacity: 0.8;">TRACKING • LOGISTICS • INTELLIGENCE</div>
        </div>
        
        <div class="tracking-section">
            <span style="font-size: 7px; text-transform: uppercase;">N° de suivi</span>
            <div class="tracking-box">
                <span style="font-size: 12px; font-weight: bold;">{{ $package->code_suivi }}</span>
            </div>
        </div>
    </div>

    <div class="content">
        <table class="info-table">
            <tr>
                <td style="width: 50%; border-right: 1px solid #edf2f7; padding-right: 10px;">
                    <span class="pane-title">Expéditeur</span>
                    <span class="data-label">Nom:</span> <span class="data-value">{{ $package->nom_expediteur }}</span>
                    <span class="data-label">Tél:</span> <span class="data-value">{{ $package->telephone_expediteur }}</span>
                </td>
                <td style="padding-left: 10px;">
                    <span class="pane-title">Destinataire</span>
                    <span class="data-label">Nom:</span> <span class="data-value">{{ $package->nom_destinataire }}</span>
                    <span class="data-label">Tél:</span> <span class="data-value">{{ $package->telephone_destinataire }}</span>
                </td>
            </tr>
        </table>

        <div class="route-section">
            <strong>{{ $package->agenceDepart->name ?? 'Douala' }}</strong>
            <span>➞</span>
            <strong>{{ $package->agenceDestination->name ?? 'Yaoundé' }}</strong>
        </div>

        <table class="info-table" style="margin-top: 10px;">
            <tr>
                <td><span class="data-label">Nature:</span> <span class="data-value">{{ $package->type_colis }}</span></td>
                <td style="text-align: center;"><span class="data-label">Poids:</span> <span class="data-value">{{ $package->poids }} KG</span></td>
                <td style="text-align: right;"><span class="data-label">Date:</span> <span class="data-value">{{ $package->created_at->format('d/m/Y') }}</span></td>
            </tr>
        </table>

        <table class="footer-table">
            <tr>
                <td style="width: 70px;">
                    {{-- QR Code passé depuis le contrôleur --}}
                    <img src="data:image/svg+xml;base64,{{ $qrcode }}" style="width: 65px; height: 65px; display: block;">
                </td>
                <td class="price-display">
                    <span class="data-label">Net à payer (TTC)</span><br>
                    <span class="price-value">{{ number_format($package->prix, 0, ',', ' ') }} FCFA</span>
                </td>
            </tr>
        </table>

        <div style="background: #fffaf0; border-left: 3px solid #ed8936; padding: 8px; margin-top: 15px; font-size: 8px; color: #744210; line-height: 1.3;">
            <strong>IMPORTANT :</strong> CNI originale obligatoire pour le retrait. Signalez tout dommage avant signature.
        </div>

        <div class="signature-space">
            <div class="sig-box">Visa Agence</div>
            <div class="sig-box">Signature Client</div>
        </div>

        <div style="text-align: center; font-size: 7px; color: #a0aec0; margin-top: 20px; padding-top: 10px; border-top: 1px solid #edf2f7;">
            Transit-Eye Logix v2.0 | Généré le {{ date('d/m/Y H:i') }}
        </div>
    </div>
</div>

</body>
</html>