<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Colis;

class AdminController extends Controller
{
    // --- CONNEXION ---
    public function showLogin()
    {
        return view('admin.connexion');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect('/admin/dashboard');
            }

            if (Auth::user()->role === 'livreur') {
                return redirect('/livreur/dashboard');
            }

          if (Auth::user()->role === 'employe') {
          return redirect('/employe/dashboard');
            }

            Auth::logout();
            return back()->withErrors(['email' => 'Vous n\'avez pas les droits d\'administration.']);
        }

        return back()->withErrors(['email' => 'Les identifiants ne correspondent pas.']);
    }

    // --- DASHBOARD COMPLET ---
    public function dashboard()
    {
        $totalClients = DB::table('clients')->count();
        $totalLivreurs = DB::table('livreurs')->count();
        $totalEmployes = DB::table('employes')->count();
        $totalAgences = DB::table('agences')->count();
        $totalColis = DB::table('livraisons')->count();

        $colisAttente = DB::table('livraisons')->whereIn('status', ['cree', 'a_ramasser'])->count();
        $colisTransit = DB::table('livraisons')->whereIn('status', ['ramasse', 'recu_agence_depart', 'en_transit', 'recu_agence_arrivee', 'en_cours_livraison'])->count();
        $colisLivres = DB::table('livraisons')->where('status', 'livre')->count();
        $colisRetournes = DB::table('livraisons')->where('status', 'retour_expediteur')->count();
        $colisAnnules = DB::table('livraisons')->where('status', 'annule')->count();

        $tauxLivraison = $totalColis > 0 ? ($colisLivres / $totalColis) * 100 : 0;
        $tauxRetour = $totalColis > 0 ? ($colisRetournes / $totalColis) * 100 : 0;

        $totalFraisFactures = (float) DB::table('livraisons')->sum('shipping_cost');

        $financial = DB::selectOne("
            SELECT
                COALESCE(SUM(CASE WHEN nature = 'frais_livraison' AND statut = 'paye' THEN montant ELSE 0 END), 0) AS frais_encaisses,
                COALESCE(SUM(CASE WHEN nature = 'frais_livraison' AND statut = 'en_attente' THEN montant ELSE 0 END), 0) AS frais_en_attente,
                COALESCE(SUM(CASE WHEN nature = 'cod' AND statut = 'paye' THEN montant ELSE 0 END), 0) AS cod_encaisse
            FROM paiements
        ");

        $fraisEncaisses = $financial->frais_encaisses ?? 0;
        $fraisEnAttente = $financial->frais_en_attente ?? 0;
        $codEncaisse = $financial->cod_encaisse ?? 0;

        $statusRows = DB::select("
            SELECT status, COUNT(*) AS total
            FROM livraisons
            GROUP BY status
            ORDER BY total DESC
        ");

        $statusLabels = [];
        $statusValues = [];
        $statusColors = [];

        $labelsMap = [
            'cree' => 'Créé', 'a_ramasser' => 'À ramasser', 'ramasse' => 'Ramassé',
            'recu_agence_depart' => 'Reçu agence départ', 'en_transit' => 'En transit',
            'recu_agence_arrivee' => 'Reçu agence arrivée', 'en_cours_livraison' => 'En cours livraison',
            'livre' => 'Livré', 'echec_livraison' => 'Échec livraison',
            'retour_expediteur' => 'Retour expéditeur', 'annule' => 'Annulé'
        ];
        $colorsMap = [
            'cree' => '#94a3b8', 'a_ramasser' => '#d99a27', 'ramasse' => '#647cc5',
            'recu_agence_depart' => '#5478b8', 'en_transit' => '#7165c7',
            'recu_agence_arrivee' => '#3197a5', 'en_cours_livraison' => '#168f82',
            'livre' => '#15966f', 'echec_livraison' => '#dc6b59',
            'retour_expediteur' => '#d65d67', 'annule' => '#7c8798'
        ];

        foreach ($statusRows as $row) {
            $statusLabels[] = $labelsMap[$row->status] ?? ucfirst(str_replace('_', ' ', $row->status));
            $statusValues[] = (int)$row->total;
            $statusColors[] = $colorsMap[$row->status] ?? '#64748b';
        }

        if (empty($statusLabels)) {
            $statusLabels = ['Aucune livraison'];
            $statusValues = [1];
            $statusColors = ['#e2e8f0'];
        }

        $firstMonth = (new \DateTimeImmutable('first day of this month'))->modify('-11 months');
        $monthNames = ['Jan','Fév','Mar','Avr','Mai','Jun','Jul','Aoû','Sep','Oct','Nov','Déc'];
        $monthLabels = [];
        $monthlyShipments = [];
        $monthlyDelivered = [];
        $monthlyRevenue = [];

        for ($i = 0; $i < 12; $i++) {
            $month = $firstMonth->modify("+$i months");
            $key = $month->format('Y-m');
            $monthLabels[] = $monthNames[(int)$month->format('n') - 1] . ' ' . $month->format('y');
            $monthlyShipments[$key] = 0;
            $monthlyDelivered[$key] = 0;
            $monthlyRevenue[$key] = 0;
        }

        $firstMonthSql = $firstMonth->format('Y-m-d');

        $shipmentRows = DB::select("
            SELECT DATE_FORMAT(created_at, '%Y-%m') AS month_key, COUNT(*) AS total,
                   SUM(CASE WHEN status = 'livre' THEN 1 ELSE 0 END) AS delivered
            FROM livraisons WHERE created_at >= ? GROUP BY DATE_FORMAT(created_at, '%Y-%m') ORDER BY month_key
        ", [$firstMonthSql]);

        foreach ($shipmentRows as $row) {
            if (array_key_exists($row->month_key, $monthlyShipments)) {
                $monthlyShipments[$row->month_key] = (int)$row->total;
                $monthlyDelivered[$row->month_key] = (int)$row->delivered;
            }
        }

        $revenueRows = DB::select("
            SELECT DATE_FORMAT(COALESCE(paid_at, created_at), '%Y-%m') AS month_key,
                   COALESCE(SUM(montant), 0) AS total
            FROM paiements
            WHERE nature = 'frais_livraison' AND statut = 'paye' AND COALESCE(paid_at, created_at) >= ?
            GROUP BY DATE_FORMAT(COALESCE(paid_at, created_at), '%Y-%m') ORDER BY month_key
        ", [$firstMonthSql]);

        foreach ($revenueRows as $row) {
            if (array_key_exists($row->month_key, $monthlyRevenue)) {
                $monthlyRevenue[$row->month_key] = (float)$row->total;
            }
        }

        $agences = DB::select("
            SELECT a.nom AS agence, v.nom AS ville, COUNT(l.id) AS stock
            FROM agences a
            LEFT JOIN villes v ON a.ville_id = v.id
            LEFT JOIN livraisons l ON l.current_agence_id = a.id
                AND l.status NOT IN ('livre', 'annule', 'retour_expediteur')
            GROUP BY a.id, a.nom, v.nom
            ORDER BY v.nom, a.nom
        ");

        $latestShipments = DB::select("
            SELECT l.id, l.tracking_number, l.recipient_name, l.delivery_address,
                   l.shipping_cost, l.status, l.created_at, u.name AS client_name
            FROM livraisons l
            LEFT JOIN clients c ON c.id = l.client_id
            LEFT JOIN users u ON u.id = c.user_id
            ORDER BY l.created_at DESC, l.id DESC
            LIMIT 8
        ");

        return view('admin.dashboard', compact(
            'totalClients', 'totalLivreurs', 'totalEmployes', 'totalAgences', 'totalColis',
            'colisAttente', 'colisTransit', 'colisLivres', 'colisRetournes', 'colisAnnules',
            'tauxLivraison', 'tauxRetour',
            'totalFraisFactures', 'fraisEncaisses', 'fraisEnAttente', 'codEncaisse',
            'statusLabels', 'statusValues', 'statusColors',
            'monthLabels', 'monthlyShipments', 'monthlyDelivered', 'monthlyRevenue',
            'agences', 'latestShipments'
        ));
    }

    // --- AGENCES ---
    public function agences()
    {
        $sql = "
            SELECT
                a.id, a.code, a.nom, a.adresse, a.statut,
                v.nom AS ville,
                (SELECT COUNT(*) FROM livraisons l WHERE l.current_agence_id = a.id AND l.status IN ('recu_agence_depart','recu_agence_arrivee','retour_en_agence')) AS stock,
                (SELECT COUNT(*) FROM mouvements_agence m WHERE m.agence_destination_id = a.id AND m.type_mouvement IN ('reception','transfert','retour')) AS entrees,
                (SELECT COUNT(*) FROM mouvements_agence m WHERE m.agence_source_id = a.id AND m.type_mouvement IN ('sortie','transfert')) AS sorties
            FROM agences a
            LEFT JOIN villes v ON a.ville_id = v.id
            ORDER BY v.nom ASC
        ";

        $agences = DB::select($sql);
        $totalAgences = count($agences);
        $totalStock = 0;
        $totalEntrees = 0;
        $totalSorties = 0;

        foreach ($agences as $a) {
            $totalStock += (int)$a->stock;
            $totalEntrees += (int)$a->entrees;
            $totalSorties += (int)$a->sorties;
        }

        return view('admin.agences', compact('agences', 'totalAgences', 'totalStock', 'totalEntrees', 'totalSorties'));
    }

    // --- CLIENTS ---
    public function clients(Request $request)
    {
        $search = trim($request->get('search', ''));

        $sql = "
            SELECT c.id, u.name, u.email, u.phone, c.type_client, c.raison_sociale,
                   v.nom AS ville, u.is_active
            FROM clients c
            INNER JOIN users u ON c.user_id = u.id
            LEFT JOIN villes v ON c.ville_id = v.id
            WHERE u.role = 'client'
        ";

        if ($search !== '') {
            $sql .= " AND (u.name LIKE ? OR u.email LIKE ? OR u.phone LIKE ? OR v.nom LIKE ?)";
        }

        $sql .= " ORDER BY c.id DESC";

        if ($search !== '') {
            $term = '%' . $search . '%';
            $clients = DB::select($sql, [$term, $term, $term, $term]);
        } else {
            $clients = DB::select($sql);
        }

        $villes = DB::select("SELECT id, nom FROM villes WHERE statut = 'active' ORDER BY nom");

        return view('admin.clients.index', compact('clients', 'villes', 'search'));
    }

    public function showAjouterClient()
    {
        $villes = DB::select("SELECT id, nom FROM villes WHERE statut = 'active' ORDER BY nom");
        return view('admin.clients.ajouter', compact('villes'));
    }

    public function ajouterClient(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string',
            'password' => 'required|min:10',
            'type_client' => 'required|in:particulier,entreprise',
            'raison_sociale' => 'nullable|string',
            'adresse' => 'nullable|string',
            'ville_id' => 'required|exists:villes,id',
            'code_postal' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $userId = DB::table('users')->insertGetId([
                'name' => $request->name,
                'email' => strtolower($request->email),
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'role' => 'client',
                'is_active' => 1,
                'created_at' => now(),
            ]);

            DB::table('clients')->insert([
                'user_id' => $userId,
                'type_client' => $request->type_client,
                'raison_sociale' => $request->raison_sociale ?: null,
                'adresse' => $request->adresse,
                'ville_id' => $request->ville_id,
                'code_postal' => $request->code_postal,
                'created_at' => now(),
            ]);

            DB::commit();
            return back()->with('success', 'Client ajouté avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de l\'ajout du client.');
        }
    }

    public function changerStatutClient(Request $request)
    {
        $clientId = $request->input('client_id');
        $newStatus = (int)$request->input('new_status');

        DB::table('users')
            ->join('clients', 'clients.user_id', '=', 'users.id')
            ->where('clients.id', $clientId)
            ->where('users.role', 'client')
            ->update(['users.is_active' => $newStatus]);

        return back()->with('success', 'Statut du client mis à jour.');
    }

    // --- EMPLOYÉS ---
    public function employes(Request $request)
    {
        $search = trim($request->get('search', ''));

        $sql = "
            SELECT e.id, u.name, u.email, u.phone, e.matricule, e.poste,
                   e.date_embauche, e.statut, u.is_active, a.nom AS agence, v.nom AS ville
            FROM employes e
            INNER JOIN users u ON e.user_id = u.id
            LEFT JOIN agences a ON e.agence_id = a.id
            LEFT JOIN villes v ON a.ville_id = v.id
            WHERE u.role = 'employe'
        ";

        if ($search !== '') {
            $sql .= " AND (u.name LIKE ? OR u.email LIKE ? OR e.matricule LIKE ? OR e.poste LIKE ? OR a.nom LIKE ? OR v.nom LIKE ?)";
        }

        $sql .= " ORDER BY e.id DESC";

        if ($search !== '') {
            $term = '%' . $search . '%';
            $employes = DB::select($sql, [$term, $term, $term, $term, $term, $term]);
        } else {
            $employes = DB::select($sql);
        }

        return view('admin.employes.index', compact('employes', 'search'));
    }

    public function showAjouterEmploye()
    {
        $agences = DB::select("SELECT id, nom FROM agences WHERE statut = 'active' ORDER BY nom");
        return view('admin.employes.ajouter', compact('agences'));
    }

    public function ajouterEmploye(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:10',
            'matricule' => 'required|string',
            'poste' => 'required|string',
            'agence_id' => 'required|exists:agences,id',
        ]);

        DB::beginTransaction();
        try {
            $userId = DB::table('users')->insertGetId([
                'name' => $request->name,
                'email' => strtolower($request->email),
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'role' => 'employe',
                'is_active' => 1,
                'created_at' => now(),
            ]);

            DB::table('employes')->insert([
                'user_id' => $userId,
                'agence_id' => $request->agence_id,
                'matricule' => $request->matricule,
                'poste' => $request->poste,
                'date_embauche' => $request->date_embauche ?: null,
                'statut' => 'actif',
                'created_at' => now(),
            ]);

            DB::commit();
            return redirect('/admin/employes/ajouter')->with('success', 'Employé ajouté avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la création de l\'employé.');
        }
    }

    // --- LIVREURS ---
    public function livreurs(Request $request)
    {
        $search = trim($request->get('search', ''));

        $sql = "
            SELECT l.id, u.name, u.email, u.phone, l.matricule, l.type_livreur,
                   l.type_vehicule, l.immatriculation, l.statut, u.is_active,
                   a.nom AS agence, v.nom AS ville
            FROM livreurs l
            INNER JOIN users u ON l.user_id = u.id
            LEFT JOIN agences a ON l.agence_id = a.id
            LEFT JOIN villes v ON a.ville_id = v.id
            WHERE u.role = 'livreur'
        ";

        if ($search !== '') {
            $sql .= " AND (u.name LIKE ? OR u.email LIKE ? OR l.matricule LIKE ? OR l.type_livreur LIKE ? OR a.nom LIKE ? OR v.nom LIKE ?)";
        }

        $sql .= " ORDER BY l.id DESC";

        if ($search !== '') {
            $term = '%' . $search . '%';
            $livreurs = DB::select($sql, [$term, $term, $term, $term, $term, $term]);
        } else {
            $livreurs = DB::select($sql);
        }

        return view('admin.livreurs.index', compact('livreurs', 'search'));
    }

    public function showAjouterLivreur()
    {
        $agences = DB::select("SELECT id, nom FROM agences WHERE statut = 'active' ORDER BY nom");
        return view('admin.livreurs.ajouter', compact('agences'));
    }

    public function ajouterLivreur(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string',
            'password' => 'required|min:10',
            'matricule' => 'required|string',
            'type_livreur' => 'required|in:ramasseur,distributeur',
            'agence_id' => 'required|exists:agences,id',
        ]);

        DB::beginTransaction();
        try {
            $userId = DB::table('users')->insertGetId([
                'name' => $request->name,
                'email' => strtolower($request->email),
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'role' => 'livreur',
                'is_active' => 1,
                'created_at' => now(),
            ]);

            DB::table('livreurs')->insert([
                'user_id' => $userId,
                'agence_id' => $request->agence_id,
                'matricule' => $request->matricule,
                'type_livreur' => $request->type_livreur,
                'numero_permis' => $request->numero_permis ?: null,
                'type_vehicule' => $request->type_vehicule ?: null,
                'immatriculation' => $request->immatriculation ?: null,
                'statut' => 'actif',
                'created_at' => now(),
            ]);

            DB::commit();
            return redirect('/admin/livreurs/ajouter')->with('success', 'Livreur ajouté avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la création du livreur.');
        }
    }

    public function changerStatutLivreur(Request $request)
    {
        $id = $request->input('livreur_id');
        $active = (int)$request->input('new_status');
        $statut = $active === 1 ? 'actif' : 'inactif';

        DB::table('users')
            ->join('livreurs', 'livreurs.user_id', '=', 'users.id')
            ->where('livreurs.id', $id)
            ->where('users.role', 'livreur')
            ->update(['users.is_active' => $active, 'livreurs.statut' => $statut]);

        return back()->with('success', 'Statut du livreur mis à jour.');
    }

    // --- LIVRAISONS ---
    public function livraisons(Request $request)
    {
        $search = trim($request->get('search', ''));

        $sql = "
            SELECT l.id, l.tracking_number, u.name AS client, l.recipient_name, l.recipient_phone,
                   vd.nom AS ville_depart, va.nom AS ville_arrivee, l.weight,
                   l.shipping_cost, l.cod_amount, l.status, a.nom AS agence
            FROM livraisons l
            INNER JOIN clients c ON l.client_id = c.id
            INNER JOIN users u ON c.user_id = u.id
            LEFT JOIN villes vd ON l.sender_city_id = vd.id
            LEFT JOIN villes va ON l.delivery_city_id = va.id
            LEFT JOIN agences a ON l.current_agence_id = a.id
        ";

        if ($search !== '') {
            $sql .= " WHERE (l.tracking_number LIKE ? OR u.name LIKE ? OR l.recipient_name LIKE ? OR l.recipient_phone LIKE ? OR vd.nom LIKE ? OR va.nom LIKE ?)";
        }

        $sql .= " ORDER BY l.id DESC";

        if ($search !== '') {
            $term = '%' . $search . '%';
            $livraisons = DB::select($sql, [$term, $term, $term, $term, $term, $term]);
        } else {
            $livraisons = DB::select($sql);
        }

        return view('admin.livraisons.index', compact('livraisons', 'search'));
    }

    // --- TARIFS ---
    public function tarifs()
    {
        $villes = DB::select("SELECT id, nom FROM villes WHERE statut = 'active' ORDER BY nom");
        $tarifs = DB::select("
            SELECT t.id, vd.nom AS depart, va.nom AS arrivee,
                   t.poids_min, t.poids_max, t.prix_base,
                   t.prix_kg_supplementaire, t.type_service, t.statut
            FROM tarifs t
            INNER JOIN villes vd ON t.ville_depart_id = vd.id
            INNER JOIN villes va ON t.ville_arrivee_id = va.id
            ORDER BY t.id DESC
        ");

        return view('admin.tarifs', compact('villes', 'tarifs'));
    }

    public function ajouterTarif(Request $request)
    {
        $request->validate([
            'ville_depart_id' => 'required|exists:villes,id',
            'ville_arrivee_id' => 'required|exists:villes,id',
            'poids_min' => 'required|numeric|min:0',
            'poids_max' => 'required|numeric|gt:poids_min',
            'prix_base' => 'required|numeric|min:0',
            'prix_kg_supplementaire' => 'required|numeric|min:0',
            'type_service' => 'required|in:standard,express',
        ]);

        DB::table('tarifs')->insert([
            'ville_depart_id' => $request->ville_depart_id,
            'ville_arrivee_id' => $request->ville_arrivee_id,
            'poids_min' => $request->poids_min,
            'poids_max' => $request->poids_max,
            'prix_base' => $request->prix_base,
            'prix_kg_supplementaire' => $request->prix_kg_supplementaire,
            'type_service' => $request->type_service,
            'statut' => 'actif',
            'created_at' => now(),
        ]);

        return back()->with('success', 'Tarif ajouté avec succès !');
    }

    // --- PAIEMENTS ---
    public function paiements()
    {
        $livraisons = DB::select("SELECT id, tracking_number, shipping_cost, cod_amount FROM livraisons ORDER BY id DESC");

        $payments = DB::select("
            SELECT p.id, p.livraison_id, p.nature, p.mode_paiement, p.payeur,
                   p.montant, p.statut, p.reference_transaction, p.paid_at, p.created_at,
                   l.tracking_number, u.name AS encaisseur
            FROM paiements p
            INNER JOIN livraisons l ON l.id = p.livraison_id
            LEFT JOIN users u ON u.id = p.encaisse_par_user_id
            ORDER BY p.id DESC
        ");

        $totalPaid = 0;
        $totalPending = 0;
        foreach ($payments as $p) {
            if ($p->statut === 'paye') $totalPaid += (float)$p->montant;
            if ($p->statut === 'en_attente') $totalPending += (float)$p->montant;
        }

        return view('admin.paiements', compact('livraisons', 'payments', 'totalPaid', 'totalPending'));
    }

    public function creerPaiement(Request $request)
    {
        $request->validate([
            'livraison_id' => 'required|exists:livraisons,id',
            'nature' => 'required|in:frais_livraison,cod',
            'mode_paiement' => 'required|in:especes,en_ligne',
            'payeur' => 'required|in:expediteur,destinataire,autre',
        ]);

        $livraison = DB::table('livraisons')->where('id', $request->livraison_id)->first();
        if (!$livraison) return back()->with('error', 'Livraison introuvable.');

        $amount = $request->nature === 'frais_livraison' ? (float)$livraison->shipping_cost : (float)$livraison->cod_amount;
        if ($amount <= 0) return back()->with('error', 'Le montant est nul ou invalide.');

        $payeur = $request->nature === 'cod' ? 'destinataire' : $request->payeur;

        DB::table('paiements')->insert([
            'livraison_id' => $request->livraison_id,
            'nature' => $request->nature,
            'mode_paiement' => $request->mode_paiement,
            'payeur' => $payeur,
            'montant' => $amount,
            'statut' => 'en_attente',
            'created_at' => now(),
        ]);

        return redirect('/admin/paiements')->with('success', 'Paiement enregistré avec succès !');
    }

    public function confirmerPaiement(Request $request)
    {
        $paymentId = $request->input('payment_id');
        $adminId = Auth::id();

        DB::table('paiements')
            ->where('id', $paymentId)
            ->where('statut', 'en_attente')
            ->where('mode_paiement', 'especes')
            ->update([
                'statut' => 'paye',
                'encaisse_par_user_id' => $adminId,
                'paid_at' => now(),
            ]);

        return redirect('/admin/paiements')->with('success', 'Paiement confirmé.');
    }

    // --- RÉCLAMATIONS ---
    public function reclamations()
    {
        $employeeList = DB::select("
            SELECT u.id, u.name
            FROM users u
            INNER JOIN employes e ON e.user_id = u.id
            WHERE u.role = 'employe' AND u.is_active = 1 AND e.statut = 'actif'
            ORDER BY u.name
        ");

        $items = DB::select("
            SELECT r.id, r.type_reclamation, r.sujet, r.description, r.statut, r.resolution,
                   r.created_at, r.user_id, r.assigned_to_user_id,
                   l.tracking_number, u.name AS client, u.email AS email_client,
                   assigned.name AS employe
            FROM reclamations r
            INNER JOIN livraisons l ON l.id = r.livraison_id
            INNER JOIN users u ON u.id = r.user_id
            LEFT JOIN users assigned ON assigned.id = r.assigned_to_user_id
            ORDER BY r.id DESC
        ");

        $nouvelle = 0; $enCours = 0; $resolue = 0;
        foreach ($items as $r) {
            if ($r->statut === 'nouvelle') $nouvelle++;
            if ($r->statut === 'en_cours') $enCours++;
            if ($r->statut === 'resolue') $resolue++;
        }

        return view('admin.reclamations', compact('items', 'employeeList', 'nouvelle', 'enCours', 'resolue'));
    }

    public function updateReclamation(Request $request)
    {
        $request->validate([
            'reclamation_id' => 'required|integer',
            'statut' => 'required|in:nouvelle,en_cours,resolue,fermee',
            'resolution' => 'nullable|string',
            'assigned_to_user_id' => 'nullable|integer',
        ]);

        DB::table('reclamations')
            ->where('id', $request->reclamation_id)
            ->update([
                'assigned_to_user_id' => $request->assigned_to_user_id ?: null,
                'statut' => $request->statut,
                'resolution' => $request->resolution,
                'updated_at' => now(),
            ]);

        return redirect('/admin/reclamations')->with('success', 'Réclamation mise à jour.');
    }

    // --- MISSIONS DES LIVREURS ---
    public function missions()
    {
        $missions = DB::select("
            SELECT
                af.id,
                af.type_mission,
                af.statut,
                af.assigned_at,
                af.started_at,
                af.completed_at,
                af.commentaire,
                l.tracking_number,
                l.status AS colis_status,
                u.name AS livreur_name,
                lv.type_livreur,
                ag.nom AS agence
            FROM affectations af
            INNER JOIN livraisons l ON l.id = af.livraison_id
            INNER JOIN livreurs lv ON lv.id = af.livreur_id
            INNER JOIN users u ON u.id = lv.user_id
            LEFT JOIN agences ag ON ag.id = lv.agence_id
            ORDER BY af.id DESC
        ");

        return view('admin.missions', compact('missions'));
    }
       public function affectations()
    {
        // Colis à affecter : 
        // 1. Ceux qui sont créés/à ramasser et n'ont pas encore de mission de ramassage
        // 2. Ceux qui sont ramassés et n'ont pas encore de mission de distribution
        // 3. Ceux qui sont à l'agence d'arrivée et n'ont pas encore de mission de distribution
        $colis = DB::select("
            SELECT l.id, l.tracking_number, l.recipient_name, l.delivery_address,
                   vd.nom AS ville_depart, va.nom AS ville_arrivee,
                   l.status, l.created_at
            FROM livraisons l
            LEFT JOIN villes vd ON vd.id = l.sender_city_id
            LEFT JOIN villes va ON va.id = l.delivery_city_id
            WHERE
                (l.status IN ('cree', 'a_ramasser') AND NOT EXISTS (
                    SELECT 1 FROM affectations a WHERE a.livraison_id = l.id AND a.type_mission = 'ramassage'
                ))
                OR
                (l.status IN ('ramasse', 'recu_agence_depart', 'en_transit', 'recu_agence_arrivee') AND NOT EXISTS (
                    SELECT 1 FROM affectations a WHERE a.livraison_id = l.id AND a.type_mission = 'distribution'
                ))
            ORDER BY l.id DESC
        ");

        $livreurs = DB::select("
            SELECT l.id, u.name, l.type_livreur, a.nom AS agence
            FROM livreurs l
            INNER JOIN users u ON u.id = l.user_id
            LEFT JOIN agences a ON a.id = l.agence_id
            WHERE l.statut = 'actif' AND u.is_active = 1
            ORDER BY u.name
        ");

        return view('admin.affectations', compact('colis', 'livreurs'));
    }

        public function affecter(Request $request)
    {
        $request->validate([
            'livraison_id' => 'required|exists:livraisons,id',
            'livreur_id' => 'required|exists:livreurs,id',
            'type_mission' => 'required|in:ramassage,distribution',
        ]);

        DB::beginTransaction();
        try {
            DB::table('affectations')->insert([
                'livraison_id' => $request->livraison_id,
                'livreur_id' => $request->livreur_id,
                'assigned_by_user_id' => Auth::id(),
                'type_mission' => $request->type_mission,
                'statut' => 'en_attente',
                'assigned_at' => now(),
                'created_at' => now(),
            ]);

            // Mettre à jour le statut du colis
            if ($request->type_mission === 'ramassage') {
                DB::table('livraisons')->where('id', $request->livraison_id)->update(['status' => 'a_ramasser']);
            } else {
                DB::table('livraisons')->where('id', $request->livraison_id)->update(['status' => 'en_cours_livraison']);
            }

            DB::commit();
            return redirect('/admin/affectations')->with('success', 'Mission affectée avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de l\'affectation.');
        }
    }
}