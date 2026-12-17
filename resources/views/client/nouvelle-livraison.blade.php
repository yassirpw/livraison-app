<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nouvelle livraison | NEXA</title>
<style>
* { box-sizing: border-box; }
body { margin: 0; font-family: Arial, sans-serif; background: #f4f6fa; color: #172b45; }
header { background: #12243a; color: white; padding: 24px 35px; }
main { max-width: 850px; margin: 30px auto; padding: 20px; }
.form-box { background: white; padding: 28px; border-radius: 12px; margin-bottom: 22px; }
h2 { color: #142b45; }
.grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.field { margin-bottom: 16px; }
label { display: block; font-weight: bold; font-size: 14px; margin-bottom: 7px; }
input, select, textarea { width: 100%; padding: 12px; border: 1px solid #d8dee7; border-radius: 6px; font: inherit; }
textarea { min-height: 85px; resize: vertical; }
button { padding: 14px 22px; background: #142b45; color: white; border: 0; border-radius: 6px; cursor: pointer; }
.message { padding: 14px; border-radius: 7px; margin-bottom: 20px; }
.error { background: #ffe5e5; color: #b42323; }
.success { background: #e2f7e9; color: #18743b; }
.note { color: #778493; font-size: 13px; margin-top: 6px; }
@media(max-width: 600px) { .grid { grid-template-columns: 1fr; } }
</style>
</head>
<body>
<header>
    <h1>NEXA | Nouvelle livraison</h1>
    <p>Création d'une nouvelle commande</p>
</header>
<main>
    <a href="/client/dashboard" style="display:inline-block; margin-bottom:20px; color:#142b45; text-decoration:none; font-weight:bold;">← Retour au tableau de bord</a>
@if($successInfo)
    <div class="message success">
        <h2>Livraison créée avec succès !</h2>
        <p>Votre numéro de suivi :</p>
        <h2>{{ $successInfo->tracking_number }}</h2>
        <p>Poids : {{ $successInfo->weight }} kg</p>
        <p>Frais de livraison : {{ number_format((float)$successInfo->shipping_cost, 2) }} DH</p>
    </div>
@endif
@if($errors->any())
    <div class="message error">
        <ul>@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
    </div>
@endif

<div class="form-box">
    <h2>Informations de l'expéditeur</h2>
    <form method="POST" action="/client/nouvelle-livraison">
        @csrf
        <div class="grid">
            <div class="field"><label>Nom de l'expéditeur *</label><input name="sender_name" required value="{{ old('sender_name', $client->name) }}"></div>
            <div class="field"><label>Téléphone de l'expéditeur *</label><input name="sender_phone" required value="{{ old('sender_phone', $client->phone) }}"></div>
            <div class="field"><label>Adresse de l'expéditeur *</label><input name="sender_address" required value="{{ old('sender_address', $client->adresse) }}"></div>
            <div class="field"><label>Ville de départ *</label>
                <select name="sender_city_id" required>
                    <option value="">Choisir une ville</option>
                    @foreach($villes as $v)
                        <option value="{{ $v->id }}" {{ (int)old('sender_city_id', $client->ville_id) === (int)$v->id ? 'selected' : '' }}>{{ $v->nom }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <h2>Informations du destinataire</h2>
        <div class="grid">
            <div class="field"><label>Nom du destinataire *</label><input name="recipient_name" required value="{{ old('recipient_name') }}"></div>
            <div class="field"><label>Téléphone du destinataire *</label><input name="recipient_phone" required value="{{ old('recipient_phone') }}"></div>
            <div class="field"><label>Adresse de livraison *</label><input name="delivery_address" required value="{{ old('delivery_address') }}"></div>
            <div class="field"><label>Ville de destination *</label>
                <select name="delivery_city_id" required>
                    <option value="">Choisir une ville</option>
                    @foreach($villes as $v)
                        <option value="{{ $v->id }}" {{ (int)old('delivery_city_id') === (int)$v->id ? 'selected' : '' }}>{{ $v->nom }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <h2>Informations du colis</h2>
        <div class="grid">
            <div class="field"><label>Description du colis</label><textarea name="description">{{ old('description') }}</textarea></div>
            <div class="field"><label>Poids (kg) *</label><input type="number" name="weight" min="0.01" step="0.01" required value="{{ old('weight') }}"></div>
            <div class="field"><label>Type de service *</label>
                <select name="type_service" required>
                    <option value="standard" {{ old('type_service','standard') === 'standard' ? 'selected' : '' }}>Standard</option>
                    <option value="express" {{ old('type_service') === 'express' ? 'selected' : '' }}>Express</option>
                </select>
            </div>
            <div class="field"><label>Montant COD (DH)</label><input type="number" name="cod_amount" min="0" step="0.01" value="{{ old('cod_amount','0') }}"><p class="note">Montant à encaisser auprès du destinataire.</p></div>
        </div>
        <button type="submit">Créer la livraison</button>
    </form>
</div>
</main>
</body>
</html>