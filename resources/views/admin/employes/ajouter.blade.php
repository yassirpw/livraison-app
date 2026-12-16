<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ajouter un employé | NEXA</title>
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
    <h1>NEXA | Ajouter un employé</h1>
</header>

<main>

<a class="back" href="/admin/employes">← Retour à la gestion des employés</a>

<div class="form-box">

    <h2>Informations du nouvel employé</h2>

    @if(session('success'))
        <div class="message success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="message error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="/admin/employes/ajouter">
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
            <label>Téléphone</label>
            <input type="text" name="phone" value="{{ old('phone') }}">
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
            <label>Poste *</label>
            <select name="poste" required>
                <option value="">Choisir un poste</option>
                <option value="Responsable agence" {{ old('poste') == 'Responsable agence' ? 'selected' : '' }}>Responsable agence</option>
                <option value="Agent de tri" {{ old('poste') == 'Agent de tri' ? 'selected' : '' }}>Agent de tri</option>
                <option value="Agent de réception" {{ old('poste') == 'Agent de réception' ? 'selected' : '' }}>Agent de réception</option>
                <option value="Agent administratif" {{ old('poste') == 'Agent administratif' ? 'selected' : '' }}>Agent administratif</option>
                <option value="Agent de stock" {{ old('poste') == 'Agent de stock' ? 'selected' : '' }}>Agent de stock</option>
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
            <label>Date d'embauche</label>
            <input type="date" name="date_embauche" value="{{ old('date_embauche') }}">
        </div>

        <button type="submit">Ajouter l'employé</button>

    </form>

</div>

</main>
</body>
</html>