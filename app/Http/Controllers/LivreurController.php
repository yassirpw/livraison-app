<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LivreurController extends Controller
{
    public function showLogin()
    {
        return view('livreur.connexion');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'livreur') {
                return redirect('/livreur/dashboard');
            }

            Auth::logout();
            return back()->withErrors(['email' => 'Vous n\'avez pas les droits de livreur.']);
        }

        return back()->withErrors(['email' => 'Les identifiants ne correspondent pas.']);
    }

    public function dashboard(Request $request)
    {
        $userId = Auth::id();

        $livreur = DB::selectOne("
            SELECT l.id
            FROM livreurs l
            INNER JOIN users u ON u.id = l.user_id
            WHERE l.user_id = ? AND u.role = 'livreur' AND u.is_active = 1 AND l.statut = 'actif'
            LIMIT 1
        ", [$userId]);

        if (!$livreur) {
            Auth::logout();
            abort(403, 'Compte livreur introuvable ou désactivé.');
        }

        $livreurId = $livreur->id;

        $message = '';
        $messageType = '';

        if ($request->has('result')) {
            $messages = [
                'accepted' => 'Mission acceptée avec succès !',
                'started' => 'Mission démarrée avec succès !',
                'finished' => 'Mission terminée avec succès !'
            ];
            if (isset($messages[$request->result])) {
                $message = $messages[$request->result];
                $messageType = 'success';
            }
        }

        $missions = DB::select("
            SELECT a.id, a.type_mission, a.statut, a.assigned_at,
                   l.tracking_number, l.recipient_name, l.recipient_phone,
                   l.delivery_address, l.weight, l.status,
                   vd.nom AS ville_depart, va.nom AS ville_arrivee
            FROM affectations a
            INNER JOIN livraisons l ON l.id = a.livraison_id
            LEFT JOIN villes vd ON vd.id = l.sender_city_id
            LEFT JOIN villes va ON va.id = l.delivery_city_id
            WHERE a.livreur_id = ?
            ORDER BY a.id DESC
        ", [$livreurId]);

        $total = count($missions);
        $pending = 0;
        $completed = 0;
        foreach ($missions as $m) {
            if ($m->statut === 'en_attente') $pending++;
            if ($m->statut === 'terminee') $completed++;
        }

        return view('livreur.dashboard', compact('missions', 'total', 'pending', 'completed', 'message', 'messageType'));
    }

    public function action(Request $request)
    {
        $userId = Auth::id();

        $livreur = DB::selectOne("SELECT id FROM livreurs WHERE user_id = ? LIMIT 1", [$userId]);
        if (!$livreur) abort(403);
        $livreurId = $livreur->id;

        $affectationId = (int)$request->affectation_id;
        $action = $request->action;

        if (!$affectationId || !in_array($action, ['accepter', 'demarrer', 'terminer'], true)) {
            return back()->with('error', 'Action invalide.');
        }

        $mission = DB::selectOne("
            SELECT a.livraison_id, a.type_mission, a.statut, l.status
            FROM affectations a
            INNER JOIN livraisons l ON l.id = a.livraison_id
            WHERE a.id = ? AND a.livreur_id = ?
            LIMIT 1
        ", [$affectationId, $livreurId]);

        if (!$mission) {
            return back()->with('error', 'Mission introuvable.');
        }

        DB::beginTransaction();
        try {
            if ($action === 'accepter') {
                if ($mission->statut !== 'en_attente') throw new \Exception('Cette mission ne peut pas être acceptée.');
                DB::table('affectations')->where('id', $affectationId)->where('livreur_id', $livreurId)->where('statut', 'en_attente')->update(['statut' => 'acceptee']);
                $resultCode = 'accepted';
            } elseif ($action === 'demarrer') {
                if ($mission->statut !== 'acceptee') throw new \Exception('Acceptez la mission avant de la démarrer.');
                DB::table('affectations')->where('id', $affectationId)->where('livreur_id', $livreurId)->where('statut', 'acceptee')->update(['statut' => 'en_cours', 'started_at' => now()]);
                $resultCode = 'started';
            } else {
                if ($mission->statut !== 'en_cours') throw new \Exception('La mission doit être en cours avant de la terminer.');
                $newDeliveryStatus = ($mission->type_mission === 'ramassage') ? 'ramasse' : 'livre';
                DB::table('affectations')->where('id', $affectationId)->where('livreur_id', $livreurId)->where('statut', 'en_cours')->update(['statut' => 'terminee', 'completed_at' => now()]);
                DB::table('livraisons')->where('id', $mission->livraison_id)->update(['status' => $newDeliveryStatus, 'updated_at' => now()]);
                $comment = $mission->type_mission === 'ramassage' ? 'Le livreur a terminé le ramassage.' : 'Le livreur a terminé la distribution.';
                DB::table('historique_statuts')->insert([
                    'livraison_id' => $mission->livraison_id,
                    'user_id' => $userId,
                    'ancien_statut' => $mission->status,
                    'nouveau_statut' => $newDeliveryStatus,
                    'commentaire' => $comment,
                    'created_at' => now(),
                ]);
                $resultCode = 'finished';
            }
            DB::commit();
            return redirect('/livreur/dashboard?result=' . $resultCode);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}