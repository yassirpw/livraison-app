<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ClientController;

// Page d'accueil
Route::get('/', [PublicController::class, 'accueil']);

// Page d'inscription
Route::get('/inscription', [PublicController::class, 'inscription']);
Route::post('/inscription', [PublicController::class, 'store']);

// Page de connexion
Route::get('/connexion', [PublicController::class, 'connexion']);
Route::post('/connexion', [PublicController::class, 'login']); 

// Déconnexion
Route::post('/deconnexion', [PublicController::class, 'logout']);

//suivi de colis
Route::get('/suivi', [PublicController::class, 'suivi']);

// Espace Client (protégé par l'authentification)
Route::middleware('auth')->group(function () {
Route::get('/client/dashboard', [ClientController::class, 'index'])->name('client.dashboard');
});