<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestion des livraisons | NEXA</title>
<style>
* { box-sizing: border-box; }
body { margin: 0; font-family: Arial, sans-serif; background: #f4f6fa; color: #172b45; }
header { background: #12243a; color: white; padding: 24px 35px; }
header h1 { margin: 0; }
header p { color: #c2cedb; }
main { max-width: 1400px; margin: auto; padding: 30px; }
.back { display: inline-block; color: #25466a; text-decoration: none; margin-bottom: 25px; }
.cards { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; margin-bottom: 25px; }
.card { background: white; padding: 22px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); }
.card p { color: #778493; font-size: 14px; }
.card h2 { font-size: 28px; margin-bottom: 0; }
.toolbar { background: white; padding: 20px; border-radius: 10px; margin-bottom: 22px; }
input { width: 100%; max-width: 450px; padding: 12px; border: 1px solid #d8dee7; border-radius: 6px; }
button { padding: 12px 20px; background: #142b45; color: white; border: 0; border-radius: 6px; cursor: pointer; }
.table-box { background: white; padding: 22px; border-radius: 10px; overflow-x: auto; }
table { width: 100%; min-width: 1200px; border-collapse: collapse; }
th, td { padding: 14px; text-align: left; border-bottom: 1px solid #edf0f4; font-size: 13px; }
th { color: #718096; }
.status { display: inline-block; padding: 6px 10px; border-radius: 20px; background: #e8eef8; color: #25466a; font-size: 12px; white-space: nowrap; }
.success-status { background: #e2f7e9; color: #18743b; }
.empty { text-align: center; padding: 35px; color: #778493; }
@media(max-width: 850px) { .cards { grid-template-columns: repeat(2, 1fr); } main { padding: 15px; } }
@media(max-width: 500px) { .cards { grid-template-columns: 1fr; } }
</style>
</head>
<body>
<header>
    <h1>NEXA | Gestion des livraisons</h1>
    <p>Suivi et supervision de tous les colis</p>
</header>
<main>
<a href="/admin/dashboard" class="back">← Retour au tableau de bord</a>

<section class="cards">
    <div class="card"><p>Total des colis</p><h2>{{ count($livraisons) }}</h2></div>
    <div class="card"><p>Colis en attente</p><h2>{{ collect($livraisons)->whereIn('status', ['cree','a_ramasser'])->count() }}</h2></div>
    <div class="card"><p>Colis en transit</p><h2>{{ collect($livraisons)->where('status', 'en_transit')->count() }}</h2></div>
    <div class="card"><p>Colis livrés</p><h2>{{ collect($livraisons)->where('status', 'livre')->count() }}</h2></div>
</section>

<div class="toolbar">
    <h2>Rechercher un colis</h2>
    <form method="GET" action="/admin/livraisons">
        <input type="search" name="search" placeholder="Numéro de suivi, client, destinataire ou ville..." value="{{ $search }}">
        <button type="submit">Rechercher</button>
    </form>
</div>

<div class="table-box">
    <h2>Liste de toutes les livraisons</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>N° suivi</th><th>Client</th><th>Destinataire</th><th>Téléphone</th>
                <th>Départ</th><th>Destination</th><th>Poids</th><th>Prix</th><th>COD</th><th>Statut</th><th>Agence actuelle</th>
            </tr>
        </thead>
        <tbody>
        @forelse($livraisons as $l)
            <tr>
                <td>{{ $l->id }}</td>
                <td><strong>{{ $l->tracking_number }}</strong></td>
                <td>{{ $l->client }}</td>
                <td>{{ $l->recipient_name }}</td>
                <td>{{ $l->recipient_phone }}</td>
                <td>{{ $l->ville_depart }}</td>
                <td>{{ $l->ville_arrivee }}</td>
                <td>{{ $l->weight }} kg</td>
                <td>{{ number_format((float)$l->shipping_cost, 2) }} DH</td>
                <td>{{ number_format((float)$l->cod_amount, 2) }} DH</td>
                <td>
                    <span class="status {{ $l->status === 'livre' ? 'success-status' : '' }}">
                        {{ $l->status }}
                    </span>
                </td>
                <td>{{ $l->agence ?: 'Hors agence / Non affecté' }}</td>
            </tr>
        @empty
            <tr><td colspan="12" class="empty">Aucune livraison enregistrée pour le moment.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
</main>
</body>
</html>