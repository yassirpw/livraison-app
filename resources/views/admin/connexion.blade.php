<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>NEXA - Espace Employeur</title>
<style>
body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f4f6fa; margin: 0; }
.carte { background: white; padding: 35px 30px; border-radius: 16px; box-shadow: 0 8px 30px rgba(0,0,0,0.1); width: 100%; max-width: 420px; text-align: center; }
h1 { color: #d5a72e; letter-spacing: 4px; margin-bottom: 10px; }
h2 { color: #172b45; margin-bottom: 8px; }
.intro { color: #777; font-size: 14px; margin-bottom: 25px; }
label { display: block; text-align: left; margin: 14px 0 6px; font-weight: bold; font-size: 14px; color: #26364d; }
input { width: 100%; padding: 12px; border: 1px solid #dce1e9; border-radius: 8px; box-sizing: border-box; }
button { width: 100%; margin-top: 22px; padding: 14px; background: #172943; color: white; border: 0; border-radius: 8px; cursor: pointer; font-weight: bold; }
button:hover { background: #d5a72e; color: #172943; }
.erreur { background: #ffe5e5; color: #b42323; padding: 12px; border-radius: 6px; margin-bottom: 15px; text-align: left; font-size: 14px; }
a { display: inline-block; margin-top: 20px; color: #b58b20; text-decoration: none; font-size: 14px; }
</style>
</head>
<body>
<div class="carte">
    <h1>NEXA</h1>
    <h2>Espace Employeur</h2>
    <p class="intro">Accès réservé à l'administration et aux livreurs</p>

    @if($errors->any())
        <div class="erreur">{{ $errors->first() }}</div>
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