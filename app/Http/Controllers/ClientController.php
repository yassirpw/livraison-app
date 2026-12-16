<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    private function getClientProfile()
    {
        $userId = Auth::id();
        $client = DB::selectOne("
            SELECT c.id, u.name, u.phone, c.adresse, c.ville_id
            FROM clients c
            INNER JOIN users u ON u.id = c.user_id
            WHERE c.user_id = ? AND u.role = 'client' AND u.is_active = 1
            LIMIT 1
        ", [$userId]);

        if (!$client) {
            Auth::logout();
            abort(403, 'Profil client introuvable ou compte désactivé.');
        }
        return $client;
    }

    // --- DASHBOARD CLIENT ---
    public function index()
    {
        $client = $this->getClientProfile();
        $clientId = $client->id;

        $stats = DB::selectOne("
            SELECT
                COUNT(*) AS total,
                COALESCE(SUM(status = 'livre'), 0) AS livres,
                COALESCE(SUM(status IN ('ramasse', 'recu_agence_depart', 'en_transit', 'recu_agence_arrivee', 'en_cours_livraison')), 0) AS en_cours,
                COALESCE(SUM(status IN ('cree', 'a_ramasser')), 0) AS en_attente,
                COALESCE(SUM(status IN ('retour_en_agence', 'retour_expediteur')), 0) AS retournes,
                COALESCE(SUM(status = 'echec_livraison'), 0) AS echecs,
                COALESCE(SUM(status = 'annule'), 0) AS annules
            FROM livraisons WHERE client_id = ?
        ", [$clientId]);

        $total = (int)$stats->total;
        $livres = (int)$stats->livres;
        $enCours = (int)$stats->en_cours;
        $enAttente = (int)$stats->en_attente;
        $retournes = (int)$stats->retournes;
        $echecs = (int)$stats->echecs;
        $annules = (int)$stats->annules;

        $tauxLivraison = $total > 0 ? ($livres / $total) * 100 : 0;
        $tauxRetour = $total > 0 ? ($retournes / $total) * 100 : 0;

        $fin = DB::selectOne("
            SELECT COALESCE(SUM(shipping_cost), 0) AS frais_factures,
                   COALESCE(SUM(cod_amount), 0) AS cod_prevu
            FROM livraisons WHERE client_id = ?
        ", [$clientId]);
        $fraisFactures = (float)$fin->frais_factures;
        $codPrevu = (float)$fin->cod_prevu;

        $paiements = DB::selectOne("
            SELECT
                COALESCE(SUM(CASE WHEN p.nature = 'frais_livraison' AND p.statut = 'paye' THEN p.montant ELSE 0 END), 0) AS frais_payes,
                COALESCE(SUM(CASE WHEN p.nature = 'frais_livraison' AND p.statut = 'en_attente' THEN p.montant ELSE 0 END), 0) AS frais_attente
            FROM paiements p
            INNER JOIN livraisons l ON l.id = p.livraison_id
            WHERE l.client_id = ?
        ", [$clientId]);
        $fraisPayes = (float)$paiements->frais_payes;
        $fraisEnAttente = (float)$paiements->frais_attente;

        // Graphiques
        $statusRows = DB::select("SELECT status, COUNT(*) AS total FROM livraisons WHERE client_id = ? GROUP BY status ORDER BY total DESC", [$clientId]);
        $labelsMap = ['cree'=>'Commande créée','a_ramasser'=>'À ramasser','ramasse'=>'Ramassé','recu_agence_depart'=>'Reçu agence départ','en_transit'=>'En transit','recu_agence_arrivee'=>'Reçu agence arrivée','en_cours_livraison'=>'En cours livraison','livre'=>'Livré','echec_livraison'=>'Échec livraison','retour_en_agence'=>'Retour agence','retour_expediteur'=>'Retour expéditeur','annule'=>'Annulé'];
        $colorsMap = ['cree'=>'#94a3b8','a_ramasser'=>'#d99a27','ramasse'=>'#647cc5','recu_agence_depart'=>'#5478b8','en_transit'=>'#7165c7','recu_agence_arrivee'=>'#3197a5','en_cours_livraison'=>'#168f82','livre'=>'#15966f','echec_livraison'=>'#dc6b59','retour_en_agence'=>'#d65d67','retour_expediteur'=>'#c84e5c','annule'=>'#7c8798'];

        $statusLabels = []; $statusValues = []; $statusColors = [];
        foreach ($statusRows as $row) {
            $statusLabels[] = $labelsMap[$row->status] ?? $row->status;
            $statusValues[] = (int)$row->total;
            $statusColors[] = $colorsMap[$row->status] ?? '#64748b';
        }
        $hasStatusData = count($statusLabels) > 0;

        // 12 mois
        $firstMonth = (new \DateTimeImmutable('first day of this month'))->modify('-11 months');
        $monthNames = ['Jan','Fév','Mar','Avr','Mai','Jun','Jul','Aoû','Sep','Oct','Nov','Déc'];
        $monthLabels = []; $monthlyShipments = []; $monthlyDelivered = []; $monthlyPaidFees = [];
        for ($i = 0; $i < 12; $i++) {
            $month = $firstMonth->modify("+$i months");
            $key = $month->format('Y-m');
            $monthLabels[] = $monthNames[(int)$month->format('n') - 1] . ' ' . $month->format('y');
            $monthlyShipments[$key] = 0; $monthlyDelivered[$key] = 0; $monthlyPaidFees[$key] = 0;
        }
        $firstMonthSql = $firstMonth->format('Y-m-d');

        $shipRows = DB::select("SELECT DATE_FORMAT(created_at, '%Y-%m') AS month_key, COUNT(*) AS total, COALESCE(SUM(status = 'livre'), 0) AS delivered FROM livraisons WHERE client_id = ? AND created_at >= ? GROUP BY DATE_FORMAT(created_at, '%Y-%m') ORDER BY month_key", [$clientId, $firstMonthSql]);
        foreach ($shipRows as $row) {
            if (array_key_exists($row->month_key, $monthlyShipments)) {
                $monthlyShipments[$row->month_key] = (int)$row->total;
                $monthlyDelivered[$row->month_key] = (int)$row->delivered;
            }
        }

        $payRows = DB::select("SELECT DATE_FORMAT(COALESCE(p.paid_at, p.created_at), '%Y-%m') AS month_key, COALESCE(SUM(p.montant), 0) AS total FROM paiements p INNER JOIN livraisons l ON l.id = p.livraison_id WHERE l.client_id = ? AND p.nature = 'frais_livraison' AND p.statut = 'paye' AND COALESCE(p.paid_at, p.created_at) >= ? GROUP BY DATE_FORMAT(COALESCE(p.paid_at, p.created_at), '%Y-%m') ORDER BY month_key", [$clientId, $firstMonthSql]);
        foreach ($payRows as $row) {
            if (array_key_exists($row->month_key, $monthlyPaidFees)) {
                $monthlyPaidFees[$row->month_key] = (float)$row->total;
            }
        }

        $deliveries = DB::select("
            SELECT l.tracking_number, l.recipient_name, l.weight, l.shipping_cost, l.status, l.created_at, v.nom AS destination
            FROM livraisons l LEFT JOIN villes v ON l.delivery_city_id = v.id
            WHERE l.client_id = ? ORDER BY l.id DESC LIMIT 8
        ", [$clientId]);

        return view('client.dashboard', compact(
            'client', 'total', 'livres', 'enCours', 'enAttente', 'retournes', 'echecs', 'annules',
            'tauxLivraison', 'tauxRetour', 'fraisFactures', 'codPrevu', 'fraisPayes', 'fraisEnAttente',
            'statusLabels', 'statusValues', 'statusColors', 'hasStatusData',
            'monthLabels', 'monthlyShipments', 'monthlyDelivered', 'monthlyPaidFees', 'deliveries'
        ));
    }

    // --- NOUVELLE LIVRAISON ---
    public function create()
    {
        $client = $this->getClientProfile();
        $villes = DB::select("SELECT id, nom FROM villes WHERE statut = 'active' ORDER BY nom");

        $successInfo = null;
        if (request()->has('success') && request()->has('tracking')) {
            $tracking = trim(request()->get('tracking'));
            $successInfo = DB::selectOne("SELECT tracking_number, shipping_cost, weight FROM livraisons WHERE tracking_number = ? AND client_id = ? LIMIT 1", [$tracking, $client->id]);
        }

        return view('client.nouvelle-livraison', compact('client', 'villes', 'successInfo'));
    }

    public function store(Request $request)
    {
        $client = $this->getClientProfile();
        $userId = Auth::id();

        $request->validate([
            'sender_name' => 'required|string',
            'sender_phone' => 'required|string',
            'sender_address' => 'required|string',
            'sender_city_id' => 'required|integer|exists:villes,id',
            'recipient_name' => 'required|string',
            'recipient_phone' => 'required|string',
            'delivery_address' => 'required|string',
            'delivery_city_id' => 'required|integer|exists:villes,id',
            'weight' => 'required|numeric|min:0.01',
            'cod_amount' => 'nullable|numeric|min:0',
            'type_service' => 'required|in:standard,express',
        ]);

        $weight = (float)$request->weight;
        $codAmount = (float)($request->cod_amount ?? 0);
        $service = $request->type_service;

        // Trouver agences actives
        $depAgence = DB::selectOne("SELECT id FROM agences WHERE ville_id = ? AND statut = 'active' ORDER BY id LIMIT 1", [$request->sender_city_id]);
        $arrAgence = DB::selectOne("SELECT id FROM agences WHERE ville_id = ? AND statut = 'active' ORDER BY id LIMIT 1", [$request->delivery_city_id]);

        if (!$depAgence || !$arrAgence) {
            return back()->withInput()->withErrors(['error' => 'Aucune agence active dans une des villes sélectionnées.']);
        }

        // Trouver tarif
        $tarif = DB::selectOne("
            SELECT id, prix_base, prix_kg_supplementaire
            FROM tarifs
            WHERE ville_depart_id = ? AND ville_arrivee_id = ?
              AND type_service = ? AND statut = 'actif'
              AND poids_min <= ? AND poids_max >= ?
            ORDER BY poids_min DESC LIMIT 1
        ", [$request->sender_city_id, $request->delivery_city_id, $service, $weight, $weight]);

        if (!$tarif) {
            return back()->withInput()->withErrors(['error' => 'Aucun tarif disponible pour ce trajet, ce poids et ce service.']);
        }

        $kgSup = max(0, (int)ceil($weight - 1));
        $shippingCost = round((float)$tarif->prix_base + ($kgSup * (float)$tarif->prix_kg_supplementaire), 2);

        $trackingNumber = 'NX' . date('Ymd') . strtoupper(bin2hex(random_bytes(4)));

        DB::beginTransaction();
        try {
            $deliveryId = DB::table('livraisons')->insertGetId([
                'tracking_number' => $trackingNumber,
                'client_id' => $client->id,
                'created_by_user_id' => $userId,
                'agence_depart_id' => $depAgence->id,
                'agence_arrivee_id' => $arrAgence->id,
                'current_agence_id' => null,
                'sender_name' => $request->sender_name,
                'sender_phone' => $request->sender_phone,
                'sender_address' => $request->sender_address,
                'sender_city_id' => $request->sender_city_id,
                'recipient_name' => $request->recipient_name,
                'recipient_phone' => $request->recipient_phone,
                'delivery_address' => $request->delivery_address,
                'delivery_city_id' => $request->delivery_city_id,
                'description' => $request->description,
                'weight' => $weight,
                'shipping_cost' => $shippingCost,
                'cod_amount' => $codAmount,
                'status' => 'cree',
                'created_at' => now(),
            ]);

            DB::table('historique_statuts')->insert([
                'livraison_id' => $deliveryId,
                'user_id' => $userId,
                'ancien_statut' => null,
                'nouveau_statut' => 'cree',
                'commentaire' => 'Commande créée par le client.',
                'created_at' => now(),
            ]);

            DB::table('notifications')->insert([
                'user_id' => $userId,
                'titre' => 'Nouvelle livraison créée',
                'message' => "Votre colis $trackingNumber a été enregistré avec succès.",
                'type' => 'livraison',
                'created_at' => now(),
            ]);

            $admins = DB::select("SELECT id FROM users WHERE role = 'admin' AND is_active = 1");
            foreach ($admins as $ad) {
                DB::table('notifications')->insert([
                    'user_id' => $ad->id,
                    'titre' => 'Nouvelle livraison NEXA',
                    'message' => "Une nouvelle livraison a été créée : $trackingNumber",
                    'type' => 'commande',
                    'created_at' => now(),
                ]);
            }

            DB::commit();
            return redirect('/client/nouvelle-livraison?success=1&tracking=' . urlencode($trackingNumber));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Erreur lors de l\'enregistrement. Vérifiez les données.']);
        }
    }

    // --- RÉCLAMATION ---
    public function reclamationCreate()
    {
        $client = $this->getClientProfile();
        $livraisons = DB::select("SELECT id, tracking_number, status FROM livraisons WHERE client_id = ? ORDER BY id DESC", [$client->id]);
        return view('client.nouvelle-reclamation', compact('client', 'livraisons'));
    }

    public function reclamationStore(Request $request)
    {
        $client = $this->getClientProfile();
        $userId = Auth::id();

        $request->validate([
            'livraison_id' => 'required|integer',
            'type_reclamation' => 'required|in:retard_livraison,colis_endommage,colis_non_recu,probleme_livreur,autre',
            'sujet' => 'required|string|max:180',
            'description' => 'required|string',
        ]);

        $livraison = DB::selectOne("SELECT id FROM livraisons WHERE id = ? AND client_id = ? LIMIT 1", [$request->livraison_id, $client->id]);
        if (!$livraison) {
            return back()->withInput()->withErrors(['error' => 'Veuillez choisir une livraison qui vous appartient.']);
        }

        DB::table('reclamations')->insert([
            'livraison_id' => $request->livraison_id,
            'user_id' => $userId,
            'type_reclamation' => $request->type_reclamation,
            'sujet' => $request->sujet,
            'description' => $request->description,
            'statut' => 'nouvelle',
            'created_at' => now(),
        ]);

        return redirect('/client/nouvelle-reclamation?success=1')->with('success', 'Votre réclamation a été envoyée avec succès !');
    }
}