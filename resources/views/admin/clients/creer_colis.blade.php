<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau Colis - NEXA</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7fafc; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #2d3748; text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #4a5568; font-weight: bold; }
        input, select { width: 100%; padding: 10px; border: 1px solid #cbd5e0; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #38a169; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; margin-top: 10px; }
        .btn-retour { display: block; text-align: center; margin-top: 15px; color: #3182ce; text-decoration: none; }
    </style>
</head>
<body>

    <div class="container">
        <h1>Créer un nouveau colis</h1>

        <form action="/client/colis" method="POST">
            @csrf <!-- Sécurité Laravel -->

            <div class="form-group">
                <label>Nom de l'expéditeur</label>
                <input type="text" name="nom_expediteur" value="{{ Auth::user()->name }}" required>
            </div>

            <div class="form-group">
                <label>Adresse de destination</label>
                <input type="text" name="adresse_destination" placeholder="Ex: 123 Rue de Casablanca" required>
            </div>

            <div class="form-group">
                <label>Numéro de suivi (Généré automatiquement pour l'instant)</label>
                <!-- On va générer un faux numéro unique ici pour l'exemple -->
                <input type="text" name="numero_suivi" value="NEXA-{{ rand(10000, 99999) }}" readonly>
            </div>

            <button type="submit">Créer le colis</button>
        </form>

        <a href="/client/dashboard" class="btn-retour">← Retour au tableau de bord</a>
    </div>

</body>
</html>