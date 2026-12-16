<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>NEXA - Connexion</title>
<style>
body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f4f6fa; margin: 0; }
.login { background: white; width: 440px; max-width: 100%; padding: 45px 40px; text-align: center; border-radius: 18px; box-shadow: 0 15px 45px rgba(0,0,0,0.25); }
.login h1 { font-size: 36px; letter-spacing: 5px; color: #d5a72e; margin-bottom: 15px; }
.login h2 { color: #171a43; font-size: 25px; margin-bottom: 12px; }
.login p { color: #777; font-size: 14px; margin: 15px 0; }
.login form { display: flex; flex-direction: column; text-align: left; margin-top: 25px; }
.login label { font-size: 14px; font-weight: 600; color: #26364d; margin: 12px 0 5px; }
.login input { width: 100%; padding: 14px; border: 1px solid #dce1e9; border-radius: 8px; box-sizing: border-box; font-size: 14px; }
.login button { width: 100%; margin-top: 25px; padding: 15px; background: #172943; color: white; border: 0; border-radius: 8px; cursor: pointer; font-size: 15px; }
.login button:hover { background: #d5a72e; color: #172943; }
.login a { display: inline-block; color: #b58b20; text-decoration: none; font-size: 14px; font-weight: 600; margin-top: 10px; }
.error { color: #b42323; background: #ffe5e5; padding: 12px; border-radius: 6px; margin-bottom: 15px; text-align: left; }
</style>
</head>
<body>
<div class="login">
    <h1>NEXA</h1>
    <h2>Espace Client</h2>
    <p>Connectez-vous pour suivre vos colis</p>

    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form action="/connexion" method="POST">
        @csrf
        <label for="email">Adresse e-mail</label>
        <input type="email" name="email" id="email" placeholder="exemple@gmail.com" required>
        <label for="password">Mot de passe</label>
        <input type="password" name="password" id="password" placeholder="Votre mot de passe" required>
        <button type="submit">Se connecter</button>
    </form>

    <a href="/inscription">Pas encore de compte ? Devenir client</a><br>
    <a href="/" style="color:#777;font-size:12px;">← Retour à l'accueil</a>
</div>
</body>
</html>