<!DOCTYPE html>
<html>
<head>
    <title>Transit-Eye - Liste des Colis</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2 class="mb-4">Colis Enregistrés</h2>
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Code de Suivi</th>
                <th>Description</th>
                <th>Poids (kg)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($packages as $package)
            <tr>
                <td>{{ $package->id }}</td>
                <td><strong>{{ $package->tracking_code }}</strong></td>
                <td>{{ $package->description }}</td>
                <td>{{ $package->weight }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>