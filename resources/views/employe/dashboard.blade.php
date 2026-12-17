<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Employé | NEXA</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<style>
:root { --navy:#12243a; --navy2:#1b3552; --teal:#079b88; --teal-dark:#087e73; --bg:#f3f6f9; --text:#172b45; --muted:#7b8796; --line:#edf0f4; --shadow:0 8px 28px rgba(22,42,66,.055); }
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family:'Outfit',Arial,sans-serif; background:var(--bg); color:var(--text); }
a { color:inherit; }
.sidebar { position:fixed; inset:0 auto 0 0; width:245px; background:var(--navy); color:white; padding:27px 18px; overflow-y:auto; z-index:10; }
.brand { display:flex; align-items:center; gap:11px; padding:0 10px; }
.brand-mark { width:36px; height:36px; border-radius:11px; background:linear-gradient(145deg,#16b69f,#087e73); display:grid; place-items:center; font-size:19px; font-weight:800; }
.logo { font-size:27px; font-weight:800; letter-spacing:.4px; }
.subtitle { color:#a9b7ca; font-size:10px; letter-spacing:1.4px; margin:5px 0 34px 57px; }
.nav-title { color:#8596aa; font-size:10px; letter-spacing:1.5px; font-weight:700; padding:0 12px; margin-bottom:12px; }
.nav-item { display:flex; align-items:center; gap:12px; padding:11px 13px; margin:4px 0; color:#dce5ef; text-decoration:none; border-radius:9px; font-size:13px; transition:.18s; }
.nav-item:hover { background:rgba(255,255,255,.08); color:white; }
.nav-item.active { background:var(--teal); color:white; box-shadow:0 6px 18px rgba(7,155,136,.2); }
.nav-icon { width:20px; text-align:center; font-size:15px; }
.sidebar-foot { margin:28px 9px 0; border-top:1px solid rgba(255,255,255,.12); padding-top:16px; color:#9eacbd; font-size:11px; line-height:1.7; }
.sidebar-foot a { display:inline-block; color:#dce5ef; text-decoration:none; margin-top:10px; }
.main { margin-left:245px; padding:28px 34px 42px; max-width:1800px; }
.topbar { display:flex; justify-content:space-between; align-items:center; gap:18px; margin-bottom:25px; }
.eyebrow { color:var(--teal-dark); text-transform:uppercase; font-size:10px; font-weight:700; letter-spacing:1.6px; margin-bottom:6px; }
h1 { font-size:clamp(23px,2.2vw,30px); letter-spacing:-.5px; }
.welcome { color:var(--muted); font-size:13px; margin-top:5px; }
.top-actions { display:flex; align-items:center; gap:9px; flex-wrap:wrap; }
.top-link,.employee-pill { display:inline-block; background:white; border:1px solid var(--line); border-radius:10px; padding:10px 13px; color:#536174; font-size:12px; text-decoration:none; box-shadow:0 2px 8px rgba(20,40,60,.025); }
.employee-pill strong { color:var(--text); }
.section-heading { display:flex; justify-content:space-between; align-items:end; gap:12px; margin:22px 0 14px; }
.section-heading h2 { font-size:17px; }
.section-heading p { color:var(--muted); font-size:11px; margin-top:4px; }
.cards { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:15px; }
.card { background:white; border:1px solid rgba(230,235,241,.9); border-radius:14px; padding:18px 19px; box-shadow:var(--shadow); min-width:0; }
.card-top { display:flex; align-items:center; justify-content:space-between; gap:8px; }
.card-label { color:#68778a; font-size:12px; font-weight:500; }
.card-icon { width:34px; height:34px; display:grid; place-items:center; border-radius:11px; background:#e8f7f4; color:var(--teal-dark); font-size:16px; }
.card-value { font-size:clamp(23px,2.1vw,29px); letter-spacing:-.6px; font-weight:700; margin-top:14px; }
.card-note { color:#8b96a4; font-size:11px; margin-top:5px; }
.small-cards { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px; margin-top:13px; }
.small-card { background:white; border:1px solid var(--line); border-radius:12px; padding:14px 16px; display:flex; justify-content:space-between; align-items:center; gap:10px; }
.small-card span { color:#778497; font-size:11px; display:block; }
.small-card strong { display:block; margin-top:4px; font-size:19px; }
.small-icon { width:31px; height:31px; border-radius:9px; background:#f1f5f8; display:grid; place-items:center; color:#63748a; }
.analytics-grid { display:grid; grid-template-columns:minmax(0,1.4fr) minmax(280px,.9fr); gap:15px; margin-top:16px; }
.panel { background:white; border:1px solid var(--line); border-radius:14px; padding:19px; box-shadow:var(--shadow); min-width:0; }
.panel-head { display:flex; justify-content:space-between; align-items:flex-start; gap:10px; margin-bottom:15px; }
.panel-head h3 { font-size:14px; }
.panel-head p { color:var(--muted); font-size:10px; margin-top:4px; }
.chart-wrap { position:relative; width:100%; height:255px; }
.chart-wrap.doughnut { height:225px; max-width:330px; margin:0 auto; }
.legend-list { list-style:none; display:grid; gap:9px; margin-top:12px; }
.legend-list li { display:flex; justify-content:space-between; align-items:center; gap:10px; color:#647286; font-size:11px; }
.legend-name { display:flex; align-items:center; gap:8px; }
.legend-dot { width:9px; height:9px; border-radius:50%; flex:0 0 9px; }
.table-box { background:white; border:1px solid var(--line); border-radius:14px; padding:19px; box-shadow:var(--shadow); margin-top:15px; }
.table-wrap { overflow-x:auto; }
table { width:100%; border-collapse:collapse; min-width:650px; }
th,td { padding:12px 10px; text-align:left; border-bottom:1px solid #eef1f5; font-size:11px; white-space:nowrap; }
th { color:#8994a2; font-weight:600; background:#fbfcfd; }
td { color:#46566a; }
.tracking { font-weight:700; color:var(--navy2); }
.status-badge { display:inline-block; padding:5px 8px; border-radius:99px; font-size:10px; font-weight:600; }
.message { padding:14px; border-radius:9px; margin-bottom:20px; font-size:13px; }
.success { background:#e2f7e9; color:#18743b; }
.error { background:#ffe5e5; color:#b42323; }
.empty { text-align:center; color:var(--muted); padding:24px; font-size:12px; }
.colis-list { display:grid; gap:15px; margin-top:15px; }
.colis-card { background:white; border:1px solid var(--line); border-radius:14px; padding:20px; box-shadow:var(--shadow); }
.colis-head { display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap; }
.colis-head h3 { font-size:15px; margin-bottom:8px; }
.colis-info { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:11px; margin:18px 0; }
.info-item { background:#f6f8fa; padding:12px; border-radius:8px; min-width:0; }
.info-item small { display:block; color:#8490a0; font-size:10px; margin-bottom:5px; }
.info-item strong { font-size:12px; overflow-wrap:anywhere; }
.colis-date { font-size:11px; color:var(--muted); margin-bottom:14px; }
.action-button { border:0; border-radius:7px; padding:11px 16px; background:var(--navy2); color:white; cursor:pointer; font-size:12px; font-weight:600; }
.action-button.receive { background:#087e73; }
.action-button.send { background:#5478b8; }
.footer-note { text-align:center; color:#9aa4b1; font-size:10px; margin-top:24px; }
@media(max-width:1100px) { .cards { grid-template-columns:repeat(2,minmax(0,1fr)); } .analytics-grid { grid-template-columns:1fr; } }
@media(max-width:850px) { .sidebar { position:relative; width:100%; height:auto; padding:18px; } .subtitle { margin-bottom:20px; } .sidebar-foot { margin-top:18px; } .main { margin-left:0; padding:22px 16px 35px; } }
@media(max-width:560px) { .topbar { align-items:flex-start; flex-direction:column; } .cards,.small-cards { grid-template-columns:1fr; } .colis-info { grid-template-columns:1fr; } .card { padding:16px; } .chart-wrap { height:230px; } .panel,.table-box,.colis-card { padding:15px; } }
</style>
</head>
<body>
<aside class="sidebar">
    <div class="brand"><div class="brand-mark">N</div><div class="logo">NEXA</div></div>
    <div class="subtitle">DELIVERY MANAGEMENT</div>
    <div class="nav-title">MON AGENCE</div>
    <nav>
        <a href="/employe/dashboard" class="nav-item active"><span class="nav-icon">▦</span>Tableau de bord</a>
        <a href="/notifications" class="nav-item"><span class="nav-icon">♢</span>Notifications</a>
    </nav>
    <div class="sidebar-foot">
        NEXA · Espace Employé<br>
        Gestion des opérations de l'agence.
        <a href="/deconnexion" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">↪ Se déconnecter</a>
        <form id="logout-form" action="/deconnexion" method="POST" style="display:none;">@csrf</form>
    </div>
</aside>
<main class="main">
    <header class="topbar">
        <div>
            <div class="eyebrow">Gestion des opérations</div>
            <h1>Tableau de bord</h1>
            <p class="welcome">Bienvenue {{ $employe->name }}, voici l'activité de votre agence.</p>
        </div>
        <div class="top-actions">
            <div class="employee-pill">Employé : <strong>{{ $employe->name }}</strong></div>
        </div>
    </header>

    @if($message !== '')
        <div class="message {{ $messageType }}">{{ $message }}</div>
    @endif
    @if(session('error'))
        <div class="message error">{{ session('error') }}</div>
    @endif

    <section>
        <div class="section-heading">
            <div>
                <h2>Vue générale de mon agence</h2>
                <p>{{ $employe->agence_nom }} — {{ $employe->ville_nom }}. Statistiques des opérations de cette agence.</p>
            </div>
        </div>
        <div class="cards">
            <article class="card">
                <div class="card-top"><span class="card-label">Colis à réceptionner</span><span class="card-icon">⇢</span></div>
                <div class="card-value">{{ number_format($toReceive, 0, ',', ' ') }}</div>
                <div class="card-note">En attente d'une réception dans l'agence</div>
            </article>
            <article class="card">
                <div class="card-top"><span class="card-label">Colis à expédier</span><span class="card-icon">➜</span></div>
                <div class="card-value">{{ number_format($toSend, 0, ',', ' ') }}</div>
                <div class="card-note">Prêts à quitter l'agence de départ</div>
            </article>
            <article class="card">
                <div class="card-top"><span class="card-label">Stock actuel</span><span class="card-icon">▣</span></div>
                <div class="card-value">{{ number_format($currentStock, 0, ',', ' ') }}</div>
                <div class="card-note">Colis actuellement présents dans l'agence</div>
            </article>
        </div>
        <div class="small-cards">
            <div class="small-card"><div><span>Réceptions aujourd'hui</span><strong>{{ number_format($receivedToday, 0, ',', ' ') }}</strong></div><div class="small-icon">↓</div></div>
            <div class="small-card"><div><span>Expéditions aujourd'hui</span><strong>{{ number_format($sentToday, 0, ',', ' ') }}</strong></div><div class="small-icon">↑</div></div>
            <div class="small-card"><div><span>Mouvements ce mois</span><strong>{{ number_format($movementsThisMonth, 0, ',', ' ') }}</strong></div><div class="small-icon">⇄</div></div>
        </div>
    </section>

    <section class="analytics-grid">
        <article class="panel">
            <div class="panel-head"><div><h3>Activité de l'agence</h3><p>Réceptions et expéditions · 7 derniers jours</p></div></div>
            <div class="chart-wrap"><canvas id="agencyActivityChart"></canvas></div>
        </article>
        <article class="panel">
            <div class="panel-head"><div><h3>Répartition du stock</h3><p>Colis actuellement dans votre agence</p></div></div>
            <div class="chart-wrap doughnut">
                @if($hasStockData)
                    <canvas id="agencyStockChart"></canvas>
                @else
                    <div class="empty">Aucun colis n'est actuellement en stock.</div>
                @endif
            </div>
            <ul class="legend-list" id="agencyStockLegend"></ul>
        </article>
    </section>

    <section>
        <div class="section-heading">
            <div><h2>Opérations sur les colis</h2><p>Colis qui nécessitent une réception ou une expédition dans votre agence.</p></div>
        </div>
        @if(count($colis) === 0)
            <div class="empty">Aucun colis à traiter pour le moment dans votre agence.</div>
        @else
            <div class="colis-list">
                @foreach($colis as $c)
                    <article class="colis-card">
                        <div class="colis-head">
                            <div><h3>Colis : {{ $c->tracking_number }}</h3></div>
                            <span class="status-badge">{{ $c->status }}</span>
                        </div>
                        <div class="colis-info">
                            <div class="info-item"><small>Expéditeur</small><strong>{{ $c->sender_name }}</strong></div>
                            <div class="info-item"><small>Destinataire</small><strong>{{ $c->recipient_name }}</strong></div>
                            <div class="info-item"><small>Téléphone</small><strong>{{ $c->recipient_phone }}</strong></div>
                            <div class="info-item"><small>Adresse de livraison</small><strong>{{ $c->delivery_address }}</strong></div>
                            <div class="info-item"><small>Poids</small><strong>{{ $c->weight !== null ? number_format((float)$c->weight, 2, ',', ' ') . ' kg' : 'Non renseigné' }}</strong></div>
                        </div>
                        <p class="colis-date">Date de création : {{ $c->created_at }}</p>
                        @if($c->status === 'ramasse' || $c->status === 'en_transit')
                            <form method="POST" action="/employe/action" onsubmit="return confirm('Confirmer la réception de ce colis dans votre agence ?');">
                                @csrf
                                <input type="hidden" name="delivery_id" value="{{ $c->id }}">
                                <input type="hidden" name="action" value="recevoir">
                                <button type="submit" class="action-button receive">↓ Réceptionner le colis</button>
                            </form>
                        @elseif($c->status === 'recu_agence_depart')
                            <form method="POST" action="/employe/action" onsubmit="return confirm('Confirmer l’expédition vers l’agence d’arrivée ?');">
                                @csrf
                                <input type="hidden" name="delivery_id" value="{{ $c->id }}">
                                <input type="hidden" name="action" value="expedier">
                                <button type="submit" class="action-button send">↑ Expédier vers l'agence d'arrivée</button>
                            </form>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <section class="table-box">
        <div class="panel-head"><div><h3>Historique récent des mouvements</h3><p>Les 8 derniers mouvements concernant votre agence.</p></div></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Colis</th><th>Opération</th><th>Agence source</th><th>Agence destination</th><th>Employé</th><th>Date</th></tr></thead>
                <tbody>
                @forelse($recentMovements as $movement)
                    <tr>
                        <td class="tracking">{{ $movement->tracking_number }}</td>
                        <td>{{ ucfirst(str_replace('_',' ', $movement->type_mouvement)) }}</td>
                        <td>{{ $movement->source_name ?? '—' }}</td>
                        <td>{{ $movement->destination_name ?? '—' }}</td>
                        <td>{{ $movement->employee_name ?? '—' }}</td>
                        <td>{{ $movement->created_at }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">Aucun mouvement enregistré pour le moment.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="footer-note">NEXA · Espace Employé · Gestion des opérations de votre agence</div>
</main>

<script>
const agencyDayLabels = @json($dayLabels);
const agencyReceivedData = @json(array_values($dailyReceived));
const agencySentData = @json(array_values($dailySent));
const agencyStockLabels = @json($statusLabels);
const agencyStockValues = @json($statusValues);
const agencyStockColors = @json($statusColors);

if (typeof Chart !== 'undefined') {
    Chart.defaults.font.family = 'Outfit, Arial, sans-serif';
    Chart.defaults.color = '#7b8796';

    new Chart(document.getElementById('agencyActivityChart'), {
        type: 'bar',
        data: {
            labels: agencyDayLabels,
            datasets: [
                { label: 'Réceptions', data: agencyReceivedData, backgroundColor: '#0b9b89', borderRadius: 6, maxBarThickness: 25 },
                { label: 'Expéditions', data: agencySentData, backgroundColor: '#f0b43c', borderRadius: 6, maxBarThickness: 25 }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 7, padding: 18 } } }, scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#eef1f5' } } } }
    });

    if (agencyStockLabels.length > 0) {
        new Chart(document.getElementById('agencyStockChart'), {
            type: 'doughnut',
            data: { labels: agencyStockLabels, datasets: [{ data: agencyStockValues, backgroundColor: agencyStockColors, borderWidth: 3, borderColor: '#fff', hoverOffset: 5 }] },
            options: { responsive: true, maintainAspectRatio: false, cutout: '69%', plugins: { legend: { display: false } } }
        });

        const legend = document.getElementById('agencyStockLegend');
        agencyStockLabels.forEach((label, index) => {
            const item = document.createElement('li');
            const name = document.createElement('span'); name.className = 'legend-name';
            const dot = document.createElement('span'); dot.className = 'legend-dot'; dot.style.backgroundColor = agencyStockColors[index];
            const text = document.createElement('span'); text.textContent = label;
            name.append(dot, text);
            const value = document.createElement('strong'); value.textContent = Number(agencyStockValues[index]).toLocaleString('fr-FR');
            item.append(name, value); legend.appendChild(item);
        });
    }
}
</script>
</body>
</html>