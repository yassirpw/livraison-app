<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Espace Client - NEXA</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7fafc; margin: 0; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; background: white; padding: 15px 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .header h1 { color: #2d3748; font-size: 1.5rem; }
        .btn-logout { background: #e53e3e; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; font-size: 14px; }
        .container { margin-top: 30px; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #edf2f7; }
        th { background: #2d3748; color: white; }
        .statut { padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold; }
        .en-cours { background: #fefcbf; color: #b7791f; }
        .livre { background: #c6f6d5; color: #22543d; }
        .btn-ajouter { background: #38a169; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; display: inline-block; margin-bottom: 20px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Bienvenue, {{ Auth::user()->name }} 👋</h1>
        <form action="/deconnexion" method="POST" style="margin: 0;">
            @csrf
            <button type="submit" class="btn-logout">Déconnexion</button>
        </form>
    </div>

    <div class="container">
        <h2>Mes Colis</h2>
        
        <a href="/client/colis/creer" class="btn-ajouter">+ Créer un nouveau colis</a>

        <table>
            <thead>
                <tr>
                    <th>Numéro de suivi</th>
                    <th>Destination</th>
                    <th>Statut</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mesColis as $colis)
                    <tr>
                        <td><strong>{{ $colis->numero_suivi }}</strong></td>
                        <td>{{ $colis->adresse_destination }}</td>
                        <td>
                            <span class="statut {{ $colis->statut == 'Livré' ? 'livre' : 'en-cours' }}">
                                {{ $colis->statut }}
                            </span>
                        </td>
                        <td>{{ $colis->created_at->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #a0aec0;">Vous n'avez aucun colis pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
        <div style="margin: 20px 0; display: flex; gap: 15px; flex-wrap: wrap;">
        <a href="/admin/agences" style="padding: 10px 20px; background: #12243a; color: white; text-decoration: none; border-radius: 6px;">Gestion des agences</a>
        <a href="/admin/clients/ajouter" style="padding: 10px 20px; background: #12243a; color: white; text-decoration: none; border-radius: 6px;">Ajouter un client</a>
        <a href="/admin/employes/ajouter" style="padding: 10px 20px; background: #12243a; color: white; text-decoration: none; border-radius: 6px;">Ajouter un employé</a>
        <a href="/admin/livreurs/ajouter" style="padding: 10px 20px; background: #12243a; color: white; text-decoration: none; border-radius: 6px;">Ajouter un livreur</a>
    </div>

</body>
</html>