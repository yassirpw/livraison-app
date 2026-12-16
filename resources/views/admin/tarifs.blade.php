<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestion des tarifs | NEXA</title>
<style>
* { box-sizing: border-box; }
body { margin: 0; font-family: Arial, sans-serif; background: #f4f6fa; color: #172b45; }
header { background: #12243a; color: white; padding: 24px 35px; }
main { max-width: 1150px; margin: auto; padding: 30px; }
.back { display: inline-block; margin-bottom: 22px; color: #25466a; text-decoration: none; }
.form-box, .table-box { background: white; padding: 25px; border-radius: 12px; margin-bottom: 25px; }
.field { margin-bottom: 17px; }
label { display: block; margin-bottom: 7px; font-weight: bold; font-size: 14px; }
input, select { width: 100%; padding: 12px; border: 1px solid #d8dee7; border-radius: 6px; background: white; }
.grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px; }
button { background: #142b45; color: white; border: 0; border-radius: 6px; padding: 13px 22px; cursor: pointer; }
.message { padding: 13px; border-radius: 7px; margin-bottom: 20px; }
.success { background: #e2f7e9; color: #18743b; }
.error { background: #ffe5e5; color: #b42323; }
.table-wrapper { overflow-x: auto; }
table { width: 100%; min-width: 850px; border-collapse: collapse; }
th, td { padding: 13px; text-align: left; border-bottom: 1px solid #edf0f4; font-size: 13px; }
th { color: #718096; }
.empty { text-align: center; padding: 25px; color: #778493; }
@media(max-width: 600px) { main { padding: 15px; } .grid { grid-template-columns: 1fr; } }
</style>
</head>
<body>
<header>
    <h1>NEXA | Gestion des tarifs</h1>
    <p>Configuration des prix de livraison</p>
</header>
<main>
<a href="/admin/dashboard" class="back">← Retour au tableau de bord</a>

<div class="form-box">
    <h2>Ajouter un nouveau tarif</h2>

    @if(session('success'))
        <div class="message success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="message error">
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/admin/tarifs">
        @csrf
        <div class="grid">
            <div class="field">
                <label>Ville de départ</label>
                <select name="ville_depart_id" required>
                    <option value="">Choisir une ville</option>
                    @foreach($villes as $v)
                        <option value="{{ $v->id }}">{{ $v->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label>Ville d'arrivée</label>
                <select name="ville_arrivee_id" required>
                    <option value="">Choisir une ville</option>
                    @foreach($villes as $v)
                        <option value="{{ $v->id }}">{{ $v->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label>Poids minimum (kg)</label>
                <input type="number" name="poids_min" min="0" step="0.01" required>
            </div>
            <div class="field">
                <label>Poids maximum (kg)</label>
                <input type="number" name="poids_max" min="0.01" step="0.01" required>
            </div>
            <div class="field">
                <label>Prix de base (DH)</label>
                <input type="number" name="prix_base" min="0" step="0.01" required>
            </div>
            <div class="field">
                <label>Prix par kg supplémentaire (DH)</label>
                <input type="number" name="prix_kg_supplementaire" min="0" step="0.01" required>
            </div>
            <div class="field">
                <label>Type de service</label>
                <select name="type_service" required>
                    <option value="standard">Standard</option>
                    <option value="express">Express</option>
                </select>
            </div>
        </div>
        <button type="submit">Enregistrer le tarif</button>
    </form>
</div>

<div class="table-box">
    <h2>Liste des tarifs enregistrés</h2>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Départ</th><th>Arrivée</th><th>Poids min</th>
                    <th>Poids max</th><th>Prix de base</th><th>Prix/kg supp.</th><th>Service</th><th>Statut</th>
                </tr>
            </thead>
            <tbody>
            @forelse($tarifs as $t)
                <tr>
                    <td>{{ $t->id }}</td>
                    <td>{{ $t->depart }}</td>
                    <td>{{ $t->arrivee }}</td>
                    <td>{{ $t->poids_min }} kg</td>
                    <td>{{ $t->poids_max }} kg</td>
                    <td>{{ number_format((float)$t->prix_base, 2) }} DH</td>
                    <td>{{ number_format((float)$t->prix_kg_supplementaire, 2) }} DH</td>
                    <td>{{ ucfirst($t->type_service) }}</td>
                    <td>{{ $t->statut }}</td>
                </tr>
            @empty
                <tr><td colspan="9" class="empty">Aucun tarif enregistré pour le moment.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
</main>
</body>
</html>