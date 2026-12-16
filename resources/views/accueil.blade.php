<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexa - Accueil</title>
    <!-- Lien vers le CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <!-- Petit style d'appoint pour la mise en page (si ton CSS ne gère pas tout) -->
    <style>
        body {
            background-image: url('{{ asset('images/bg.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white; /* Texte en blanc pour bien voir sur la photo */
        }
        .overlay {
            background-color: rgba(0, 0, 0, 0.4); /* Assombrit un peu l'image pour lire le texte */
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            width: 80%;
            max-width: 800px;
        }
        h1 { font-size: 3rem; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 2px; }
        p { font-size: 1.2rem; margin-bottom: 30px; }
        
        /* Le rectangle de suivi */
        .suivi-box {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 40px;
            background: white;
            padding: 15px;
            border-radius: 8px;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
        }
        .suivi-box input {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 250px;
            font-size: 1rem;
        }
        .suivi-box button {
            padding: 10px 20px;
            background-color: #2d3748;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        /* Les 3 boutons d'espaces */
        .espaces {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .btn-espace {
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            transition: 0.3s;
            display: inline-block;
            min-width: 200px;
        }
        .btn-devenir-client { background-color: #eab308; color: #1a202c; } /* Jaune */
        .btn-espace-client { background-color: #1e3a8a; color: white; } /* Bleu foncé */
        .btn-espace-employeur { background-color: #1e3a8a; color: white; } /* Bleu foncé */

        .btn-espace:hover { transform: scale(1.05); opacity: 0.9; }
        
        /* Le bloc quand on est connecté */
        .user-info { background: white; color: #333; padding: 20px; border-radius: 8px; margin-top: 20px; }
    </style>
</head>
<body>

    <div class="overlay">
        <!-- Le titre -->
        <h1>NEXA</h1>
        <p>Votre solution simple pour suivre vos colis.</p>

        <!-- Le rectangle de suivi de colis -->
    <form action="/suivi" method="GET" class="suivi-box">
        <input type="text" name="numero" placeholder="Numéro de colis" required>
        <button type="submit">Suivre</button>
    </form>

        <!-- Les 3 boutons -->
        <div class="espaces">
            <!-- Si l'utilisateur n'est PAS connecté -->
            @guest
                <a href="/inscription" class="btn-espace btn-devenir-client">Devenir client</a>
                <a href="/connexion" class="btn-espace btn-espace-client">Espace client</a>
                <a href="/admin/connexion" class="btn-espace btn-espace-employeur">Espace administrateur</a>
            @endguest

            <!-- Si l'utilisateur EST connecté -->
            @auth
                <div class="user-info">
                    <h3>Ravi de vous revoir, {{ Auth::user()->name }} !</h3>
                    <p>Votre rôle : <strong>{{ Auth::user()->role }}</strong></p>
                    
                    <!-- Formulaire de déconnexion -->
                    <form action="/deconnexion" method="POST" style="margin-top: 15px;">
                        @csrf
                        <button type="submit" class="btn-espace" style="background-color: #e53e3e; color: white; border: none; cursor: pointer;">Se déconnecter</button>
                    </form>
                </div>
            @endauth
        </div>
    </div>

</body>
</html>