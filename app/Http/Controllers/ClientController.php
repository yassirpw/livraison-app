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
}