<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXA - Connexion</title>
    
    <!-- On lie UNIQUEMENT le CSS de la connexion -->
    <link rel="stylesheet" href="{{ asset('css/connexion.css') }}">
</head>
<body>

    <!-- La classe "login" est très importante ici, c'est elle qui déclenche le fond bleu -->
    <div class="login">
        
        <h1>NEXA</h1>
        <h2>Espace Client</h2>
        <p>Connectez-vous pour suivre vos colis</p>

        <!-- Affichage des erreurs de connexion -->
        @if ($errors->any())
            <div style="color: #e53e3e; background: #fff5f5; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px; text-align: left;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/connexion" method="POST">
            @csrf

            <label for="email">Adresse e-mail</label>
            <input type="email" name="email" id="email" placeholder="exemple@gmail.com" required>

            <label for="password">Mot de passe</label>
            <input type="password" name="password" id="password" placeholder="Votre mot de passe" required>

            <button type="submit">Se connecter</button>
        </form>

        <!-- Lien vers l'inscription -->
        <a href="/inscription">Pas encore de compte ? Devenir client</a>
        
        <br><br>
        <!-- Lien pour retourner à l'accueil -->
        <a href="/" style="color: #777; font-size: 12px;">← Retour à l'accueil</a>

    </div>

</body>
</html>