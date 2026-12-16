<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestion des paiements | NEXA</title>
<style>
* { box-sizing: border-box; }
body { margin: 0; font-family: Arial, sans-serif; background: #f4f6fa; color: #172b45; }
header { background: #12243a; color: white; padding: 24px 35px; }
main { max-width: 1250px; margin: auto; padding: 30px; }
.back { display: inline-block; color: #25466a; text-decoration: none; margin-bottom: 25px; }
.cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin-bottom: 25px; }
.card, .box { background: white; padding: 23px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); margin-bottom: 25px; }
.card p { color: #778493; font-size: 14px; }
.card h2 { font-size: 27px; margin-bottom: 0; }
.field { margin-bottom: 17px; }
label { display: block; margin-bottom: 7px; font-weight: bold; font-size: 14px; }
select { width: 100%; padding: 12px; border: 1px solid #d8dee7; border-radius: 6px; background: white; }
button { padding: 11px 18px; background: #142b45; color: white; border: 0; border-radius: 6px; cursor: pointer; }
.confirm { background: #18743b; }
.message { padding: 14px; border-radius: 7px; margin-bottom: 20px; }
.success { background: #e2f7e9; color: #18743b; }
.error { background: #ffe5e5; color: #b42323; }
.table-wrapper { overflow-x: auto; }
table { width: 100%; min-width: 1050px; border-collapse: collapse; }
th, td { padding: 13px; text-align: left; border-bottom: 1px solid #edf0f4; font-size: 13px; }
th { color: #718096; }
.status { display: inline-block; padding: 6px 10px; border-radius: 20px; background: #e8eef8; color: #25466a; font-size: 12px; }
.paye { background: #e2f7e9; color: #18743b; }
.echoue, .rembourse { background: #ffe5e5; color: #b42323; }
.pending { background: #fff3d9; color: #916000; }
.empty { text-align: center; padding: 30px; color: #778493; }
</style>
</head>
<body>
<header>
    <h1>NEXA | Gestion des paiements</h1>
    <p>Suivi des frais de livraison et des paiements COD</p>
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
    <div class="card"><p>Nombre de paiements</p><h2>{{ count($payments) }}</h2></div>
    <div class="card"><p>Montant encaissé</p><h2>{{ number_format($totalPaid, 2) }} DH</h2></div>
    <div class="card"><p>Montant en attente</p><h2>{{ number_format($totalPending, 2) }} DH</h2></div>
</section>

<section class="box">
    <h2>Créer un paiement</h2>
    <form method="POST" action="/admin/paiements/creer">
        @csrf
        <div class="field">
            <label>Choisir la livraison</label>
            <select name="livraison_id" required>
                <option value="">Sélectionner une livraison</option>
                @foreach($livraisons as $l)
                    <option value="{{ $l->id }}">
                        {{ $l->tracking_number }} — Frais : {{ number_format((float)$l->shipping_cost, 2) }} DH — COD : {{ number_format((float)$l->cod_amount, 2) }} DH
                    </option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label>Nature du paiement</label>
            <select name="nature" required>
                <option value="">Choisir</option>
                <option value="frais_livraison">Frais de livraison</option>
                <option value="cod">Contre-remboursement (COD)</option>
            </select>
        </div>
        <div class="field">
            <label>Mode de paiement</label>
            <select name="mode_paiement" required>
                <option value="especes">Espèces</option>
                <option value="en_ligne">En ligne</option>
            </select>
        </div>
        <div class="field">
            <label>Qui doit payer ?</label>
            <select name="payeur" required>
                <option value="expediteur">Expéditeur</option>
                <option value="destinataire">Destinataire</option>
                <option value="autre">Autre</option>
            </select>
        </div>
        <button type="submit">Enregistrer le paiement</button>
    </form>
</section>

<section class="box">
    <h2>Historique des paiements</h2>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>N° suivi</th><th>Nature</th><th>Mode</th><th>Payeur</th>
                    <th>Montant</th><th>Statut</th><th>Encaissé par</th><th>Date paiement</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
            @forelse($payments as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->tracking_number }}</td>
                    <td>{{ $p->nature === 'cod' ? 'Contre-remboursement (COD)' : 'Frais de livraison' }}</td>
                    <td>{{ $p->mode_paiement === 'especes' ? 'Espèces' : 'En ligne' }}</td>
                    <td>{{ ucfirst($p->payeur) }}</td>
                    <td><strong>{{ number_format((float)$p->montant, 2) }} DH</strong></td>
                    <td><span class="status {{ $p->statut }}">{{ ucfirst($p->statut) }}</span></td>
                    <td>{{ $p->encaisseur ?? '-' }}</td>
                    <td>{{ $p->paid_at ?? '-' }}</td>
                    <td>
                        @if($p->statut === 'en_attente' && $p->mode_paiement === 'especes')
                            <form method="POST" action="/admin/paiements/confirmer" onsubmit="return confirm('Confirmer que le montant a réellement été encaissé ?');">
                                @csrf
                                <input type="hidden" name="payment_id" value="{{ $p->id }}">
                                <button type="submit" class="confirm">Confirmer payé</button>
                            </form>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="10" class="empty">Aucun paiement enregistré.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
</main>
</body>
</html>