<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mon espace client | NEXA</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<style>
:root { --navy: #12243a; --navy2: #1b3552; --teal: #079b88; --teal-dark: #087e73; --bg: #f3f6f9; --text: #172b45; --muted: #7b8796; --line: #edf0f4; --shadow: 0 8px 28px rgba(22,42,66,.055); }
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
.sidebar-foot { margin:28px 9px 0; border-top:1px solid rgba(255,255,255,.12); padding-top:16px; color:#9eacbd; font-size:11px; line-height:1.6; }
.main { margin-left:245px; padding:28px 34px 42px; max-width:1800px; }
.topbar { display:flex; justify-content:space-between; align-items:center; gap:18px; margin-bottom:25px; }
.eyebrow { color:var(--teal-dark); text-transform:uppercase; font-size:10px; font-weight:700; letter-spacing:1.6px; margin-bottom:6px; }
h1 { font-size:clamp(23px,2.2vw,30px); letter-spacing:-.5px; }
.welcome { color:var(--muted); font-size:13px; margin-top:5px; }
.top-actions { display:flex; align-items:center; gap:9px; flex-wrap:wrap; }
.top-link, .client-pill { display:inline-block; background:white; border:1px solid var(--line); border-radius:10px; padding:10px 13px; color:#536174; font-size:12px; text-decoration:none; box-shadow:0 2px 8px rgba(20,40,60,.025); }
.client-pill strong { color:var(--text); }
.section-heading { display:flex; justify-content:space-between; align-items:end; gap:12px; margin:22px 0 14px; }
.section-heading h2 { font-size:17px; }
.section-heading p { color:var(--muted); font-size:11px; margin-top:4px; }
.cards { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:15px; }
.card { background:white; border:1px solid rgba(230,235,241,.9); border-radius:14px; padding:18px 19px; box-shadow:var(--shadow); min-width:0; }
.card-top { display:flex; align-items:center; justify-content:space-between; gap:8px; }
.card-label { color:#68778a; font-size:12px; font-weight:500; }
.card-icon { width:34px; height:34px; display:grid; place-items:center; border-radius:11px; background:#e8f7f4; color:var(--teal-dark); font-size:16px; }
.card-value { font-size:clamp(23px,2.1vw,29px); letter-spacing:-.6px; font-weight:700; margin-top:14px; }
.card-note { color:#8b96a4; font-size:11px; margin-top:5px; }
.positive { color:#15966f; font-weight:600; }
.negative { color:#d65d67; font-weight:600; }
.small-cards { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px; margin-top:13px; }
.small-card { background:white; border:1px solid var(--line); border-radius:12px; padding:14px 16px; display:flex; justify-content:space-between; align-items:center; gap:10px; }
.small-card span { color:#778497; font-size:11px; display:block; }
.small-card strong { display:block; margin-top:4px; font-size:19px; }
.small-icon { width:31px; height:31px; border-radius:9px; background:#f1f5f8; display:grid; place-items:center; color:#63748a; }
.financial-cards { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:13px; }
.finance-card { background:white; border:1px solid var(--line); border-radius:13px; padding:16px 18px; box-shadow:var(--shadow); }
.finance-label { color:var(--muted); font-size:11px; }
.finance-card strong { display:block; font-size:21px; margin-top:8px; }
.finance-card small { color:#8c97a5; display:block; font-size:10px; margin-top:5px; line-height:1.5; }
.analytics-grid { display:grid; grid-template-columns:minmax(0,1.55fr) minmax(280px,.9fr); gap:15px; margin-top:16px; }
.panel { background:white; border:1px solid var(--line); border-radius:14px; padding:19px; box-shadow:var(--shadow); min-width:0; }
.panel-head { display:flex; justify-content:space-between; align-items:flex-start; gap:10px; margin-bottom:15px; }
.panel-head h3 { font-size:14px; }
.panel-head p { color:var(--muted); font-size:10px; margin-top:4px; }
.chart-wrap { position:relative; width:100%; height:260px; }
.chart-wrap.doughnut { height:225px; max-width:330px; margin:0 auto; }
.legend-list { list-style:none; display:grid; gap:9px; margin-top:12px; }
.legend-list li { display:flex; justify-content:space-between; align-items:center; gap:10px; color:#647286; font-size:11px; }
.legend-name { display:flex; align-items:center; gap:8px; }
.legend-dot { width:9px; height:9px; border-radius:50%; flex:0 0 9px; }
.performance-list { display:grid; gap:19px; padding:10px 2px; }
.performance-label { display:flex; justify-content:space-between; gap:10px; font-size:12px; margin-bottom:8px; }
.progress-track { height:9px; background:#edf2f5; border-radius:99px; overflow:hidden; }
.progress-fill { height:100%; border-radius:99px; }
.table-box { background:white; border:1px solid var(--line); border-radius:14px; padding:19px; box-shadow:var(--shadow); margin-top:15px; }
.table-wrap { overflow-x:auto; }
table { width:100%; min-width:760px; border-collapse:collapse; }
th,td { padding:12px 10px; text-align:left; border-bottom:1px solid #eef1f5; font-size:11px; white-space:nowrap; }
th { color:#8994a2; font-weight:600; background:#fbfcfd; }
td { color:#46566a; }
.tracking { font-weight:700; color:var(--navy2); }
.status-badge { display:inline-block; padding:5px 8px; border-radius:99px; font-size:10px; font-weight:600; }
.empty { text-align:center; color:var(--muted); padding:24px; font-size:12px; }
.actions { display:flex; gap:10px; flex-wrap:wrap; margin-top:19px; }
.action-btn { display:inline-block; background:var(--navy2); color:white; text-decoration:none; padding:12px 17px; border-radius:8px; font-size:12px; font-weight:600; }
.action-btn.secondary { background:#e8f7f4; color:var(--teal-dark); }
.footer-note { text-align:center; color:#9aa4b1; font-size:10px; margin-top:22px; }
@media(max-width:1200px) { .main{padding-left:24px;padding-right:24px;} .cards{grid-template-columns:repeat(2,minmax(0,1fr));} }
@media(max-width:850px) { .sidebar{position:relative;width:100%;height:auto;padding:18px;} .subtitle{margin-bottom:20px;} .sidebar nav{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:3px;} .sidebar-foot{display:none;} .main{margin-left:0;padding:22px 16px 35px;} .analytics-grid{grid-template-columns:1fr;} }
@media(max-width:560px) { .topbar{align-items:flex-start;flex-direction:column;} .cards,.small-cards,.financial-cards{grid-template-columns:1fr;} .card{padding:16px;} .chart-wrap{height:230px;} .panel,.table-box{padding:15px;} }
</style>
</head>
<body>
<aside class="sidebar">
    <div class="brand"><div class="brand-mark">N</div><div class="logo">NEXA</div></div>
    <div class="subtitle">DELIVERY MANAGEMENT</div>
    <div class="nav-title">MON ESPACE</div>
    <nav>
        <a href="/client/dashboard" class="nav-item active"><span class="nav-icon">▦</span>Tableau de bord</a>
        <a href="/client/nouvelle-livraison" class="nav-item"><span class="nav-icon">＋</span>Nouvelle livraison</a>
        <a href="/client/nouvelle-reclamation" class="nav-item"><span class="nav-icon">☷</span>Réclamation</a>
        <a href="/deconnexion" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="nav-item"><span class="nav-icon">⎋</span>Déconnexion</a>
        <form id="logout-form" action="/deconnexion" method="POST" style="display:none;">@csrf</form>
        <a href="/notifications" class="nav-item"><span class="nav-icon">♢</span>Notifications</a>
    </nav>
    <div class="sidebar-foot">NEXA · Espace client<br>Suivez vos envois en toute simplicité.</div>
</aside>
<main class="main">
    <header class="topbar">
        <div>
            <div class="eyebrow">Votre activité</div>
            <h1>Mon espace personnel</h1>
            <p class="welcome">Bienvenue {{ $client->name }}, voici le bilan de vos expéditions.</p>
        </div>
        <div class="top-actions">
            <div class="client-pill">Client : <strong>{{ $client->name }}</strong></div>
        </div>
    </header>

    <section>
        <div class="section-heading">
            <div><h2>Performance de mes livraisons</h2><p>Statistiques calculées uniquement à partir de vos propres colis.</p></div>
        </div>
        <div class="cards">
            <article class="card">
                <div class="card-top"><span class="card-label">Total de mes colis</span><span class="card-icon">▣</span></div>
                <div class="card-value">{{ number_format($total, 0, ',', ' ') }}</div>
                <div class="card-note">Toutes vos commandes enregistrées</div>
            </article>
            <article class="card">
                <div class="card-top"><span class="card-label">Colis livrés</span><span class="card-icon">✓</span></div>
                <div class="card-value">{{ number_format($livres, 0, ',', ' ') }}</div>
                <div class="card-note"><span class="positive">{{ number_format($tauxLivraison, 1, ',', ' ') }} %</span> de vos colis</div>
            </article>
            <article class="card">
                <div class="card-top"><span class="card-label">Colis en cours</span><span class="card-icon">⇢</span></div>
                <div class="card-value">{{ number_format($enCours, 0, ',', ' ') }}</div>
                <div class="card-note">En traitement ou en transport</div>
            </article>
            <article class="card">
                <div class="card-top"><span class="card-label">Colis retournés</span><span class="card-icon">↶</span></div>
                <div class="card-value">{{ number_format($retournes, 0, ',', ' ') }}</div>
                <div class="card-note"><span class="negative">{{ number_format($tauxRetour, 1, ',', ' ') }} %</span> de vos colis</div>
            </article>
        </div>
        <div class="small-cards">
            <div class="small-card"><div><span>En attente de traitement</span><strong>{{ number_format($enAttente, 0, ',', ' ') }}</strong></div><div class="small-icon">◷</div></div>
            <div class="small-card"><div><span>Échecs de livraison</span><strong>{{ number_format($echecs, 0, ',', ' ') }}</strong></div><div class="small-icon">!</div></div>
            <div class="small-card"><div><span>Colis annulés</span><strong>{{ number_format($annules, 0, ',', ' ') }}</strong></div><div class="small-icon">×</div></div>
        </div>
    </section>

    <section>
        <div class="section-heading">
            <div><h2>Mes frais et paiements</h2><p>Les frais de livraison sont séparés des montants COD.</p></div>
        </div>
        <div class="financial-cards">
            <article class="finance-card"><div class="finance-label">Frais de livraison facturés</div><strong>{{ number_format($fraisFactures, 2, ',', ' ') }} DH</strong><small>Somme des frais de livraison associés à vos colis.</small></article>
            <article class="finance-card"><div class="finance-label">Frais de livraison payés</div><strong>{{ number_format($fraisPayes, 2, ',', ' ') }} DH</strong><small>Paiements confirmés de nature « frais_livraison ».</small></article>
            <article class="finance-card"><div class="finance-label">Frais en attente</div><strong>{{ number_format($fraisEnAttente, 2, ',', ' ') }} DH</strong><small>Paiements de frais de livraison en attente.</small></article>
        </div>
        <p class="card-note" style="margin:9px 3px 0;">Montant COD déclaré sur vos envois : <strong>{{ number_format($codPrevu, 2, ',', ' ') }} DH</strong>.</p>
    </section>

    <section class="analytics-grid">
        <article class="panel">
            <div class="panel-head"><div><h3>Évolution de mes expéditions</h3><p>Colis créés et livrés · 12 derniers mois</p></div></div>
            <div class="chart-wrap"><canvas id="clientShipmentsChart"></canvas></div>
        </article>
        <article class="panel">
            <div class="panel-head"><div><h3>Répartition de mes colis</h3><p>Statuts actuels de vos expéditions</p></div></div>
            <div class="chart-wrap doughnut">
                @if($hasStatusData)
                    <canvas id="clientStatusChart"></canvas>
                @else
                    <div class="empty">Vous n'avez pas encore de livraison.</div>
                @endif
            </div>
            <ul class="legend-list" id="clientStatusLegend"></ul>
        </article>
    </section>

    <section class="analytics-grid">
        <article class="panel">
            <div class="panel-head"><div><h3>Évolution de mes paiements</h3><p>Frais de livraison payés par mois · DH</p></div></div>
            <div class="chart-wrap"><canvas id="clientPaymentsChart"></canvas></div>
        </article>
        <article class="panel">
            <div class="panel-head"><div><h3>Mes indicateurs de performance</h3><p>Résultats sur l'ensemble de vos colis</p></div></div>
            <div class="performance-list">
                <div>
                    <div class="performance-label"><strong>Taux de livraison</strong><strong>{{ number_format($tauxLivraison, 1, ',', ' ') }} %</strong></div>
                    <div class="progress-track"><div class="progress-fill" style="width:{{ min(100, max(0, $tauxLivraison)) }}%;background:#15966f;"></div></div>
                </div>
                <div>
                    <div class="performance-label"><strong>Taux de retour</strong><strong>{{ number_format($tauxRetour, 1, ',', ' ') }} %</strong></div>
                    <div class="progress-track"><div class="progress-fill" style="width:{{ min(100, max(0, $tauxRetour)) }}%;background:#d65d67;"></div></div>
                </div>
            </div>
        </article>
    </section>

    <section class="table-box">
        <div class="panel-head"><div><h3>Historique de mes livraisons</h3><p>Vos 8 dernières expéditions</p></div></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Numéro de suivi</th><th>Destinataire</th><th>Destination</th><th>Poids</th><th>Frais</th><th>Date</th><th>Statut</th></tr></thead>
                <tbody>
                @forelse($deliveries as $d)
                    <tr>
                        <td class="tracking">{{ $d->tracking_number }}</td>
                        <td>{{ $d->recipient_name }}</td>
                        <td>{{ $d->destination ?? '—' }}</td>
                        <td>{{ $d->weight !== null ? number_format((float)$d->weight, 2, ',', ' ') . ' kg' : '—' }}</td>
                        <td>{{ number_format((float)$d->shipping_cost, 2, ',', ' ') }} DH</td>
                        <td>{{ $d->created_at ? date('d/m/Y', strtotime($d->created_at)) : '—' }}</td>
                        <td><span class="status-badge">{{ $d->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">Vous n'avez pas encore de livraison.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="actions">
        <a href="/client/nouvelle-livraison" class="action-btn">＋ Créer une nouvelle livraison</a>
        <a href="/client/nouvelle-reclamation" class="action-btn secondary">Déposer une réclamation</a>
    </div>
    <div class="footer-note">NEXA · Espace client · Vos données personnelles de livraison</div>
</main>
<script>
const clientMonthLabels = @json($monthLabels);
const clientShipmentData = @json(array_values($monthlyShipments));
const clientDeliveredData = @json(array_values($monthlyDelivered));
const clientPaymentData = @json(array_values($monthlyPaidFees));
const clientStatusLabels = @json($statusLabels);
const clientStatusValues = @json($statusValues);
const clientStatusColors = @json($statusColors);

if (typeof Chart !== 'undefined') {
    Chart.defaults.font.family = 'Outfit, Arial, sans-serif';
    Chart.defaults.color = '#7b8796';
    new Chart(document.getElementById('clientShipmentsChart'), { type: 'bar', data: { labels: clientMonthLabels, datasets: [{ label: 'Colis créés', data: clientShipmentData, backgroundColor: '#0b9b89', borderRadius: 6, maxBarThickness: 24 }, { label: 'Colis livrés', data: clientDeliveredData, backgroundColor: '#f0b43c', borderRadius: 6, maxBarThickness: 24 }] }, options: { responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 7, padding: 18 } } }, scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#eef1f5' } } } } });
    new Chart(document.getElementById('clientPaymentsChart'), { type: 'line', data: { labels: clientMonthLabels, datasets: [{ label: 'Frais payés (DH)', data: clientPaymentData, borderColor: '#0b9b89', backgroundColor: 'rgba(11,155,137,.12)', fill: true, tension: .35, pointRadius: 3, pointHoverRadius: 5 }] }, options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: { beginAtZero: true, grid: { color: '#eef1f5' }, ticks: { callback: value => Number(value).toLocaleString('fr-FR') + ' DH' } } } } });
    if (clientStatusLabels.length > 0) {
        new Chart(document.getElementById('clientStatusChart'), { type: 'doughnut', data: { labels: clientStatusLabels, datasets: [{ data: clientStatusValues, backgroundColor: clientStatusColors, borderWidth: 3, borderColor: '#fff', hoverOffset: 5 }] }, options: { responsive: true, maintainAspectRatio: false, cutout: '69%', plugins: { legend: { display: false } } } });
        const legend = document.getElementById('clientStatusLegend');
        clientStatusLabels.forEach((label, index) => {
            const item = document.createElement('li');
            const name = document.createElement('span'); name.className = 'legend-name';
            const dot = document.createElement('span'); dot.className = 'legend-dot'; dot.style.backgroundColor = clientStatusColors[index];
            const text = document.createElement('span'); text.textContent = label;
            name.append(dot, text);
            const value = document.createElement('strong'); value.textContent = Number(clientStatusValues[index]).toLocaleString('fr-FR');
            item.append(name, value); legend.appendChild(item);
        });
    }
}
</script>
</body>
</html>