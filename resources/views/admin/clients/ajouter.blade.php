<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ajouter un client | NEXA</title>
<style>
/* ... (copie tout le CSS de son code) ... */
</style>
</head>
<body>

<header>
    <h1>NEXA | Ajouter un client</h1>
</header>

<main>

<a class="back" href="/admin/clients">← Retour à la gestion des clients</a>

<div class="form-box">

    <h2>Informations du nouveau client</h2>

    @if(session('success'))
        <div class="message success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="message error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="/admin/clients/ajouter">
        @csrf

        <div class="field">
            <label>Nom complet</label>
            <input type="text" name="name" required value="{{ old('name') }}">
        </div>

        <div class="field">
            <label>Adresse email</label>
            <input type="email" name="email" required value="{{ old('email') }}">
        </div>

        <div class="field">
            <label>Téléphone</label>
            <input type="text" name="phone" value="{{ old('phone') }}">
        </div>

        <div class="field">
            <label>Mot de passe initial</label>
            <input type="password" name="password" minlength="10" required>
        </div>

        <div class="field">
            <label>Type de client</label>
            <select name="type_client" id="type_client">
                <option value="particulier" {{ old('type_client') == 'particulier' ? 'selected' : '' }}>Particulier</option>
                <option value="entreprise" {{ old('type_client') == 'entreprise' ? 'selected' : '' }}>Entreprise</option>
            </select>
        </div>

        <div class="field">
            <label>Nom de l'entreprise (si applicable)</label>
            <input type="text" name="raison_sociale" value="{{ old('raison_sociale') }}">
        </div>

        <div class="field">
            <label>Adresse</label>
            <input type="text" name="adresse" value="{{ old('adresse') }}">
        </div>

        <div class="field">
            <label>Ville</label>
            <select name="ville_id" required>
                <option value="">Choisir une ville</option>
                @foreach($villes as $ville)
                    <option value="{{ $ville->id }}" {{ old('ville_id') == $ville->id ? 'selected' : '' }}>
                        {{ $ville->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label>Code postal</label>
            <input type="text" name="code_postal" value="{{ old('code_postal') }}">
        </div>

        <div class="actions">
            <button type="submit">Ajouter le client</button>
            <a href="/admin/clients">Annuler</a>
        </div>

    </form>

</div>

</main>
</body>
</html>