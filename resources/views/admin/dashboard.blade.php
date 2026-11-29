<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration - NEXA</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6fa; margin: 0; padding: 20px; }
        .header { display: flex; justify-content: space-between; background: #101d35; color: white; padding: 15px 30px; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #314b6d; color: white; }
        .btn-logout { background: #e53e3e; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>

    <div class="header">
        <h2>Panneau d'Administration</h2>
        <div>
            <span>Admin: {{ Auth::user()->name }}</span>
            <form action="/deconnexion" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn-logout" style="border:none; cursor:pointer; margin-left: 15px;">Déconnexion</button>
            </form>
        </div>
    </div>

    <h3>Liste de tous les colis</h3>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Numéro de suivi</th>
                <th>Expéditeur</th>
                <th>Destination</th>
                <th>Statut</th>
                <th>Client (ID)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tousLesColis as $colis)
                <tr>
                    <td>{{ $colis->id }}</td>
                    <td><strong>{{ $colis->numero_suivi }}</strong></td>
                    <td>{{ $colis->nom_expediteur }}</td>
                    <td>{{ $colis->adresse_destination }}</td>
                    <td>{{ $colis->statut }}</td>
                    <td>{{ $colis->user_id }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Aucun colis n'a été trouvé dans la base de données.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>