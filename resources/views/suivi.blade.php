<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Suivi de colis - Nexa</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin-top: 50px; background-color: #f7fafc; }
        .resultat-box { background: white; padding: 30px; border-radius: 8px; display: inline-block; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 400px; }
        .statut { font-weight: bold; color: #3182ce; font-size: 1.2rem; }
        .btn-retour { display: inline-block; margin-top: 20px; padding: 10px 20px; background-color: #e53e3e; color: white; text-decoration: none; border-radius: 5px; }
        .error { color: #e53e3e; font-weight: bold; margin-top: 20px; }
    </style>
</head>
<body>

    <div class="resultat-box">
        <h1>Suivi du colis</h1>
        
        <p>Numéro de suivi : <strong>{{ $numero }}</strong></p>

        @if($colis)
            <!-- SI LE COLIS EXISTE DANS LA BASE -->
            <p>Statut actuel : <span class="statut">{{ $colis->statut }}</span></p>
            <p>Destination : {{ $colis->adresse_destination }}</p>
            <p>Expéditeur : {{ $colis->nom_expediteur }}</p>
        @else
            <!-- SI LE COLIS N'EXISTE PAS -->
            <p class="error">Désolé, aucun colis ne correspond à ce numéro.</p>
        @endif

        <a href="/" class="btn-retour">Retour à l'accueil</a>
    </div>

</body>
</html>