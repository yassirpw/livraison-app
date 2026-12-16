<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestion des agences | NEXA</title>
<style>
* { box-sizing: border-box; }
body { margin: 0; font-family: Arial, sans-serif; background: #f4f6fa; color: #172b45; }
header { background: #12243a; color: white; padding: 24px 35px; }
header h1 { margin: 0; }
header p { color: #c2cedb; }
main { max-width: 1250px; margin: auto; padding: 30px; }
.back { display: inline-block; color: #25466a; text-decoration: none; margin-bottom: 25px; }
.cards { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; margin-bottom: 25px; }
.card { background: white; padding: 22px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); }
.card p { color: #778493; font-size: 14px; }
.card h2 { font-size: 28px; margin-bottom: 0; }
.table-box { background: white; padding: 22px; border-radius: 10px; overflow-x: auto; }
table { width: 100%; min-width: 850px; border-collapse: collapse; }
th, td { padding: 15px; text-align: left; border-bottom: 1px solid #edf0f4; font-size: 14px; }
th { color: #718096; }
.active { background: #e2f7e9; color: #18743b; padding: 5px 10px; border-radius: 20px; }
.inactive { background: #ffe5e5; color: #b42323; padding: 5px 10px; border-radius: 20px; }
.empty { text-align: center; padding: 30px; color: #778493; }
.error { background: #ffe5e5; color: #b42323; padding: 15px; border-radius: 8px; }
@media(max-width: 850px) { .cards { grid-template-columns: repeat(2, 1fr); } }
@media(max-width: 500px) { .cards { grid-template-columns: 1fr; } main { padding: 15px; } }
</style>
</head>
<body>

<header>
    <h1>NEXA | Gestion des agences</h1>
    <p>Suivi des stocks et mouvements des colis</p>
</header>

<main>

<a href="/admin/dashboard" class="back">← Retour au tableau de bord</a>

<section class="cards">
    <div class="card">
        <p>Total des agences</p>
        <h2>{{ $totalAgences }}</h2>
    </div>
    <div class="card">
        <p>Stock actuel</p>
        <h2>{{ $totalStock }}</h2>
    </div>
    <div class="card">
        <p>Total des entrées</p>
        <h2>{{ $totalEntrees }}</h2>
    </div>
    <div class="card">
        <p>Total des sorties</p>
        <h2>{{ $totalSorties }}</h2>
    </div>
</section>

<div class="table-box">
    <h2>Stock des colis par agence</h2>

    <table>
        <thead>
            <tr>
                <th>Code</th>
                <th>Agence</th>
                <th>Ville</th>
                <th>Stock actuel</th>
                <th>Entrées</th>
                <th>Sorties</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
        @forelse($agences as $agence)
            <tr>
                <td>{{ $agence->code }}</td>
                <td>{{ $agence->nom }}</td>
                <td>{{ $agence->ville }}</td>
                <td><strong>{{ (int)$agence->stock }}</strong></td>
                <td>{{ (int)$agence->entrees }}</td>
                <td>{{ (int)$agence->sorties }}</td>
                <td>
                    @if($agence->statut === 'active')
                        <span class="active">Active</span>
                    @else
                        <span class="inactive">Inactive</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="empty">Aucune agence enregistrée.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

</main>
</body>
</html>