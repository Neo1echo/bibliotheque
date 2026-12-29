<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\AdherentController;
use App\Http\Controllers\AuteurController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\EmpruntController;
use App\Http\Controllers\EspaceController;
use App\Http\Controllers\ExemplaireController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\LivreController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ParametreController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\SanctionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Connexion : pages ouvertes à tous
Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store']);
Route::post('/logout', [AuthController::class, 'destroy']);

// Changer son mot de passe : tous les comptes
Route::middleware('role:administrateur,bibliothecaire,adherent')->group(function () {
    Route::get('/mot-de-passe', [AuthController::class, 'editPassword']);
    Route::put('/mot-de-passe', [AuthController::class, 'updatePassword']);
});

// ---------- Le personnel : administrateur et bibliothécaire ----------
Route::middleware('role:administrateur,bibliothecaire')->group(function () {
    // Accueil
    Route::get('/', [AccueilController::class, 'index']);
    Route::get('/livres/export', [AccueilController::class, 'exporter']);

    // Auteurs
    Route::get('/auteurs', [AuteurController::class, 'index']);
    Route::get('/auteurs/create', [AuteurController::class, 'create']);
    Route::post('/auteurs', [AuteurController::class, 'store']);
    Route::get('/auteurs/{id}/edit', [AuteurController::class, 'edit']);
    Route::put('/auteurs/{id}', [AuteurController::class, 'update']);
    Route::delete('/auteurs/{id}', [AuteurController::class, 'destroy']);

    // Catégories
    Route::get('/categories', [CategorieController::class, 'index']);
    Route::get('/categories/create', [CategorieController::class, 'create']);
    Route::post('/categories', [CategorieController::class, 'store']);
    Route::get('/categories/{id}/edit', [CategorieController::class, 'edit']);
    Route::put('/categories/{id}', [CategorieController::class, 'update']);
    Route::delete('/categories/{id}', [CategorieController::class, 'destroy']);

    // Adhérents
    Route::get('/adherents', [AdherentController::class, 'index']);
    Route::get('/adherents/create', [AdherentController::class, 'create']);
    Route::post('/adherents', [AdherentController::class, 'store']);
    Route::get('/adherents/{id}', [AdherentController::class, 'show']);
    Route::get('/adherents/{id}/edit', [AdherentController::class, 'edit']);
    Route::put('/adherents/{id}', [AdherentController::class, 'update']);
    Route::delete('/adherents/{id}', [AdherentController::class, 'destroy']);
    Route::post('/adherents/{id}/statut', [AdherentController::class, 'changerStatut']);
    Route::post('/adherents/{id}/mot-de-passe', [AdherentController::class, 'motDePasse']);

    // Livres
    Route::get('/livres', [LivreController::class, 'index']);
    Route::get('/livres/create', [LivreController::class, 'create']);
    Route::post('/livres', [LivreController::class, 'store']);
    Route::get('/livres/{id}/edit', [LivreController::class, 'edit']);
    Route::put('/livres/{id}', [LivreController::class, 'update']);
    Route::delete('/livres/{id}', [LivreController::class, 'destroy']);

    // Exemplaires
    Route::get('/exemplaires', [ExemplaireController::class, 'index']);
    Route::get('/exemplaires/create', [ExemplaireController::class, 'create']);
    Route::post('/exemplaires', [ExemplaireController::class, 'store']);
    Route::get('/exemplaires/{id}/edit', [ExemplaireController::class, 'edit']);
    Route::put('/exemplaires/{id}', [ExemplaireController::class, 'update']);
    Route::delete('/exemplaires/{id}', [ExemplaireController::class, 'destroy']);

    // Emprunts
    Route::get('/emprunts', [EmpruntController::class, 'index']);
    Route::get('/emprunts/create', [EmpruntController::class, 'create']);
    Route::post('/emprunts', [EmpruntController::class, 'store']);
    Route::post('/emprunts/{id}/retourner', [EmpruntController::class, 'retourner']);
    Route::post('/emprunts/{id}/prolonger', [EmpruntController::class, 'prolonger']);
    Route::post('/emprunts/{id}/perdu', [EmpruntController::class, 'perdu']);

    // Réservations
    Route::get('/reservations', [ReservationController::class, 'index']);
    Route::get('/reservations/create', [ReservationController::class, 'create']);
    Route::post('/reservations', [ReservationController::class, 'store']);
    Route::post('/reservations/{id}/monter', [ReservationController::class, 'monter']);
    Route::post('/reservations/{id}/annuler', [ReservationController::class, 'annuler']);

    // Sanctions
    Route::get('/sanctions', [SanctionController::class, 'index']);
    Route::get('/sanctions/{id}/edit', [SanctionController::class, 'edit']);
    Route::put('/sanctions/{id}', [SanctionController::class, 'lever']);

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/create', [NotificationController::class, 'create']);
    Route::post('/notifications', [NotificationController::class, 'store']);
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy']);
});

// ---------- Administrateur seulement ----------
Route::middleware('role:administrateur')->group(function () {
    // Paramètres
    Route::get('/parametres', [ParametreController::class, 'index']);
    Route::get('/parametres/{cle}/edit', [ParametreController::class, 'edit']);
    Route::put('/parametres/{cle}', [ParametreController::class, 'update']);

    // Personnel
    Route::get('/personnel', [UserController::class, 'index']);
    Route::get('/personnel/create', [UserController::class, 'create']);
    Route::post('/personnel', [UserController::class, 'store']);
    Route::post('/personnel/{id}/statut', [UserController::class, 'changerStatut']);
    Route::post('/personnel/{id}/mot-de-passe', [UserController::class, 'motDePasse']);

    // Rapports et journal
    Route::get('/rapports', [RapportController::class, 'index']);
    Route::get('/rapports/export', [RapportController::class, 'exporter']);
    Route::get('/journal', [JournalController::class, 'index']);
});

// ---------- L'espace de l'adhérent ----------
Route::middleware('role:adherent')->group(function () {
    Route::get('/espace', [EspaceController::class, 'index']);
    Route::get('/espace/catalogue', [EspaceController::class, 'catalogue']);
    Route::post('/espace/livres/{id}/reserver', [EspaceController::class, 'reserver']);
    Route::post('/espace/reservations/{id}/annuler', [EspaceController::class, 'annuler']);
    Route::post('/espace/emprunts/{id}/prolonger', [EspaceController::class, 'prolonger']);
    Route::get('/espace/historique', [EspaceController::class, 'historique']);
    Route::get('/espace/notifications', [EspaceController::class, 'notifications']);
    Route::post('/espace/notifications/lues', [EspaceController::class, 'toutLu']);
    Route::get('/espace/profil', [EspaceController::class, 'profil']);
    Route::put('/espace/profil', [EspaceController::class, 'modifierProfil']);
});
