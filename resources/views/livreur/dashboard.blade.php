<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Espace livreur | NEXA</title>
<style>
* { box-sizing: border-box; }
body { margin: 0; font-family: Arial, sans-serif; background: #f4f6fa; color: #172b45; }
header { background: #12243a; color: white; padding: 25px 35px; }
main { max-width: 1100px; margin: auto; padding: 30px; }
.cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin-bottom: 25px; }
.card, .mission { background: white; padding: 23px; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.04); }
.card p { color: #778493; }
.card h2 { margin-bottom: 0; font-size: 29px; }
.mission { margin-bottom: 20px; }
.info { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin: 20px 0; }
.info-item { background: #f4f6fa; padding: 12px; border-radius: 7px; }
.info-item small { display: block; color: #778493; margin-bottom: 5px; }
.tag { display: inline-block; padding: 6px 10px; border-radius: 20px; background: #e8eef8; color: #25466a; font-size: 12px; }
button { border: 0; background: #142b45; color: white; padding: 12px 20px; border-radius: 6px; cursor: pointer; margin-right: 8px; }
button:hover { background: #25466a; }
.message { padding: 14px; border-radius: 7px; margin-bottom: 20px; }
.success { background: #e2f7e9; color: #18743b; }
.error { background: #ffe5e5; color: #b42323; }
.empty { background: white; padding: 35px; text-align: center; border-radius: 10px; color: #778493; }
.logout { display: inline-block; color: white; margin-top: 12px; font-size: 13px; text-decoration: none; }
@media(max-width: 650px) { main { padding: 15px; } .cards { grid-template-columns: 1fr; } .info { grid-template-columns: 1fr; } }
</style>
</head>
<body>
<header>
    <h1>NEXA | Espace Livreur</h1>
    <p>Bienvenue {{ Auth::user()->name }}</p>
    <form action="/deconnexion" method="POST" style="display:inline;">
        @csrf
        <button type="submit" style="background:none; border:none; color:white; text-decoration:underline; padding:0; cursor:pointer; margin-top:12px; font-size:13px;">Se déconnecter</button>
    </form>
    <a href="/notifications" class="logout">🔔 Mes notifications</a>
</header>
<main>
@if($message !== '')
    <div class="message {{ $messageType }}">{{ $message }}</div>
@endif
@if(session('error'))
    <div class="message error">{{ session('error') }}</div>
@endif

<section class="cards">
    <div class="card"><p>Total des missions</p><h2>{{ $total }}</h2></div>
    <div class="card"><p>Missions en attente</p><h2>{{ $pending }}</h2></div>
    <div class="card"><p>Missions terminées</p><h2>{{ $completed }}</h2></div>
</section>

<h2>Mes missions</h2>

@forelse($missions as $m)
    <section class="mission">
        <h3>Colis : {{ $m->tracking_number }}</h3>
        <p>
            <span class="tag">{{ $m->type_mission === 'ramassage' ? 'Ramassage' : 'Distribution' }}</span>
            <span class="tag">{{ ucfirst(str_replace('_', ' ', $m->statut)) }}</span>
        </p>
        <div class="info">
            <div class="info-item"><small>Destinataire</small><strong>{{ $m->recipient_name }}</strong></div>
            <div class="info-item"><small>Téléphone</small>{{ $m->recipient_phone }}</div>
            <div class="info-item"><small>Départ</small>{{ $m->ville_depart }}</div>
            <div class="info-item"><small>Destination</small>{{ $m->ville_arrivee }}</div>
            <div class="info-item"><small>Adresse de livraison</small>{{ $m->delivery_address }}</div>
            <div class="info-item"><small>Poids</small>{{ $m->weight }} kg</div>
        </div>
        <p>Date d'affectation : {{ $m->assigned_at }}</p>

        @if($m->statut === 'en_attente')
            <form method="POST" action="/livreur/action">
                @csrf
                <input type="hidden" name="affectation_id" value="{{ $m->id }}">
                <input type="hidden" name="action" value="accepter">
                <button type="submit">Accepter la mission</button>
            </form>
        @elseif($m->statut === 'acceptee')
            <form method="POST" action="/livreur/action">
                @csrf
                <input type="hidden" name="affectation_id" value="{{ $m->id }}">
                <input type="hidden" name="action" value="demarrer">
                <button type="submit">Démarrer la mission</button>
            </form>
        @elseif($m->statut === 'en_cours')
            <form method="POST" action="/livreur/action" onsubmit="return confirm('Confirmer la fin de cette mission ?');">
                @csrf
                <input type="hidden" name="affectation_id" value="{{ $m->id }}">
                <input type="hidden" name="action" value="terminer">
                <button type="submit">Terminer la mission</button>
            </form>
        @else
            <p class="tag">Mission terminée</p>
        @endif
    </section>
@empty
    <div class="empty">Aucune mission ne vous a été affectée pour le moment.</div>
@endforelse
</main>
</body>
</html>