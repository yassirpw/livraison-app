<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Inscription - NEXA</title>
<style>
body { font-family: Arial; background: #f4f6fa; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
.form-box { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 420px; max-width: 90%; }
h2 { color: #142b45; text-align: center; }
label { display: block; margin-top: 12px; font-weight: bold; font-size: 14px; }
input, select { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #d8dee7; border-radius: 6px; box-sizing: border-box; }
button { width: 100%; margin-top: 20px; padding: 12px; background: #142b45; color: white; border: 0; border-radius: 6px; cursor: pointer; font-size: 15px; }
.error { color: #b42323; background: #ffe5e5; padding: 10px; border-radius: 6px; margin-bottom: 10px; font-size: 13px; }
.links { text-align: center; margin-top: 15px; font-size: 14px; }
.links a { color: #3182ce; text-decoration: none; }
</style>
</head>
<body>
<div class="form-box">
    <h2>Devenir client NEXA</h2>

    @if($errors->any())
        <div class="error">
            <ul>@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="/inscription" method="POST">
        @csrf
        <label>Nom complet *</label>
        <input type="text" name="name" required value="{{ old('name') }}">

        <label>Email *</label>
        <input type="email" name="email" required value="{{ old('email') }}">

        <label>Téléphone</label>
        <input type="text" name="phone" value="{{ old('phone') }}">

        <label>Mot de passe * (min 10 caractères)</label>
        <input type="password" name="password" minlength="10" required>

        <label>Confirmer le mot de passe *</label>
        <input type="password" name="password_confirmation" minlength="10" required>

        <label>Adresse</label>
        <input type="text" name="adresse" value="{{ old('adresse') }}">

        <label>Ville</label>
        <select name="ville_id">
            <option value="">Choisir une ville</option>
            @php
                $villes = \Illuminate\Support\Facades\DB::table('villes')->where('statut','active')->orderBy('nom')->get();
            @endphp
            @foreach($villes as $v)
                <option value="{{ $v->id }}" {{ old('ville_id') == $v->id ? 'selected' : '' }}>{{ $v->nom }}</option>
            @endforeach
        </select>

        <button type="submit">Créer mon compte</button>
    </form>

    <div class="links">
        Déjà client ? <a href="/connexion">Se connecter</a><br>
        <a href="/" style="color:#777;">← Retour à l'accueil</a>
    </div>
</div>
</body>
</html>