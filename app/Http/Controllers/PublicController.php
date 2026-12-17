<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PublicController extends Controller
{
    public function accueil()
    {
        return view('accueil');
    }

    public function inscription()
    {
        return view('inscription');
    }

    public function connexion()
    {
        return view('connexion');
    }

    // --- INSCRIPTION ---
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'password' => 'required|string|min:10|confirmed',
            'adresse' => 'nullable|string|max:255',
            'ville_id' => 'nullable|exists:villes,id',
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
                'type_client' => 'particulier',
                'adresse' => $request->adresse,
                'ville_id' => $request->ville_id ?: null,
                'created_at' => now(),
            ]);

            DB::commit();

            $user = \App\Models\User::find($userId);
            Auth::login($user);

            return redirect('/client/dashboard')->with('success', 'Compte créé avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Erreur lors de l\'inscription.']);
        }
    }

    // --- CONNEXION CLIENT ---
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'client') {
                return redirect('/client/dashboard');
            }

            Auth::logout();
            return back()->withErrors(['email' => 'Vous n\'avez pas les droits client.']);
        }

        return back()->withErrors(['email' => 'Les identifiants ne correspondent pas.']);
    }

    // --- DÉCONNEXION ---
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Vous êtes déconnecté.');
    }

    // --- SUIVI PUBLIC ---
    public function suivi(Request $request)
    {
        $numero = trim($request->input('numero', ''));
        $colis = null;

        if ($numero !== '') {
            $colis = DB::selectOne("
                SELECT l.tracking_number, l.status, l.recipient_name, l.delivery_address,
                       l.weight, l.shipping_cost, l.created_at,
                       vd.nom AS ville_depart, va.nom AS ville_arrivee
                FROM livraisons l
                LEFT JOIN villes vd ON vd.id = l.sender_city_id
                LEFT JOIN villes va ON va.id = l.delivery_city_id
                WHERE l.tracking_number = ?
                LIMIT 1
            ", [$numero]);
        }

        return view('suivi', compact('numero', 'colis'));
    }
}