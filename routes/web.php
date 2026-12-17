<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LivreurController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\NotificationController;

// Routes publiques
Route::get('/', [PublicController::class, 'accueil']);
Route::get('/inscription', [PublicController::class, 'inscription']);
Route::post('/inscription', [PublicController::class, 'store']);
Route::get('/connexion', [PublicController::class, 'connexion']);
Route::post('/connexion', [PublicController::class, 'login']);
Route::post('/deconnexion', [PublicController::class, 'logout']);
Route::get('/suivi', [PublicController::class, 'suivi']);

// Connexion admin (publique)
Route::get('/admin/connexion', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/connexion', [AdminController::class, 'login']);

// Connexion livreur (publique)
Route::get('/livreur/connexion', [LivreurController::class, 'showLogin'])->name('livreur.login');
Route::post('/livreur/connexion', [LivreurController::class, 'login']);

// Routes protégées (connecté)
Route::middleware('auth')->group(function () {

    // --- Espace Client ---
    Route::get('/client/dashboard', [ClientController::class, 'index'])->name('client.dashboard');
    Route::get('/client/nouvelle-livraison', [ClientController::class, 'create'])->name('client.livraison.create');
    Route::post('/client/nouvelle-livraison', [ClientController::class, 'store'])->name('client.livraison.store');
    Route::get('/client/nouvelle-reclamation', [ClientController::class, 'reclamationCreate'])->name('client.reclamation.create');
    Route::post('/client/nouvelle-reclamation', [ClientController::class, 'reclamationStore'])->name('client.reclamation.store');

    // --- Espace Admin ---
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/agences', [AdminController::class, 'agences'])->name('admin.agences');

    // CLIENTS
    Route::get('/admin/clients', [AdminController::class, 'clients'])->name('admin.clients');
    Route::get('/admin/clients/ajouter', [AdminController::class, 'showAjouterClient'])->name('admin.clients.ajouter');
    Route::post('/admin/clients/ajouter', [AdminController::class, 'ajouterClient']);
    Route::post('/admin/clients/statut', [AdminController::class, 'changerStatutClient']);

    // EMPLOYÉS
    Route::get('/admin/employes', [AdminController::class, 'employes'])->name('admin.employes');
    Route::get('/admin/employes/ajouter', [AdminController::class, 'showAjouterEmploye'])->name('admin.employes.ajouter');
    Route::post('/admin/employes/ajouter', [AdminController::class, 'ajouterEmploye']);

    // LIVREURS
    Route::get('/admin/livreurs', [AdminController::class, 'livreurs'])->name('admin.livreurs');
    Route::get('/admin/livreurs/ajouter', [AdminController::class, 'showAjouterLivreur'])->name('admin.livreurs.ajouter');
    Route::post('/admin/livreurs/ajouter', [AdminController::class, 'ajouterLivreur']);
    Route::post('/admin/livreurs/statut', [AdminController::class, 'changerStatutLivreur']);

    // LIVRAISONS
    Route::get('/admin/livraisons', [AdminController::class, 'livraisons'])->name('admin.livraisons');

    // TARIFS
    Route::get('/admin/tarifs', [AdminController::class, 'tarifs'])->name('admin.tarifs');
    Route::post('/admin/tarifs', [AdminController::class, 'ajouterTarif']);

    // PAIEMENTS
    Route::get('/admin/paiements', [AdminController::class, 'paiements'])->name('admin.paiements');
    Route::post('/admin/paiements/creer', [AdminController::class, 'creerPaiement']);
    Route::post('/admin/paiements/confirmer', [AdminController::class, 'confirmerPaiement']);

    // RÉCLAMATIONS
    Route::get('/admin/reclamations', [AdminController::class, 'reclamations'])->name('admin.reclamations');
    Route::post('/admin/reclamations', [AdminController::class, 'updateReclamation']);

    // MISSIONS
    Route::get('/admin/missions', [AdminController::class, 'missions'])->name('admin.missions');

    // --- Espace Livreur ---
    Route::get('/livreur/dashboard', [LivreurController::class, 'dashboard'])->name('livreur.dashboard');
    Route::post('/livreur/action', [LivreurController::class, 'action'])->name('livreur.action');
    Route::get('/admin/affectations', [AdminController::class, 'affectations'])->name('admin.affectations');
    Route::post('/admin/affectations', [AdminController::class, 'affecter']);

    Route::get('/employe/dashboard', [EmployeController::class, 'dashboard'])->name('employe.dashboard');
    Route::post('/employe/action', [EmployeController::class, 'action'])->name('employe.action');
   
    // Notifications
Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
Route::post('/notifications/{id}/lire', [NotificationController::class, 'markAsRead'])->name('notifications.read');
Route::post('/notifications/tout-lire', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    });