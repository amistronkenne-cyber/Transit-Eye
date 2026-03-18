<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bordereau d'expédition - {{ $colis->code_suivi }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; font-size: 12px; margin: 0; padding: 0; }
        .container { padding: 20px; border: 2px solid #000; margin: 10px; position: relative; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .logo { font-size: 24px; font-weight: bold; color: #004085; text-transform: uppercase; }
        .section-title { background: #eee; padding: 5px; font-weight: bold; text-transform: uppercase; border: 1px solid #ccc; margin-top: 15px; }
        .info-table { width: 100%; border-collapse: collapse; margin-top: 5px; }
        .info-table td { padding: 8px; border: 1px solid #ddd; width: 50%; vertical-align: top; }
        .qr-section { float: right; text-align: center; width: 140px; margin-top: 20px; }
        .qr-section img { width: 110px; height: 110px; border: 1px solid #ccc; padding: 5px; background: #fff; }
        .footer { margin-top: 30px; font-size: 10px; text-align: center; color: #777; border-top: 1px solid #eee; padding-top: 10px; }
        .signature-box { margin-top: 40px; width: 100%; }
        .signature { display: inline-block; width: 45%; border-top: 1px solid #000; text-align: center; padding-top: 5px; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div class="logo">Transit-Eye Cameroon</div>
        <div>Service de Transport Interurbain & Logistique</div>
        <div style="margin-top: 5px;"><strong>BORDEREAU D'EXPÉDITION N° : {{ $colis->code_suivi }}</strong></div>
    </div>

    <table class="info-table">
        <tr>
            <td>
                <strong>EXPÉDITEUR</strong><br>
                Nom : {{ $colis->nom_expediteur }}<br>
                Agence de départ : {{ $colis->agence->name ?? 'Non définie' }}
            </td>
            <td>
                <strong>DESTINATAIRE</strong><br>
                Nom : {{ $colis->nom_destinataire }}<br>
                Téléphone : {{ $colis->telephone_destinataire }}
            </td>
        </tr>
    </table>

    <div class="section-title">Détails du Colis</div>
    <table class="info-table">
        <tr>
            <td>
                <strong>Description :</strong> {{ $colis->description ?? 'N/A' }}<br>
                <strong>Type :</strong> {{ $colis->type_colis ?? 'Standard' }}
            </td>
            <td>
                <strong>Poids :</strong> {{ $colis->poids }} kg<br>
                <strong>Date d'envoi :</strong> {{ \Carbon\Carbon::parse($colis->date_envoi)->format('d/m/Y') }}
            </td>
        </tr>
    </table>

    <div style="overflow: hidden; min-height: 150px;">
        <div style="float: left; width: 60%; margin-top: 20px;">
            <p><strong>IMPORTANT :</strong><br>
            Veuillez présenter ce bordereau pour le retrait du colis. 
            Scannez le code ci-contre pour suivre l'acheminement en temps réel.</p>
        </div>
        <div class="qr-section">
            <img src="data:image/svg+xml;base64,{{ base64_encode($qrcode) }}" alt="QR Code">
            <div style="font-size: 9px; font-weight: bold; margin-top: 5px;">SCANNER POUR LE SUIVI</div>
        </div>
    </div>

    <div class="signature-box">
        <div class="signature" style="float: left;">Signature Agence</div>
        <div class="signature" style="float: right;">Signature Client</div>
    </div>
    <div style="clear: both;"></div>
    <div class="footer">
        Transit-Eye © 2026 - Développé par Kenne Souffo Amstron Dessaïe
    </div>
</div>
</body>
</html>