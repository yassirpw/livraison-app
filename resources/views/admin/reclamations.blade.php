<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestion des réclamations | NEXA</title>
<style>
* { box-sizing: border-box; }
body { margin: 0; font-family: Arial, sans-serif; background: #f4f6fa; color: #172b45; }
header { background: #12243a; color: white; padding: 24px 35px; }
main { max-width: 1150px; margin: auto; padding: 30px; }
.back { display: inline-block; color: #25466a; text-decoration: none; margin-bottom: 25px; }
.cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin-bottom: 25px; }
.card, .reclamation { background: white; padding: 22px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); }
.card p { color: #778493; }
.card h2 { font-size: 28px; margin-bottom: 0; }
.reclamation { margin-bottom: 20px; }
.info { background: #f4f6fa; padding: 14px; border-radius: 7px; margin: 15px 0; line-height: 1.8; }
label { display: block; margin: 14px 0 7px; font-weight: bold; font-size: 14px; }
select, textarea { width: 100%; padding: 12px; border: 1px solid #d8dee7; border-radius: 6px; background: white; }
textarea { min-height: 90px; resize: vertical; }
button { margin-top: 16px; padding: 12px 20px; background: #142b45; color: white; border: 0; border-radius: 6px; cursor: pointer; }
.status { display: inline-block; padding: 6px 11px; border-radius: 20px; background: #e8eef8; color: #25466a; font-size: 12px; }
.resolue { background: #e2f7e9; color: #18743b; }
.fermee { background: #eeeef0; color: #555; }
.message { padding: 14px; border-radius: 7px; margin-bottom: 20px; }
.success { background: #e2f7e9; color: #18743b; }
.error { background: #ffe5e5; color: #b42323; }
.empty { background: white; padding: 35px; text-align: center; border-radius: 10px; color: #778493; }
</style>
</head>
<body>
<header>
    <h1>NEXA | Gestion des réclamations</h1>
    <p>Consultation et traitement des réclamations clients</p>
</header>
<main>
<a href="/admin/dashboard" class="back">← Retour au tableau de bord</a>

@if(session('success'))
    <div class="message success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="message error">{{ session('error') }}</div>
@endif

<section class="cards">
    <div class="card"><p>Total des réclamations</p><h2>{{ count($items) }}</h2></div>
    <div class="card"><p>Nouvelles</p><h2>{{ $nouvelle }}</h2></div>
    <div class="card"><p>En cours</p><h2>{{ $enCours }}</h2></div>
</section>

<h2>Liste des réclamations</h2>

@forelse($items as $r)
    <section class="reclamation">
        <h2>Réclamation #{{ $r->id }}</h2>
        <span class="status {{ $r->statut }}">{{ ucfirst(str_replace('_', ' ', $r->statut)) }}</span>
        <div class="info">
            <strong>Client :</strong> {{ $r->client }}<br>
            <strong>Email :</strong> {{ $r->email_client }}<br>
            <strong>Numéro de suivi :</strong> {{ $r->tracking_number }}<br>
            <strong>Type :</strong> {{ $r->type_reclamation }}<br>
            <strong>Sujet :</strong> {{ $r->sujet }}<br>
            <strong>Date :</strong> {{ $r->created_at }}<br>
            <strong>Employé responsable :</strong> {{ $r->employe ?? 'Non affecté' }}
        </div>
        <p><strong>Description :</strong><br>{!! nl2br(e($r->description)) !!}</p>

        <form method="POST" action="/admin/reclamations">
            @csrf
            <input type="hidden" name="reclamation_id" value="{{ $r->id }}">
            <label>Affecter à un employé</label>
            <select name="assigned_to_user_id">
                <option value="">Non affecté</option>
                @foreach($employeeList as $emp)
                    <option value="{{ $emp->id }}" {{ (int)$r->assigned_to_user_id === (int)$emp->id ? 'selected' : '' }}>
                        {{ $emp->name }}
                    </option>
                @endforeach
            </select>
            <label>Statut</label>
            <select name="statut" required>
                @foreach(['nouvelle','en_cours','resolue','fermee'] as $s)
                    <option value="{{ $s }}" {{ $r->statut === $s ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_', ' ', $s)) }}
                    </option>
                @endforeach
            </select>
            <label>Solution / Résolution</label>
            <textarea name="resolution" placeholder="Décrire la solution apportée...">{{ $r->resolution }}</textarea>
            <button type="submit">Enregistrer les modifications</button>
        </form>
    </section>
@empty
    <div class="empty">Aucune réclamation enregistrée pour le moment.</div>
@endforelse

</main>
</body>
</html>