<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reçu de Livraison - {{ $colis->code_suivi }}</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .info-section { margin-top: 20px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .footer { margin-top: 50px; text-align: center; font-style: italic; font-size: 12px; }
        .badge { font-weight: bold; color: #007bff; }
    </style>
</head>
<body>
    <div class="header">
        <h1>TRANSIT-EYE</h1>
        <p>Logistique & Suivi de Colis Interurbain</p>
    </div>

    <div class="info-section">
        <p><strong>Code de Suivi :</strong> <span class="badge">{{ $colis->code_suivi }}</span></p>
        <p><strong>Date :</strong> {{ date('d/m/Y H:i') }}</p>
    </div>

    <table class="table">
        <tr>
            <th colspan="2" style="background-color: #f2f2f2;">INFORMATIONS EXPÉDITION</th>
        </tr>
        <tr>
            <td><strong>Expéditeur :</strong> {{ $colis->nom_expediteur }}</td>
            <td><strong>Destinataire :</strong> {{ $colis->nom_destinataire }}</td>
        </tr>
        <tr>
            <td><strong>Agence Départ :</strong> {{ $colis->agence?->name ?? 'N/A' }}</td>
            <td><strong>Téléphone Dest. :</strong> {{ $colis->telephone_destinataire }}</td>
        </tr>
    </table>

    <table class="table">
        <tr>
            <th>Type de Colis</th>
            <th>Poids (kg)</th>
            <th>Statut Initial</th>
        </tr>
        <tr>
            <td>{{ $colis->type_colis }}</td>
            <td>{{ $colis->poids }} kg</td>
            <td>{{ $colis->statut }}</td>
        </tr>
    </table>

    <div class="footer">
        <p>Merci de nous avoir fait confiance. Présentez ce reçu pour le retrait du colis.</p>
        <p>Transit-Eye - Système de gestion intelligent</p>
    </div>
</body>
</html>