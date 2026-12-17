<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Suivi de colis - NEXA</title>
<style>
body { font-family: Arial, sans-serif; text-align: center; margin-top: 50px; background: #f4f6fa; color: #172b45; }
.resultat-box { background: white; padding: 30px; border-radius: 12px; display: inline-block; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 400px; max-width: 90%; }
h1 { color: #142b45; }
.statut { font-weight: bold; color: #3182ce; font-size: 1.2rem; }
.btn-retour { display: inline-block; margin-top: 20px; padding: 10px 20px; background-color: #e53e3e; color: white; text-decoration: none; border-radius: 5px; }
.error { color: #b42323; font-weight: bold; margin-top: 20px; }
.info { text-align: left; margin-top: 15px; background: #f8fafc; padding: 15px; border-radius: 8px; font-size: 14px; }
</style>
</head>
<body>
<div class="resultat-box">
    <h1>Suivi du colis</h1>
    <p>Numéro de suivi : <strong>{{ $numero }}</strong></p>

    @if($colis)
        <p>Statut actuel : <span class="statut">{{ $colis->status }}</span></p>
        <div class="info">
            <p><strong>Destinataire :</strong> {{ $colis->recipient_name }}</p>
            <p><strong>Trajet :</strong> {{ $colis->ville_depart }} → {{ $colis->ville_arrivee }}</p>
            <p><strong>Poids :</strong> {{ $colis->weight }} kg</p>
            <p><strong>Frais :</strong> {{ number_format((float)$colis->shipping_cost, 2) }} DH</p>
            <p><strong>Date de création :</strong> {{ date('d/m/Y', strtotime($colis->created_at)) }}</p>
        </div>
    @else
        <p class="error">Désolé, aucun colis ne correspond à ce numéro.</p>
    @endif

    <a href="/" class="btn-retour">Retour à l'accueil</a>
</div>
</body>
</html>