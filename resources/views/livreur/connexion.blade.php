<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXA - Espace Employeur</title>
    <!-- On utilise le même CSS que la connexion client -->
    <link rel="stylesheet" href="{{ asset('css/connexion.css') }}">
</head>
<body>

    <div class="login">
        
        <h1>NEXA</h1>
        <h2>Espace Employeur</h2>
        <p>Accès réservé aux employeurs et livreurs</p>

        @if ($errors->any())
            <div style="color: #e53e3e; background: #fff5f5; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px; text-align: left;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/admin/connexion" method="POST">
            @csrf

            <label for="email">Adresse e-mail professionnelle</label>
            <input type="email" name="email" id="email" placeholder="admin@nexa.ma" required>

            <label for="password">Mot de passe</label>
            <input type="password" name="password" id="password" placeholder="Votre mot de passe" required>

            <button type="submit">Accéder au panneau</button>
        </form>

        <a href="/">← Retour au site</a>

    </div>

</body>
</html>