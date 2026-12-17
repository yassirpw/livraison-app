<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tableau de bord | NEXA</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<style>
:root { --navy: #12243a; --teal: #079b88; --teal-dark: #087e73; --bg: #f3f6f9; --text: #172b45; --muted: #7b8796; --line: #edf0f4; --white: #ffffff; --shadow: 0 8px 28px rgba(22, 42, 66, .055); }
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Outfit', Arial, sans-serif; background: var(--bg); color: var(--text); }
a { color: inherit; }
.sidebar { position: fixed; inset: 0 auto 0 0; width: 250px; background: var(--navy); color: #fff; padding: 28px 18px; overflow-y: auto; z-index: 20; }
.brand { display: flex; align-items: center; gap: 11px; padding: 0 10px; margin-bottom: 6px; }
.brand-mark { width: 36px; height: 36px; border-radius: 11px; background: linear-gradient(145deg, #16b69f, #087e73); display: grid; place-items: center; font-weight: 800; font-size: 19px; }
.logo { font-size: 27px; font-weight: 800; letter-spacing: .4px; }
.subtitle { color: #a9b7ca; font-size: 10px; letter-spacing: 1.4px; margin: 5px 0 34px 57px; }
.nav-title { color: #8596aa; font-size: 10px; letter-spacing: 1.5px; font-weight: 700; padding: 0 12px; margin: 0 0 12px; }
.nav-item { display: flex; align-items: center; gap: 12px; padding: 11px 13px; margin: 4px 0; color: #dce5ef; text-decoration: none; border-radius: 9px; font-size: 13px; transition: .18s ease; }
.nav-item:hover { background: rgba(255,255,255,.08); color: #fff; }
.nav-item.active { background: var(--teal); color: #fff; box-shadow: 0 6px 18px rgba(7,155,136,.2); }
.nav-icon { width: 20px; text-align: center; font-size: 15px; }
.sidebar-foot { margin: 30px 9px 0; border-top: 1px solid rgba(255,255,255,.12); padding-top: 18px; color: #9eacbd; font-size: 11px; line-height: 1.6; }
.main { margin-left: 250px; padding: 28px 34px 42px; max-width: 1800px; }
.topbar { display: flex; justify-content: space-between; align-items: center; gap: 18px; margin-bottom: 27px; }
.eyebrow { color: var(--teal-dark); text-transform: uppercase; font-size: 10px; font-weight: 700; letter-spacing: 1.6px; margin-bottom: 6px; }
h1 { font-size: clamp(23px, 2.2vw, 30px); letter-spacing: -.5px; }
.welcome { color: var(--muted); font-size: 13px; margin-top: 5px; }
.top-actions { display: flex; align-items: center; gap: 10px; }
.period-pill, .admin-pill { background: #fff; border: 1px solid var(--line); border-radius: 11px; padding: 11px 14px; color: #536174; font-size: 12px; box-shadow: 0 2px 8px rgba(20,40,60,.025); }
.admin-pill strong { color: var(--text); }
.section-heading { display: flex; justify-content: space-between; align-items: end; margin: 22px 0 14px; gap: 12px; }
.section-heading h2 { font-size: 17px; }
.section-heading p { color: var(--muted); font-size: 11px; margin-top: 4px; }
.cards { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 15px; }
.card { background: var(--white); border: 1px solid rgba(230,235,241,.9); border-radius: 14px; padding: 18px 19px; box-shadow: var(--shadow); min-width: 0; }
.card-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
.card-label { color: #68778a; font-size: 12px; font-weight: 500; }
.card-icon { width: 34px; height: 34px; display: grid; place-items: center; border-radius: 11px; background: #e8f7f4; color: var(--teal-dark); font-size: 16px; }
.card-value { font-size: clamp(23px, 2.1vw, 29px); letter-spacing: -.6px; font-weight: 700; margin-top: 14px; }
.card-note { color: #8b96a4; font-size: 11px; margin-top: 5px; }
.card-note .positive { color: #15966f; font-weight: 600; }
.card-note .negative { color: #d65d67; font-weight: 600; }
.small-cards { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-top: 13px; }
.small-card { background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 14px 16px; display: flex; justify-content: space-between; align-items: center; gap: 10px; }
.small-card span { color: #778497; font-size: 11px; display: block; }
.small-card strong { display: block; margin-top: 4px; font-size: 19px; }
.small-icon { width: 31px; height: 31px; border-radius: 9px; background: #f1f5f8; display: grid; place-items: center; color: #63748a; }
.financial-cards { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 13px; }
.finance-card { background: #fff; border: 1px solid var(--line); border-radius: 13px; padding: 16px 18px; box-shadow: var(--shadow); }
.finance-card .finance-label { color: var(--muted); font-size: 11px; }
.finance-card strong { display: block; font-size: 21px; margin-top: 8px; }
.finance-card small { color: #8c97a5; display: block; font-size: 10px; margin-top: 5px; line-height: 1.5; }
.analytics-grid { display: grid; grid-template-columns: minmax(0, 1.55fr) minmax(280px, .9fr); gap: 15px; margin-top: 16px; }
.panel { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 19px; box-shadow: var(--shadow); min-width: 0; }
.panel-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; margin-bottom: 15px; }
.panel-head h3 { font-size: 14px; }
.panel-head p { color: var(--muted); font-size: 10px; margin-top: 4px; }
.chart-wrap { position: relative; width: 100%; height: 270px; }
.chart-wrap.doughnut { height: 235px; max-width: 340px; margin: 0 auto; }
.legend-list { list-style: none; display: grid; gap: 9px; margin-top: 12px; }
.legend-list li { display: flex; justify-content: space-between; align-items: center; gap: 10px; color: #647286; font-size: 11px; }
.legend-name { display: flex; align-items: center; gap: 8px; }
.legend-dot { width: 9px; height: 9px; border-radius: 50%; flex: 0 0 9px; }
.bottom-grid { display: grid; grid-template-columns: minmax(270px, .85fr) minmax(0, 1.4fr); gap: 15px; margin-top: 15px; }
.stock-list { display: grid; gap: 13px; }
.stock-row { display: grid; grid-template-columns: minmax(0,1fr) auto; gap: 10px; align-items: center; }
.stock-name { font-size: 12px; font-weight: 600; }
.stock-city { color: var(--muted); font-size: 10px; margin-top: 3px; }
.stock-number { font-size: 12px; font-weight: 700; }
.stock-track { height: 6px; background: #edf2f5; border-radius: 99px; overflow: hidden; margin-top: 7px; }
.stock-fill { height: 100%; background: linear-gradient(90deg, #16b69f, #087e73); border-radius: 99px; }
.table-wrap { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; min-width: 650px; }
th, td { padding: 12px 10px; text-align: left; border-bottom: 1px solid #eef1f5; font-size: 11px; white-space: nowrap; }
th { color: #8994a2; font-weight: 600; background: #fbfcfd; }
td { color: #46566a; }
.tracking { font-weight: 700; color: var(--navy); }
.status-badge { display: inline-block; padding: 5px 8px; border-radius: 99px; background: #eef5f5; font-size: 10px; font-weight: 600; }
.empty { text-align: center; color: var(--muted); padding: 24px; }
.footer-note { text-align: center; color: #9aa4b1; font-size: 10px; margin-top: 22px; }
@media (max-width: 1250px) { .main { padding-left: 24px; padding-right: 24px; } .cards { grid-template-columns: repeat(2, minmax(0, 1fr)); } .small-cards { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 850px) { .sidebar { position: relative; width: 100%; height: auto; padding: 18px; } .subtitle { margin-bottom: 20px; } .sidebar nav { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 3px; } .nav-title { margin-top: 8px; } .sidebar-foot { display: none; } .main { margin-left: 0; padding: 22px 16px 35px; } .analytics-grid, .bottom-grid { grid-template-columns: 1fr; } }
@media (max-width: 560px) { .topbar { align-items: flex-start; flex-direction: column; } .top-actions { width: 100%; flex-wrap: wrap; } .cards, .small-cards, .financial-cards { grid-template-columns: 1fr; } .card { padding: 16px; } .chart-wrap { height: 235px; } .panel { padding: 15px; } }
</style>
</head>
<body>

<aside class="sidebar">
    <div class="brand"><div class="brand-mark">N</div><div class="logo">NEXA</div></div>
    <div class="subtitle">DELIVERY MANAGEMENT</div>
    <div class="nav-title">MENU PRINCIPAL</div>
    <nav>
        <a href="/admin/dashboard" class="nav-item active"><span class="nav-icon">▦</span>Tableau de bord</a>
        <a href="/admin/clients" class="nav-item"><span class="nav-icon">♙</span>Clients</a>
        <a href="/admin/employes" class="nav-item"><span class="nav-icon">♧</span>Employés</a>
        <a href="/admin/livreurs" class="nav-item"><span class="nav-icon">♧</span>Livreurs</a>
        <a href="/admin/livraisons" class="nav-item"><span class="nav-icon">▣</span>Livraisons</a>
        <a href="/admin/agences" class="nav-item"><span class="nav-icon">⌂</span>Agences et stocks</a>
        <a href="/admin/tarifs" class="nav-item"><span class="nav-icon">＄</span>Tarifs</a>
        <a href="/admin/missions" class="nav-item"><span class="nav-icon">⇄</span>Missions des livreurs</a>
        <a href="/admin/affectations" class="nav-item"><span class="nav-icon">＋</span>Affectations</a>
        <a href="/admin/reclamations" class="nav-item"><span class="nav-icon">☷</span>Réclamations</a>
        <a href="/admin/paiements" class="nav-item"><span class="nav-icon">◈</span>Paiements</a>
    </nav>
    <div class="sidebar-foot">NEXA · Administration<br>Gestion centralisée des livraisons</div>
</aside>

<main class="main">
    <header class="topbar">
        <div>
            <div class="eyebrow">Vue d'ensemble</div>
            <h1>Tableau de bord</h1>
            <p class="welcome">Bienvenue dans votre espace administrateur NEXA.</p>
        </div>
        <div class="top-actions">
            <div class="period-pill">◷ &nbsp; Statistiques globales</div>
            <div class="admin-pill">Administrateur : <strong>{{ Auth::user()->name }}</strong></div>
        <form action="/deconnexion" method="POST" style="display:inline;">
    @csrf
    <button type="submit" style="background:#e53e3e; color:white; border:none; border-radius:8px; padding:10px 14px; font-size:12px; cursor:pointer;">
        Déconnexion
    </button>
</form>
        </div>
    </header>

    <section>
        <div class="section-heading">
            <div>
                <h2>Vue générale des colis</h2>
                <p>Indicateurs calculés à partir de la base de données.</p>
            </div>
        </div>
        <div class="cards">
            <article class="card">
                <div class="card-top"><span class="card-label">Total des colis</span><span class="card-icon">▣</span></div>
                <div class="card-value">{{ number_format($totalColis, 0, ',', ' ') }}</div>
                <div class="card-note">Toutes les livraisons enregistrées</div>
            </article>
            <article class="card">
                <div class="card-top"><span class="card-label">Colis actifs</span><span class="card-icon">⇢</span></div>
                <div class="card-value">{{ number_format($colisAttente + $colisTransit, 0, ',', ' ') }}</div>
                <div class="card-note">{{ number_format($colisAttente, 0, ',', ' ') }} en attente · {{ number_format($colisTransit, 0, ',', ' ') }} en traitement</div>
            </article>
            <article class="card">
                <div class="card-top"><span class="card-label">Colis livrés</span><span class="card-icon">✓</span></div>
                <div class="card-value">{{ number_format($colisLivres, 0, ',', ' ') }}</div>
                <div class="card-note"><span class="positive">{{ number_format($tauxLivraison, 1, ',', ' ') }} %</span> du total des colis</div>
            </article>
            <article class="card">
                <div class="card-top"><span class="card-label">Colis retournés</span><span class="card-icon">↶</span></div>
                <div class="card-value">{{ number_format($colisRetournes, 0, ',', ' ') }}</div>
                <div class="card-note"><span class="negative">{{ number_format($tauxRetour, 1, ',', ' ') }} %</span> du total des colis</div>
            </article>
        </div>
        <div class="small-cards">
            <div class="small-card"><div><span>Total clients</span><strong>{{ number_format($totalClients, 0, ',', ' ') }}</strong></div><div class="small-icon">♙</div></div>
            <div class="small-card"><div><span>Total livreurs</span><strong>{{ number_format($totalLivreurs, 0, ',', ' ') }}</strong></div><div class="small-icon">♧</div></div>
            <div class="small-card"><div><span>Total employés</span><strong>{{ number_format($totalEmployes, 0, ',', ' ') }}</strong></div><div class="small-icon">♧</div></div>
            <div class="small-card"><div><span>Total agences</span><strong>{{ number_format($totalAgences, 0, ',', ' ') }}</strong></div><div class="small-icon">⌂</div></div>
        </div>
    </section>

    <section>
        <div class="section-heading">
            <div>
                <h2>Vue financière</h2>
                <p>Les frais de livraison et les montants COD sont présentés séparément.</p>
            </div>
        </div>
        <div class="financial-cards">
            <article class="finance-card"><div class="finance-label">Frais de livraison facturés</div><strong>{{ number_format($totalFraisFactures, 2, ',', ' ') }} DH</strong><small>Somme des shipping_cost enregistrés sur les livraisons.</small></article>
            <article class="finance-card"><div class="finance-label">Frais de livraison encaissés</div><strong>{{ number_format($fraisEncaisses, 2, ',', ' ') }} DH</strong><small>Paiements de nature « frais_livraison » avec statut « payé ».</small></article>
            <article class="finance-card"><div class="finance-label">COD encaissé</div><strong>{{ number_format($codEncaisse, 2, ',', ' ') }} DH</strong><small>Contre-remboursement payé, affiché séparément du chiffre d'affaires transport.</small></article>
        </div>
        <p class="card-note" style="margin:9px 3px 0;">Frais de livraison en attente de paiement : <strong>{{ number_format($fraisEnAttente, 2, ',', ' ') }} DH</strong></p>
    </section>

    <section class="analytics-grid">
        <article class="panel">
            <div class="panel-head"><div><h3>Évolution des livraisons</h3><p>Nombre de colis créés et livrés · 12 derniers mois</p></div></div>
            <div class="chart-wrap"><canvas id="shipmentsChart"></canvas></div>
        </article>
        <article class="panel">
            <div class="panel-head"><div><h3>Répartition des statuts</h3><p>État actuel de l'ensemble des colis</p></div></div>
            <div class="chart-wrap doughnut"><canvas id="statusChart"></canvas></div>
            <ul class="legend-list" id="statusLegend"></ul>
        </article>
    </section>

    <section class="analytics-grid">
        <article class="panel">
            <div class="panel-head"><div><h3>Frais de livraison encaissés</h3><p>Évolution mensuelle des paiements confirmés · MAD</p></div></div>
            <div class="chart-wrap"><canvas id="revenueChart"></canvas></div>
        </article>
        <article class="panel">
            <div class="panel-head"><div><h3>Indicateurs de performance</h3><p>Résultats sur l'ensemble des livraisons</p></div></div>
            <div style="display:grid;gap:18px;padding:10px 2px;">
                <div>
                    <div style="display:flex;justify-content:space-between;gap:10px;font-size:12px;margin-bottom:8px;"><strong>Taux de livraison</strong><strong>{{ number_format($tauxLivraison, 1, ',', ' ') }} %</strong></div>
                    <div style="height:9px;background:#edf2f5;border-radius:99px;overflow:hidden;"><div style="height:100%;width:{{ min(100, max(0, $tauxLivraison)) }}%;background:#15966f;border-radius:99px;"></div></div>
                </div>
                <div>
                    <div style="display:flex;justify-content:space-between;gap:10px;font-size:12px;margin-bottom:8px;"><strong>Taux de retour</strong><strong>{{ number_format($tauxRetour, 1, ',', ' ') }} %</strong></div>
                    <div style="height:9px;background:#edf2f5;border-radius:99px;overflow:hidden;"><div style="height:100%;width:{{ min(100, max(0, $tauxRetour)) }}%;background:#d65d67;border-radius:99px;"></div></div>
                </div>
                <div class="small-card" style="background:#f8fafb;"><div><span>Colis annulés</span><strong>{{ number_format($colisAnnules, 0, ',', ' ') }}</strong></div><div class="small-icon">×</div></div>
                <div class="small-card" style="background:#f8fafb;"><div><span>Colis en attente</span><strong>{{ number_format($colisAttente, 0, ',', ' ') }}</strong></div><div class="small-icon">◷</div></div>
            </div>
        </article>
    </section>

    <section class="bottom-grid">
        <article class="panel">
            <div class="panel-head"><div><h3>Stock des colis par agence</h3><p>Colis actuellement présents dans chaque agence</p></div></div>
            @if($agences && count($agences) > 0)
                @php $maxStock = max(1, max(array_map(fn($a) => (int)$a->stock, $agences))); @endphp
                <div class="stock-list">
                    @foreach($agences as $agence)
                        @php $stock = (int)$agence->stock; @endphp
                        <div>
                            <div class="stock-row">
                                <div><div class="stock-name">{{ $agence->agence }}</div><div class="stock-city">{{ $agence->ville ?? '' }}</div></div>
                                <div class="stock-number">{{ number_format($stock, 0, ',', ' ') }}</div>
                            </div>
                            <div class="stock-track"><div class="stock-fill" style="width:{{ min(100, ($stock / $maxStock) * 100) }}%;"></div></div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty">Aucune agence disponible.</div>
            @endif
        </article>

        <article class="panel">
            <div class="panel-head">
                <div><h3>Dernières livraisons</h3><p>Les 8 derniers colis enregistrés dans NEXA</p></div>
                <a href="/admin/livraisons" style="font-size:11px;color:var(--teal-dark);text-decoration:none;font-weight:600;">Voir tout →</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Suivi</th><th>Client</th><th>Destinataire</th><th>Frais</th><th>Statut</th><th>Date</th></tr></thead>
                    <tbody>
                    @if($latestShipments && count($latestShipments) > 0)
                        @foreach($latestShipments as $shipment)
                            <tr>
                                <td class="tracking">{{ $shipment->tracking_number }}</td>
                                <td>{{ $shipment->client_name ?? '—' }}</td>
                                <td>{{ $shipment->recipient_name }}</td>
                                <td>{{ number_format($shipment->shipping_cost, 2, ',', ' ') }} DH</td>
                                <td><span class="status-badge">{{ $shipment->status }}</span></td>
                                <td>{{ $shipment->created_at ? date('d/m/Y', strtotime($shipment->created_at)) : '—' }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr><td colspan="6" class="empty">Aucune livraison enregistrée pour le moment.</td></tr>
                    @endif
                    </tbody>
                </table>
            </div>
        </article>
    </section>

    <div class="footer-note">NEXA · Tableau de bord administrateur · Données issues de la base MySQL</div>
</main>

<script>
const monthLabels = @json($monthLabels);
const shipmentData = @json(array_values($monthlyShipments));
const deliveredData = @json(array_values($monthlyDelivered));
const revenueData = @json(array_values($monthlyRevenue));
const statusLabels = @json($statusLabels);
const statusValues = @json($statusValues);
const statusColors = @json($statusColors);

if (typeof Chart !== 'undefined') {
    Chart.defaults.font.family = "Outfit, Arial, sans-serif";
    Chart.defaults.color = '#7b8796';

    new Chart(document.getElementById('shipmentsChart'), {
        type: 'bar',
        data: {
            labels: monthLabels,
            datasets: [
                { label: 'Colis créés', data: shipmentData, backgroundColor: '#0b9b89', borderRadius: 6, maxBarThickness: 24 },
                { label: 'Colis livrés', data: deliveredData, backgroundColor: '#f0b43c', borderRadius: 6, maxBarThickness: 24 }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 7, padding: 18 } } }, scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#eef1f5' } } } }
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: { labels: statusLabels, datasets: [{ data: statusValues, backgroundColor: statusColors, borderWidth: 3, borderColor: '#fff', hoverOffset: 5 }] },
        options: { responsive: true, maintainAspectRatio: false, cutout: '69%', plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: { labels: monthLabels, datasets: [{ label: 'Frais encaissés (DH)', data: revenueData, borderColor: '#0b9b89', backgroundColor: 'rgba(11,155,137,.12)', fill: true, tension: .35, pointRadius: 3, pointHoverRadius: 5 }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: { beginAtZero: true, grid: { color: '#eef1f5' }, ticks: { callback: value => Number(value).toLocaleString('fr-FR') + ' DH' } } } }
    });

    const legend = document.getElementById('statusLegend');
    statusLabels.forEach((label, index) => {
        const item = document.createElement('li');
        const name = document.createElement('span'); name.className = 'legend-name';
        const dot = document.createElement('span'); dot.className = 'legend-dot'; dot.style.backgroundColor = statusColors[index];
        const text = document.createElement('span'); text.textContent = label;
        name.append(dot, text);
        const value = document.createElement('strong'); value.textContent = Number(statusValues[index]).toLocaleString('fr-FR');
        item.append(name, value); legend.appendChild(item);
    });
} else {
    document.querySelectorAll('.chart-wrap').forEach(el => { el.innerHTML = '<p class="empty">Le graphique nécessite une connexion Internet pour charger Chart.js.</p>'; });
}
</script>
</body>
</html>