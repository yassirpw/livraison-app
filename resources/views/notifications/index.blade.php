<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mes notifications | NEXA</title>
<style>
body { font-family: Arial; background: #f4f6fa; margin: 0; padding: 20px; color: #172b45; }
header { background: #12243a; color: white; padding: 20px 30px; border-radius: 8px; margin-bottom: 20px; }
.card { background: white; padding: 20px; border-radius: 10px; margin-bottom: 15px; border-left: 4px solid #25466a; }
.card.read { border-left-color: #aeb8c4; opacity: 0.8; }
.tag { display: inline-block; padding: 4px 8px; border-radius: 20px; background: #e8eef8; color: #25466a; font-size: 12px; margin-right: 5px; }
.read-tag { background: #e2f7e9; color: #18743b; }
button { background: #142b45; color: white; border: 0; border-radius: 6px; padding: 8px 15px; cursor: pointer; font-size: 13px; margin-top: 10px; }
.success { background: #e2f7e9; color: #18743b; padding: 12px; border-radius: 6px; margin-bottom: 15px; }
.empty { background: white; padding: 30px; text-align: center; border-radius: 10px; color: #778493; }
</style>
</head>
<body>
<header>
    <h1>NEXA | Mes notifications</h1>
    <p>Total : {{ count($notifications) }} · Non lues : {{ $nonLues }}</p>
</header>

@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

@if($nonLues > 0)
    <form method="POST" action="/notifications/tout-lire" style="margin-bottom: 15px;">
        @csrf
        <button type="submit">Tout marquer comme lu</button>
    </form>
@endif

@forelse($notifications as $n)
    <div class="card {{ $n->lu_at !== null ? 'read' : '' }}">
        <h3>{{ $n->titre }}</h3>
        <p>{{ $n->message }}</p>
        <span class="tag">{{ $n->type ?: 'Information' }}</span>
        @if($n->lu_at !== null)
            <span class="tag read-tag">Lue</span>
        @else
            <span class="tag">Non lue</span>
            <form method="POST" action="/notifications/{{ $n->id }}/lire" style="display:inline;">
                @csrf
                <button type="submit">Marquer comme lue</button>
            </form>
        @endif
        <p style="font-size:12px;color:#999;margin-top:8px;">{{ $n->created_at }}</p>
    </div>
@empty
    <div class="empty">Vous n'avez aucune notification pour le moment.</div>
@endforelse
</body>
</html>