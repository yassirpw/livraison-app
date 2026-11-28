<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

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

    // Méthode pour traiter l'inscription
    public function store(Request $request)
    {
        // 1. Validation des données
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);
    
        // 2. Création de l'utilisateur
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'client',
        ]);

        // 3. Connexion automatique
        Auth::login($user);

        // 4. Redirection
        return redirect('/')->with('success', 'Compte créé avec succès !');
    }

    // Méthode pour traiter la connexion 
    public function login(Request $request)
    {
        // 1. Valider les champs
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Tenter de connecter l'utilisateur
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/')->with('success', 'Vous êtes connecté !');
        }

        // 3. Si échec, retourner avec une erreur
        return back()->withErrors([
            'email' => 'Les identifiants ne correspondent pas.',
        ]);
    }

    // Méthode pour la déconnexion
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/')->with('success', 'Vous êtes déconnecté.');
    }
    
    //Méthode pour le suivi de colis
       public function suivi(Request $request)
    {
        $numero = $request->input('numero');
        
        // On cherche le colis dans la base de données grâce à son numéro de suivi
        $colis = \App\Models\Colis::where('numero_suivi', $numero)->first();

        return view('suivi', ['numero' => $numero, 'colis' => $colis]);
    }
}