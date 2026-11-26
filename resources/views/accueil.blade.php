<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nexa - Accueil</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin-top: 50px; background-color: #f7fafc; }
        h1 { color: #2d3748; }
        .btn { padding: 10px 20px; margin: 10px; text-decoration: none; color: white; border-radius: 5px; display: inline-block; }
        .btn-primary { background-color: #3182ce; }
        .btn-success { background-color: #38a169; }
        .btn-danger { background-color: #e53e3e; border: none; cursor: pointer; font-size: 16px;}
        .user-info { margin-top: 30px; padding: 20px; background: white; display: inline-block; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

    <h1>Bienvenue sur Nexa</h1>
    <p>Votre solution simple pour suivre vos colis.</p>

    <!-- SI L'UTILISATEUR EST CONNECTÉ -->
    @auth
        <div class="user-info">
            <h3>Ravi de vous revoir, {{ Auth::user()->name }} !</h3>
            <p>Votre rôle : <strong>{{ Auth::user()->role }}</strong></p>
            
            <!-- Formulaire de déconnexion -->
            <form action="/deconnexion" method="POST" style="margin-top: 15px;">
                @csrf
                <button type="submit" class="btn btn-danger">Se déconnecter</button>
            </form>
        </div>
    @endauth

    <!-- SI L'UTILISATEUR N'EST PAS CONNECTÉ -->
    @guest
        <div style="margin-top: 30px;">
            <a href="/inscription" class="btn btn-success">S'inscrire</a>
            <a href="/connexion" class="btn btn-primary">Se connecter</a>
        </div>
    @endguest

</body>
</html>