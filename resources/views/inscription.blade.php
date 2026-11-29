<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXA | Devenir client</title>
    <!-- Lien vers le CSS (on utilisera un fichier style.css ou le CSS intégré) -->
    <!-- <link rel="stylesheet" href="{{ asset('css/style.css') }}"> -->
    <link rel="stylesheet" href="{{ asset('css/inscription.css') }}">
    <style>
    .container {
        background-color: white; /* Force un fond blanc */
        color: black; /* Force le texte en noir */
        padding: 20px;
        margin: 50px auto;
        max-width: 500px;
        border-radius: 10px;
    }
</style>
</head>

<body>

    <div class="container">

        <div class="logo">NEXA</div>

        <h1>Devenir client</h1>
        <p class="subtitle">Créez votre compte et profitez de nos services</p>

        <!-- Affichage des erreurs -->
        @if ($errors->any())
            <div style="color: red; margin-bottom: 15px; background: #fff5f5; padding: 10px; border-radius: 5px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/inscription" method="POST" enctype="multipart/form-data">
            @csrf <!-- TRÈS IMPORTANT POUR LARAVEL -->

            <div class="form-group">
                <label>Nom complet</label>
                <!-- On change name="nom" en name="name" pour Laravel -->
                <input type="text" name="name" placeholder="Votre nom complet" required>
            </div>

            <div class="form-group">
                <label>Adresse e-mail</label>
                <input type="email" name="email" placeholder="exemple@gmail.com" required>
            </div>

            <div class="form-group">
                <label>Numéro de téléphone</label>
                <input type="tel" name="telephone" value="+212" placeholder="+212 XXXXXXXXX" required>
            </div>

            <div class="form-group">
                <label>Adresse</label>
                <input type="text" name="adresse" placeholder="Votre adresse" required>
            </div>

            <div class="form-group">
                <label>Ville</label>
                <input type="text" name="ville" placeholder="Votre ville" required>
            </div>

            <div class="form-group">
                <label>Numéro de la carte nationale (CIN)</label>
                <input type="text" name="cin" placeholder="Exemple : AB123456" required>
            </div>

            <div class="form-group">
                <label>Photo de la carte nationale</label>
                <input type="file" name="cin_photo" accept="image/png, image/jpeg" required>
                <small>Formats acceptés : JPG, PNG</small>
            </div>

            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" placeholder="Créer un mot de passe" required>
            </div>

            <div class="form-group">
                <label>Confirmer le mot de passe</label>
                <!-- Le champ de confirmation doit s'appeler "password_confirmation" pour Laravel -->
                <input type="password" name="password_confirmation" placeholder="Confirmer le mot de passe" required>
            </div>

            <button type="submit">Créer mon compte</button>

        </form>

        <p class="footer">
            Vous avez déjà un compte ?
            <a href="/connexion">Se connecter</a> <!-- On change client.php en /connexion -->
        </p>

    </div>

</body>
</html>