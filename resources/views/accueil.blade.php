<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nexa - Accueil</title>
       <!-- Lien vers le CSS de ton ami -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body style="background-image: url('{{ asset('images/bg.jpg') }}'); background-size: cover; background-position: center;">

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