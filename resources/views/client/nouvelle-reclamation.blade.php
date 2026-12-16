<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nouvelle réclamation | NEXA</title>
<style>
* { box-sizing: border-box; }
body { margin: 0; font-family: Arial, sans-serif; background: #f4f6fa; color: #172b45; }
header { background: #12243a; color: white; padding: 24px 35px; }
main { max-width: 750px; margin: 35px auto; padding: 20px; }
.form-box { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 3px 15px rgba(0,0,0,0.05); }
.back { display: inline-block; margin-bottom: 20px; color: #25466a; text-decoration: none; }
.field { margin-bottom: 19px; }
label { display: block; margin-bottom: 8px; font-weight: bold; font-size: 14px; }
input, select, textarea { width: 100%; padding: 12px; border: 1px solid #d8dee7; border-radius: 6px; background: white; font-family: Arial, sans-serif; }
textarea { min-height: 120px; resize: vertical; }
button { background: #142b45; color: white; border: 0; border-radius: 6px; padding: 13px 22px; cursor: pointer; }
.message { padding: 14px; border-radius: 7px; margin-bottom: 20px; }
.success { background: #e2f7e9; color: #18743b; }
.error { background: #ffe5e5; color: #b42323; }
.note { color: #778493; font-size: 13px; }
</style>
</head>
<body>
<header>
    <h1>NEXA | Nouvelle réclamation</h1>
    <p>Votre satisfaction est notre priorité.</p>
</header>
<main>
<a href="/client/dashboard" class="back">← Retour à mon espace client</a>
<div class="form-box">
    <h2>Déposer une réclamation</h2>

    @if(session('success'))
        <div class="message success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="message error">
            <ul>@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
        </div>
    @endif

    @if(count($livraisons) === 0)
        <p class="note">Vous devez avoir au moins une livraison pour déposer une réclamation.</p>
    @else
    <form method="POST" action="/client/nouvelle-reclamation">
        @csrf
        <div class="field">
            <label>Choisir le colis concerné *</label>
            <select name="livraison_id" required>
                <option value="">Sélectionner un colis</option>
                @foreach($livraisons as $l)
                    <option value="{{ $l->id }}" {{ old('livraison_id') == $l->id ? 'selected' : '' }}>
                        {{ $l->tracking_number }} — {{ $l->status }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label>Type de réclamation *</label>
            <select name="type_reclamation" required>
                <option value="">Choisir un type</option>
                <option value="retard_livraison" {{ old('type_reclamation') == 'retard_livraison' ? 'selected' : '' }}>Retard de livraison</option>
                <option value="colis_endommage" {{ old('type_reclamation') == 'colis_endommage' ? 'selected' : '' }}>Colis endommagé</option>
                <option value="colis_non_recu" {{ old('type_reclamation') == 'colis_non_recu' ? 'selected' : '' }}>Colis non reçu</option>
                <option value="probleme_livreur" {{ old('type_reclamation') == 'probleme_livreur' ? 'selected' : '' }}>Problème avec le livreur</option>
                <option value="autre" {{ old('type_reclamation') == 'autre' ? 'selected' : '' }}>Autre problème</option>
            </select>
        </div>
        <div class="field">
            <label>Sujet *</label>
            <input type="text" name="sujet" maxlength="180" placeholder="Exemple : Problème concernant mon colis" value="{{ old('sujet') }}" required>
        </div>
        <div class="field">
            <label>Description du problème *</label>
            <textarea name="description" placeholder="Décrivez votre problème..." required>{{ old('description') }}</textarea>
        </div>
        <button type="submit">Envoyer ma réclamation</button>
    </form>
    @endif
</div>
</main>
</body>
</html>