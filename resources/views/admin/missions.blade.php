<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Missions des livreurs | NEXA</title>
<style>
* { box-sizing: border-box; }
body { margin: 0; font-family: Arial, sans-serif; background: #f4f6fa; color: #172b45; }
header { background: #12243a; color: white; padding: 24px 35px; }
header h1 { margin: 0; }
header p { color: #c2cedb; }
main { max-width: 1300px; margin: auto; padding: 30px; }
.back { display: inline-block; color: #25466a; text-decoration: none; margin-bottom: 25px; }
.summary { background: white; padding: 22px; border-radius: 10px; margin-bottom: 22px; }
.summary small { color: #778493; }
.summary h2 { font-size: 30px; margin-bottom: 0; }
.table-box { background: white; padding: 22px; border-radius: 10px; overflow-x: auto; }
table { width: 100%; min-width: 1100px; border-collapse: collapse; }
th, td { padding: 14px; text-align: left; border-bottom: 1px solid #edf0f4; font-size: 13px; }
th { color: #718096; }
.status { display: inline-block; padding: 6px 10px; border-radius: 20px; background: #e8eef8; color: #25466a; font-size: 12px; }
.terminee { background: #e2f7e9; color: #18743b; }
.echec { background: #ffe5e5; color: #b42323; }
.en_cours { background: #fff3d9; color: #916000; }
.empty { text-align: center; padding: 35px; color: #778493; }
</style>
</head>
<body>
<header>
    <h1>NEXA | Missions des livreurs</h1>
    <p>Suivi des affectations de ramassage et de distribution</p>
</header>
<main>
<a href="/admin/dashboard" class="back">← Retour au tableau de bord</a>

<div class="summary">
    <small>Nombre total de missions</small>
    <h2>{{ count($missions) }}</h2>
</div>

<div class="table-box">
    <h2>Liste des missions affectées</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>N° suivi colis</th>
                <th>Type de mission</th>
                <th>Livreur</th>
                <th>Catégorie</th>
                <th>Agence</th>
                <th>Statut</th>
                <th>Commentaire</th>
                <th>Assignée le</th>
            </tr>
        </thead>
        <tbody>
        @forelse($missions as $m)
            <tr>
                <td>{{ $m->id }}</td>
                <td><strong>{{ $m->tracking_number }}</strong></td>
                <td>{{ ucfirst($m->type_mission) }}</td>
                <td>{{ $m->livreur_name }}</td>
                <td>{{ ucfirst($m->type_livreur) }}</td>
                <td>{{ $m->agence ?: '-' }}</td>
                <td>
                    <span class="status {{ $m->statut }}">
                        {{ ucfirst(str_replace('_', ' ', $m->statut)) }}
                    </span>
                </td>
                <td>{{ $m->commentaire ?: '-' }}</td>
                <td>{{ $m->assigned_at }}</td>
            </tr>
        @empty
            <tr><td colspan="9" class="empty">Aucune mission affectée pour le moment.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
</main>
</body>
</html>