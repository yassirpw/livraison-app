<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestion des clients | NEXA</title>
<style>
* { box-sizing: border-box; }
body { margin: 0; font-family: Arial, sans-serif; background: #f4f6fa; color: #172b45; }
header { background: #12243a; color: white; padding: 22px 35px; }
header h1 { margin: 0; }
header p { color: #c2cedb; margin-bottom: 0; }
main { padding: 30px; max-width: 1250px; margin: auto; }
.back { display: inline-block; color: #25466a; text-decoration: none; margin-bottom: 25px; }
.summary { background: white; padding: 22px; border-radius: 10px; margin-bottom: 22px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); }
.summary small { color: #778493; }
.summary h2 { margin-bottom: 0; font-size: 30px; }
.toolbar { background: white; padding: 20px; border-radius: 10px; margin-bottom: 22px; }
input, select { width: 100%; padding: 12px; border: 1px solid #d8dee7; border-radius: 6px; background: white; }
.search-input { max-width: 450px; }
button, .add-button { padding: 12px 20px; background: #142b45; color: white; border: 0; border-radius: 6px; cursor: pointer; text-decoration: none; display: inline-block; font-size: 14px; }
button:hover, .add-button:hover { opacity: .9; }
.add-button { background: #079b88; margin-bottom: 18px; }
.create-box { background: white; border-radius: 10px; margin-bottom: 22px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); }
.create-box summary { list-style: none; cursor: pointer; padding: 19px 22px; color: #087e73; font-weight: bold; }
.create-box summary::-webkit-details-marker { display: none; }
.create-form { padding: 22px; border-top: 1px solid #edf0f4; }
.create-form h2 { margin-top: 0; }
.form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 17px; }
.field label { display: block; margin-bottom: 7px; font-size: 13px; font-weight: bold; }
.full { grid-column: 1 / -1; }
.table-box { background: white; padding: 20px; border-radius: 10px; overflow-x: auto; }
table { width: 100%; border-collapse: collapse; min-width: 850px; }
th, td { padding: 14px; text-align: left; border-bottom: 1px solid #edf0f4; font-size: 13px; }
th { color: #718096; }
.status { padding: 5px 10px; border-radius: 20px; font-size: 12px; }
.active { background: #e2f7e9; color: #18743b; }
.inactive { background: #ffe5e5; color: #b42323; }
.empty { text-align: center; padding: 35px; color: #778493; }
.error { color: #b42323; background: #ffe5e5; padding: 15px; border-radius: 8px; margin-bottom: 18px; }
.success { color: #18743b; background: #e2f7e9; padding: 15px; border-radius: 8px; margin-bottom: 18px; }
.action-link { display: inline-block; color: #25466a; text-decoration: none; font-weight: bold; margin-bottom: 8px; }
.small-button { padding: 8px 11px; font-size: 12px; }
.danger-button { background: #c44343; }
.normal-button { background: #178352; }
@media(max-width: 700px) { main { padding: 15px; } .form-grid { grid-template-columns: 1fr; } }
</style>
</head>
<body>

<header>
    <h1>NEXA | Gestion des clients</h1>
    <p>Bienvenue {{ Auth::user()->name }}</p>
</header>

<main>

<a href="/admin/dashboard" class="back">← Retour au tableau de bord</a>

@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="error">{{ session('error') }}</div>
@endif

<div class="summary">
    <small>Nombre total de clients affichés</small>
    <h2>{{ count($clients) }}</h2>
</div>

<details class="create-box">
    <summary>＋ Ajouter un nouveau client</summary>
    <div class="create-form">
        <h2>Créer un compte client</h2>
        <form method="POST" action="/admin/clients/ajouter">
            @csrf
            <div class="form-grid">
                <div class="field"><label>Nom complet *</label><input type="text" name="name" required></div>
                <div class="field"><label>Adresse email *</label><input type="email" name="email" required></div>
                <div class="field"><label>Téléphone</label><input type="text" name="phone"></div>
                <div class="field"><label>Mot de passe *</label><input type="password" name="password" minlength="8" required></div>
                <div class="field"><label>Type de client *</label>
                    <select name="type_client" required>
                        <option value="particulier">Particulier</option>
                        <option value="entreprise">Entreprise</option>
                    </select>
                </div>
                <div class="field"><label>Raison sociale *</label><input type="text" name="raison_sociale"></div>
                <div class="field full"><label>Adresse</label><input type="text" name="adresse"></div>
                <div class="field"><label>Ville</label>
                    <select name="ville_id">
                        <option value="">Sélectionner une ville</option>
                        @foreach($villes as $v)
                            <option value="{{ $v->id }}">{{ $v->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field"><label>Code postal</label><input type="text" name="code_postal"></div>
                <div class="field full"><button type="submit" class="add-button">Créer le compte client</button></div>
            </div>
        </form>
    </div>
</details>

<div class="toolbar">
    <form method="GET" action="/admin/clients">
        <input class="search-input" type="search" name="search" placeholder="Rechercher par nom, email, téléphone ou ville..." value="{{ $search }}">
        <button type="submit">Rechercher</button>
    </form>
</div>

<div class="table-box">
    <h2>Liste des clients</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Nom</th><th>Email</th><th>Téléphone</th>
                <th>Type</th><th>Ville</th><th>Statut</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($clients as $client)
            <tr>
                <td>{{ $client->id }}</td>
                <td>{{ $client->name }}</td>
                <td>{{ $client->email }}</td>
                <td>{{ $client->phone }}</td>
                <td>{{ $client->type_client }}</td>
                <td>{{ $client->ville }}</td>
                <td>
                    @if($client->is_active)
                        <span class="status active">Actif</span>
                    @else
                        <span class="status inactive">Inactif</span>
                    @endif
                </td>
                <td>
                    <form method="POST" action="/admin/clients/statut" onsubmit="return confirm('Confirmer ce changement de statut ?');">
                        @csrf
                        <input type="hidden" name="client_id" value="{{ $client->id }}">
                        <input type="hidden" name="new_status" value="{{ $client->is_active ? '0' : '1' }}">
                        <button type="submit" class="small-button {{ $client->is_active ? 'danger-button' : 'normal-button' }}">
                            {{ $client->is_active ? 'Désactiver' : 'Réactiver' }}
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="empty">Aucun client enregistré pour le moment.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

</main>
</body>
</html>