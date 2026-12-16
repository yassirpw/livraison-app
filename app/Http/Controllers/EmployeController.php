<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EmployeController extends Controller
{
    public function dashboard(Request $request)
    {
        $userId = Auth::id();

        $employe = DB::selectOne("
            SELECT e.id, e.agence_id, a.nom AS agence_nom, v.nom AS ville_nom, u.name
            FROM employes e
            INNER JOIN users u ON u.id = e.user_id
            LEFT JOIN agences a ON a.id = e.agence_id
            LEFT JOIN villes v ON v.id = a.ville_id
            WHERE e.user_id = ? AND u.role = 'employe' AND u.is_active = 1 AND e.statut = 'actif'
            LIMIT 1
        ", [$userId]);

        if (!$employe) {
            Auth::logout();
            abort(403, 'Compte employé introuvable ou désactivé.');
        }

        $agenceId = (int)$employe->agence_id;
        if ($agenceId <= 0) abort(403, 'Aucune agence affectée.');

        $message = '';
        $messageType = '';

        if ($request->has('result')) {
            $msgs = [
                'received' => 'Colis réceptionné dans votre agence avec succès !',
                'sent' => 'Colis expédié vers l\'agence d\'arrivée avec succès !'
            ];
            if (isset($msgs[$request->result])) {
                $message = $msgs[$request->result];
                $messageType = 'success';
            }
        }

        $toReceive = (int) DB::selectOne("
            SELECT COUNT(*) AS total FROM livraisons
            WHERE current_agence_id IS NULL AND (
                (status = 'ramasse' AND agence_depart_id = ?) OR
                (status = 'en_transit' AND agence_arrivee_id = ?)
            )
        ", [$agenceId, $agenceId])->total;

        $toSend = (int) DB::selectOne("
            SELECT COUNT(*) AS total FROM livraisons
            WHERE status = 'recu_agence_depart' AND current_agence_id = ? AND agence_depart_id = ? AND agence_arrivee_id IS NOT NULL
        ", [$agenceId, $agenceId])->total;

        $currentStock = (int) DB::selectOne("
            SELECT COUNT(*) AS total FROM livraisons
            WHERE current_agence_id = ? AND status NOT IN ('livre', 'annule', 'retour_expediteur')
        ", [$agenceId])->total;

        $receivedToday = (int) DB::selectOne("
            SELECT COUNT(*) AS total FROM mouvements_agence
            WHERE type_mouvement = 'reception' AND agence_destination_id = ? AND DATE(created_at) = CURDATE()
        ", [$agenceId])->total;

        $sentToday = (int) DB::selectOne("
            SELECT COUNT(*) AS total FROM mouvements_agence
            WHERE type_mouvement = 'sortie' AND agence_source_id = ? AND DATE(created_at) = CURDATE()
        ", [$agenceId])->total;

        $movementsThisMonth = (int) DB::selectOne("
            SELECT COUNT(*) AS total FROM mouvements_agence
            WHERE (agence_source_id = ? OR agence_destination_id = ?) AND created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
        ", [$agenceId, $agenceId])->total;

        $statusRows = DB::select("
            SELECT status, COUNT(*) AS total FROM livraisons
            WHERE current_agence_id = ? AND status NOT IN ('livre', 'annule', 'retour_expediteur')
            GROUP BY status ORDER BY total DESC
        ", [$agenceId]);

        $labelsMap = ['cree'=>'Créé','a_ramasser'=>'À ramasser','ramasse'=>'Ramassé','recu_agence_depart'=>'Reçu agence départ','en_transit'=>'En transit','recu_agence_arrivee'=>'Reçu agence arrivée','en_cours_livraison'=>'En cours livraison','livre'=>'Livré','echec_livraison'=>'Échec livraison','retour_en_agence'=>'Retour agence','retour_expediteur'=>'Retour expéditeur','annule'=>'Annulé'];
        $colorsMap = ['cree'=>'#94a3b8','a_ramasser'=>'#d99a27','ramasse'=>'#647cc5','recu_agence_depart'=>'#5478b8','en_transit'=>'#7165c7','recu_agence_arrivee'=>'#3197a5','en_cours_livraison'=>'#168f82','livre'=>'#15966f','echec_livraison'=>'#dc6b59','retour_en_agence'=>'#d65d67','retour_expediteur'=>'#c84e5c','annule'=>'#7c8798'];

        $statusLabels = []; $statusValues = []; $statusColors = [];
        foreach ($statusRows as $row) {
            $statusLabels[] = $labelsMap[$row->status] ?? $row->status;
            $statusValues[] = (int)$row->total;
            $statusColors[] = $colorsMap[$row->status] ?? '#64748b';
        }
        $hasStockData = count($statusLabels) > 0;

        $dayNames = ['Dim','Lun','Mar','Mer','Jeu','Ven','Sam'];
        $today = new \DateTimeImmutable('today');
        $dayLabels = []; $dailyReceived = []; $dailySent = [];

        for ($i = 6; $i >= 0; $i--) {
            $day = $today->modify("-$i days");
            $key = $day->format('Y-m-d');
            $dayLabels[] = $dayNames[(int)$day->format('w')] . ' ' . $day->format('d/m');
            $dailyReceived[$key] = 0;
            $dailySent[$key] = 0;
        }

        $movRows = DB::select("
            SELECT DATE(created_at) AS day_key,
                   SUM(CASE WHEN type_mouvement = 'reception' AND agence_destination_id = ? THEN 1 ELSE 0 END) AS receptions,
                   SUM(CASE WHEN type_mouvement = 'sortie' AND agence_source_id = ? THEN 1 ELSE 0 END) AS sorties
            FROM mouvements_agence
            WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
              AND (
                (type_mouvement = 'reception' AND agence_destination_id = ?) OR
                (type_mouvement = 'sortie' AND agence_source_id = ?)
              )
            GROUP BY DATE(created_at) ORDER BY day_key
        ", [$agenceId, $agenceId, $agenceId, $agenceId]);

        foreach ($movRows as $row) {
            if (array_key_exists($row->day_key, $dailyReceived)) {
                $dailyReceived[$row->day_key] = (int)$row->receptions;
                $dailySent[$row->day_key] = (int)$row->sorties;
            }
        }

        $colis = DB::select("
            SELECT id, tracking_number, sender_name, recipient_name, recipient_phone,
                   delivery_address, weight, status, created_at
            FROM livraisons
            WHERE
                (status = 'ramasse' AND agence_depart_id = ? AND current_agence_id IS NULL) OR
                (status = 'recu_agence_depart' AND current_agence_id = ? AND agence_depart_id = ?) OR
                (status = 'en_transit' AND agence_arrivee_id = ? AND current_agence_id IS NULL)
            ORDER BY id DESC
        ", [$agenceId, $agenceId, $agenceId, $agenceId]);

        $recentMovements = DB::select("
            SELECT m.type_mouvement, m.created_at, m.commentaire, l.tracking_number,
                   src.nom AS source_name, dst.nom AS destination_name, u.name AS employee_name
            FROM mouvements_agence m
            INNER JOIN livraisons l ON l.id = m.livraison_id
            LEFT JOIN agences src ON src.id = m.agence_source_id
            LEFT JOIN agences dst ON dst.id = m.agence_destination_id
            LEFT JOIN users u ON u.id = m.user_id
            WHERE m.agence_source_id = ? OR m.agence_destination_id = ?
            ORDER BY m.id DESC LIMIT 8
        ", [$agenceId, $agenceId]);

        return view('employe.dashboard', compact(
            'employe', 'agenceId', 'message', 'messageType',
            'toReceive', 'toSend', 'currentStock', 'receivedToday', 'sentToday', 'movementsThisMonth',
            'statusLabels', 'statusValues', 'statusColors', 'hasStockData',
            'dayLabels', 'dailyReceived', 'dailySent', 'colis', 'recentMovements'
        ));
    }

    public function action(Request $request)
    {
        $userId = Auth::id();
        $employe = DB::selectOne("SELECT e.id, e.agence_id FROM employes e INNER JOIN users u ON u.id = e.user_id WHERE e.user_id = ? AND u.role = 'employe' AND u.is_active = 1 AND e.statut = 'actif' LIMIT 1", [$userId]);
        if (!$employe) abort(403);
        $agenceId = (int)$employe->agence_id;

        $deliveryId = (int)$request->delivery_id;
        $action = $request->action;

        if (!$deliveryId || !in_array($action, ['recevoir', 'expedier'], true)) {
            return back()->with('error', 'Action invalide.');
        }

        DB::beginTransaction();
        try {
            $livraison = DB::selectOne("SELECT status, agence_depart_id, agence_arrivee_id, current_agence_id, tracking_number FROM livraisons WHERE id = ? FOR UPDATE", [$deliveryId]);
            if (!$livraison) throw new \Exception('Colis introuvable.');

            $dep = $livraison->agence_depart_id ? (int)$livraison->agence_depart_id : null;
            $arr = $livraison->agence_arrivee_id ? (int)$livraison->agence_arrivee_id : null;
            $cur = $livraison->current_agence_id ? (int)$livraison->current_agence_id : null;

            if ($action === 'recevoir') {
                if ($livraison->status === 'ramasse' && $dep === $agenceId && $cur === null) {
                    $newStatus = 'recu_agence_depart';
                    $comment = 'Colis réceptionné à l\'agence de départ.';
                    $source = null;
                } elseif ($livraison->status === 'en_transit' && $arr === $agenceId && $cur === null) {
                    $newStatus = 'recu_agence_arrivee';
                    $comment = 'Colis réceptionné à l\'agence d\'arrivée.';
                    $source = $dep;
                } else {
                    throw new \Exception('Ce colis ne peut pas être réceptionné dans votre agence.');
                }
                $dest = $agenceId;
                DB::table('livraisons')->where('id', $deliveryId)->update(['status' => $newStatus, 'current_agence_id' => $agenceId, 'updated_at' => now()]);
                $movType = 'reception';
            } else {
                if ($livraison->status !== 'recu_agence_depart' || $cur !== $agenceId || $dep !== $agenceId || !$arr) {
                    throw new \Exception('Ce colis ne peut pas être expédié depuis votre agence.');
                }
                $newStatus = 'en_transit';
                $source = $agenceId;
                $dest = $arr;
                $comment = 'Colis expédié vers l\'agence d\'arrivée.';
                DB::table('livraisons')->where('id', $deliveryId)->update(['status' => $newStatus, 'current_agence_id' => null, 'updated_at' => now()]);
                $movType = 'sortie';
            }

            DB::table('mouvements_agence')->insert([
                'livraison_id' => $deliveryId,
                'agence_source_id' => $source,
                'agence_destination_id' => $dest,
                'user_id' => $userId,
                'type_mouvement' => $movType,
                'commentaire' => $comment,
                'created_at' => now(),
            ]);

            DB::table('historique_statuts')->insert([
                'livraison_id' => $deliveryId,
                'user_id' => $userId,
                'ancien_statut' => $livraison->status,
                'nouveau_statut' => $newStatus,
                'commentaire' => $comment,
                'created_at' => now(),
            ]);

            $clientTitle = $action === 'recevoir' ? 'Colis réceptionné en agence' : 'Colis expédié vers l\'agence d\'arrivée';
            $clientMsg = 'Votre colis ' . $livraison->tracking_number . ' : ' . $comment;
            DB::insert("INSERT INTO notifications (user_id, titre, message, type) SELECT c.user_id, ?, ?, 'livraison' FROM livraisons l INNER JOIN clients c ON c.id = l.client_id WHERE l.id = ?", [$clientTitle, $clientMsg, $deliveryId]);

            $admins = DB::select("SELECT id FROM users WHERE role = 'admin' AND is_active = 1");
            foreach ($admins as $ad) {
                DB::table('notifications')->insert([
                    'user_id' => $ad->id,
                    'titre' => 'Mouvement de colis NEXA',
                    'message' => 'Colis ' . $livraison->tracking_number . ' : ' . $comment,
                    'type' => 'agence',
                    'created_at' => now(),
                ]);
            }

            DB::commit();
            return redirect('/employe/dashboard?result=' . ($action === 'recevoir' ? 'received' : 'sent'));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}