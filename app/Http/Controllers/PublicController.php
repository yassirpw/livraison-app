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
    // 1. Validation
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'telephone' => 'required|string|max:20',
        'adresse' => 'required|string|max:255',
        'ville' => 'required|string|max:255',
        'cin' => 'required|string|max:20',
        'cin_photo' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Validation de l'image
        'password' => 'required|string|min:8|confirmed', // 'confirmed' vérifie password_confirmation
    ]);

    // 2. Gérer l'upload de l'image
    $photoPath = null;
    if ($request->hasFile('cin_photo')) {
        // Enregistre l'image dans le dossier storage/app/public/cin
        $photoPath = $request->file('cin_photo')->store('cin', 'public');
    }

    // 3. Créer l'utilisateur
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'telephone' => $request->telephone,
        'adresse' => $request->adresse,
        'ville' => $request->ville,
        'cin' => $request->cin,
        'cin_photo' => $photoPath,
        'password' => Hash::make($request->password),
        'role' => 'client',
    ]);

    // 4. Connexion et redirection
    Auth::login($user);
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
            // Si c'est un admin, on le redirige vers l'espace admin (plus tard)
            // Sinon, on le redirige vers l'espace client
            return redirect()->route('client.dashboard');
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