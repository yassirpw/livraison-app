<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AdminController;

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

    // Espace Client
    Route::get('/client/dashboard', [ClientController::class, 'index'])->name('client.dashboard');
    Route::get('/client/colis/creer', [ClientController::class, 'create']); // Page du formulaire
    Route::post('/client/colis', [ClientController::class, 'store']);       // Traitement du formulaire
});
// Routes pour l'Employeur (Publiques)
Route::get('/admin/connexion', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/connexion', [AdminController::class, 'login']);

// Routes protégées (il faut être connecté)
Route::middleware('auth')->group(function () {
    
    // Espace Client
    Route::get('/client/dashboard', [ClientController::class, 'index'])->name('client.dashboard');
    
    // Espace Admin
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
});