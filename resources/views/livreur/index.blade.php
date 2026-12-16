<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestion des livreurs | NEXA</title>
<style>
* { box-sizing: border-box; }
body { margin: 0; font-family: Arial, sans-serif; background: #f4f6fa; color: #172b45; }
header { background: #12243a; color: white; padding: 24px 35px; }
header h1 { margin: 0; }
header p { color: #c2cedb; }
main { max-width: 1250px; margin: auto; padding: 30px; }
.back { display: inline-block; color: #25466a; text-decoration: none; margin-bottom: 25px; }
.summary { background: white; padding: 22px; border-radius: 10px; margin-bottom: 22px; }
.summary small { color: #778493; }
.summary h2 { font-size: 30px; margin-bottom: 0; }
.toolbar { background: white; padding: 20px; border-radius: 10px; margin-bottom: 22px; }
input { width: 100%; max-width: 450px; padding: 12px; border: 1px solid #d8dee7; border-radius: 6px; }
button { padding: 12px 20px; background: #142b45; color: white; border: 0; border-radius: 6px; cursor: pointer; }
.table-box { background: white; padding: 22px; border-radius: 10px; overflow-x: auto; }
table { width: 100%; border-collapse: collapse; min-width: 950px; }
th, td { padding: 14px; text-align: left; border-bottom: 1px solid #edf0f4; font-size: 13px; }
th { color: #718096; }
.status { padding: 5px 10px; border-radius: 20px; font-size: 12px; }
.active { background: #e2f7e9; color: #18743b; }
.inactive { background: #ffe5e5; color: #b42323; }
.empty { text-align: center; padding: 35px; color: #778493; }
</style>
</head>
<body>
<header>
    <h1>NEXA | Gestion des livreurs</h1>
    <p>Bienvenue {{ Auth::user()->name }}</p>
</header>
<main>
<a href="/admin/dashboard" class="back">← Retour au tableau de bord</a>
<a href="/admin/livreurs/ajouter" style="display:inline-block;margin-bottom:20px;padding:12px 20px;background:#142b45;color:white;text-decoration:none;border-radius:6px;">+ Ajouter un livreur</a>

<div class="summary">
    <small>Nombre de livreurs affichés</small>
    <h2>{{ count($livreurs) }}</h2>
</div>

<div class="toolbar">
    <form method="GET" action="/admin/livreurs">
        <input type="search" name="search" placeholder="Nom, email, matricule, type, agence..." value="{{ $search }}">
        <button type="submit">Rechercher</button>
    </form>
</div>

<div class="table-box">
    <h2>Liste des livreurs</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Nom</th><th>Email</th><th>Téléphone</th>
                <th>Matricule</th><th>Type</th><th>Véhicule</th><th>Agence</th><th>Statut</th>
            </tr>
        </thead>
        <tbody>
        @forelse($livreurs as $livreur)
            <tr>
                <td>{{ $livreur->id }}</td>
                <td>{{ $livreur->name }}</td>
                <td>{{ $livreur->email }}</td>
                <td>{{ $livreur->phone }}</td>
                <td>{{ $livreur->matricule }}</td>
                <td>{{ $livreur->type_livreur }}</td>
                <td>{{ $livreur->type_vehicule ?: '-' }}</td>
                <td>{{ $livreur->agence ?: 'Non affecté' }}</td>
                <td>
                    @if($livreur->is_active && $livreur->statut === 'actif')
                        <span class="status active">Actif</span>
                    @else
                        <span class="status inactive">Inactif</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="9" class="empty">Aucun livreur enregistré pour le moment.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
</main>
</body>
</html>