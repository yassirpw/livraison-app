<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $notifications = DB::select("
            SELECT id, titre, message, type, lu_at, created_at
            FROM notifications
            WHERE user_id = ?
            ORDER BY id DESC
        ", [$userId]);

        $nonLues = 0;
        foreach ($notifications as $n) {
            if ($n->lu_at === null) $nonLues++;
        }

        return view('notifications.index', compact('notifications', 'nonLues'));
    }

    public function markAsRead($id)
    {
        DB::table('notifications')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->whereNull('lu_at')
            ->update(['lu_at' => now()]);

        return back()->with('success', 'Notification marquée comme lue.');
    }

    public function markAllAsRead()
    {
        DB::table('notifications')
            ->where('user_id', Auth::id())
            ->whereNull('lu_at')
            ->update(['lu_at' => now()]);

        return back()->with('success', 'Toutes les notifications sont marquées comme lues.');
    }
}