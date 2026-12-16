<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Affectations - NEXA</title>
<style>
body { font-family: Arial; background: #f4f6fa; margin: 0; padding: 20px; color: #172b45; }
header { background: #12243a; color: white; padding: 20px 30px; border-radius: 8px; margin-bottom: 20px; }
table { width: 100%; border-collapse: collapse; background: white; }
th, td { padding: 12px; border: 1px solid #ddd; text-align: left; font-size: 14px; }
th { background: #314b6d; color: white; }
select, button { padding: 8px; }
button { background: #142b45; color: white; border: none; border-radius: 4px; cursor: pointer; }
</style>
</head>
<body>
<header>
    <h1>NEXA | Affectation des colis aux livreurs</h1>
    <a href="/admin/dashboard" style="color:#fff;">← Retour au dashboard</a>
</header>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<h2>Colis en attente d'affectation</h2>
<table>
    <tr>
        <th>N° Suivi</th>
        <th>Destinataire</th>
        <th>Départ → Arrivée</th>
        <th>Type de mission</th>
        <th>Livreur</th>
        <th>Action</th>
    </tr>
    @forelse($colis as $c)
        <tr>
            <td>{{ $c->tracking_number }}</td>
            <td>{{ $c->recipient_name }}</td>
            <td>{{ $c->ville_depart }} → {{ $c->ville_arrivee }}</td>
            <td colspan="3">
                <form method="POST" action="/admin/affectations" style="display:flex; gap:10px;">
                    @csrf
                    <input type="hidden" name="livraison_id" value="{{ $c->id }}">
                    <select name="type_mission" required>
                        <option value="ramassage">Ramassage</option>
                        <option value="distribution">Distribution</option>
                    </select>
                    <select name="livreur_id" required>
                        <option value="">Choisir un livreur</option>
                        @foreach($livreurs as $l)
                            <option value="{{ $l->id }}">{{ $l->name }} ({{ $l->type_livreur }})</option>
                        @endforeach
                    </select>
                    <button type="submit">Affecter</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6">Aucun colis en attente d'affectation.</td></tr>
    @endforelse
</table>
</body>
</html>