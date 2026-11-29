<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    public function index()
    {
        // On récupère l'utilisateur connecté
        $user = Auth::user();
        
        // On récupère tous les colis de cet utilisateur (grâce à la relation qu'on a créée)
        $mesColis = $user->colis; 

        // On envoie les données à la vue
        return view('client.dashboard', ['mesColis' => $mesColis]);
    }
        public function create()
    {
        return view('client.creer_colis');
    }

    public function store(Request $request)
    {
        // 1. Validation des données
        $request->validate([
            'nom_expediteur' => 'required|string',
            'adresse_destination' => 'required|string',
            'numero_suivi' => 'required|string|unique:colis',
        ]);

        // 2. Création du colis lié à l'utilisateur connecté
        Auth::user()->colis()->create([
            'nom_expediteur' => $request->nom_expediteur,
            'adresse_destination' => $request->adresse_destination,
            'numero_suivi' => $request->numero_suivi,
            'statut' => 'En attente', // Le statut par défaut
        ]);

        // 3. Redirection vers le tableau de bord avec un message de succès
        return redirect('/client/dashboard')->with('success', 'Colis créé avec succès !');
    }
}