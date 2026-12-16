<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ajouter un livreur | NEXA</title>
<style>
* { box-sizing: border-box; }
body { margin: 0; font-family: Arial, sans-serif; background: #f4f6fa; color: #172b45; }
header { background: #12243a; color: white; padding: 22px 35px; }
main { max-width: 750px; margin: 35px auto; padding: 20px; }
.back { display: inline-block; margin-bottom: 20px; color: #25466a; text-decoration: none; }
.form-box { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 3px 15px rgba(0,0,0,0.05); }
.field { margin-bottom: 18px; }
label { display: block; margin-bottom: 7px; font-weight: bold; font-size: 14px; }
input, select { width: 100%; padding: 12px; border: 1px solid #d8dee7; border-radius: 6px; background: white; }
button { background: #142b45; color: white; border: 0; border-radius: 6px; padding: 13px 22px; cursor: pointer; }
.message { padding: 13px; border-radius: 7px; margin-bottom: 20px; }
.success { background: #e2f7e9; color: #18743b; }
.error { background: #ffe5e5; color: #b42323; }
</style>
</head>
<body>

<header>
    <h1>NEXA | Ajouter un livreur</h1>
</header>

<main>

<a class="back" href="/admin/livreurs">← Retour à la gestion des livreurs</a>

<div class="form-box">

    <h2>Informations du nouveau livreur</h2>

    @if(session('success'))
        <div class="message success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="message error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="/admin/livreurs/ajouter">
        @csrf

        <div class="field">
            <label>Nom complet *</label>
            <input type="text" name="name" required value="{{ old('name') }}">
        </div>

        <div class="field">
            <label>Email *</label>
            <input type="email" name="email" required value="{{ old('email') }}">
        </div>

        <div class="field">
            <label>Téléphone *</label>
            <input type="text" name="phone" required value="{{ old('phone') }}">
        </div>

        <div class="field">
            <label>Mot de passe initial *</label>
            <input type="password" name="password" minlength="10" required>
        </div>

        <div class="field">
            <label>Matricule *</label>
            <input type="text" name="matricule" required value="{{ old('matricule') }}">
        </div>

        <div class="field">
            <label>Catégorie du livreur *</label>
            <select name="type_livreur" required>
                <option value="">Choisir une catégorie</option>
                <option value="ramasseur" {{ old('type_livreur') == 'ramasseur' ? 'selected' : '' }}>Livreur ramasseur</option>
                <option value="distributeur" {{ old('type_livreur') == 'distributeur' ? 'selected' : '' }}>Livreur distributeur</option>
            </select>
        </div>

        <div class="field">
            <label>Agence d'affectation *</label>
            <select name="agence_id" required>
                <option value="">Choisir une agence</option>
                @foreach($agences as $agence)
                    <option value="{{ $agence->id }}" {{ old('agence_id') == $agence->id ? 'selected' : '' }}>
                        {{ $agence->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label>Numéro de permis</label>
            <input type="text" name="numero_permis" value="{{ old('numero_permis') }}">
        </div>

        <div class="field">
            <label>Type de véhicule</label>
            <select name="type_vehicule">
                <option value="">Choisir un véhicule</option>
                <option value="Moto" {{ old('type_vehicule') == 'Moto' ? 'selected' : '' }}>Moto</option>
                <option value="Voiture" {{ old('type_vehicule') == 'Voiture' ? 'selected' : '' }}>Voiture</option>
                <option value="Camion" {{ old('type_vehicule') == 'Camion' ? 'selected' : '' }}>Camion</option>
                <option value="Vélo" {{ old('type_vehicule') == 'Vélo' ? 'selected' : '' }}>Vélo</option>
                <option value="Autre" {{ old('type_vehicule') == 'Autre' ? 'selected' : '' }}>Autre</option>
            </select>
        </div>

        <div class="field">
            <label>Immatriculation</label>
            <input type="text" name="immatriculation" value="{{ old('immatriculation') }}">
        </div>

        <button type="submit">Ajouter le livreur</button>

    </form>

</div>

</main>
</body>
</html>