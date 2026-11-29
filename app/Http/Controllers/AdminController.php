<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Colis; // On aura besoin de ça plus tard

class AdminController extends Controller
{
    // Afficher le formulaire de connexion employeur
    public function showLogin()
    {
        return view('admin.connexion');
    }

    // Traiter la connexion employeur
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Vérifier si c'est bien un admin
            if (Auth::user()->role === 'admin') {
                return redirect('/admin/dashboard');
            }
            
            // Si c'est un client qui essaie de se connecter ici, on le déconnecte
            Auth::logout();
            return back()->withErrors(['email' => 'Vous n\'avez pas les droits d\'administration.']);
        }

        return back()->withErrors(['email' => 'Les identifiants ne correspondent pas.']);
    }

    // Afficher le tableau de bord admin
       public function dashboard()
    {
        $tousLesColis = \App\Models\Colis::all(); 
        return view('admin.dashboard', ['tousLesColis' => $tousLesColis]);
    }
}