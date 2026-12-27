<?php

use App\Http\Controllers\AdherentController;
use App\Http\Controllers\AuteurController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\LivreController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ParametreController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/auteurs');
});

// ---------- Marouane ----------

// Auteur
Route::get('/auteurs', [AuteurController::class, 'index']);
Route::get('/auteurs/create', [AuteurController::class, 'create']);
Route::post('/auteurs', [AuteurController::class, 'store']);
Route::get('/auteurs/{id}/edit', [AuteurController::class, 'edit']);
Route::put('/auteurs/{id}', [AuteurController::class, 'update']);
Route::delete('/auteurs/{id}', [AuteurController::class, 'destroy']);

// Categorie
Route::get('/categories', [CategorieController::class, 'index']);
Route::get('/categories/create', [CategorieController::class, 'create']);
Route::post('/categories', [CategorieController::class, 'store']);
Route::get('/categories/{id}/edit', [CategorieController::class, 'edit']);
Route::put('/categories/{id}', [CategorieController::class, 'update']);
Route::delete('/categories/{id}', [CategorieController::class, 'destroy']);

// Adherent
Route::get('/adherents', [AdherentController::class, 'index']);
Route::get('/adherents/create', [AdherentController::class, 'create']);
Route::post('/adherents', [AdherentController::class, 'store']);
Route::get('/adherents/{id}/edit', [AdherentController::class, 'edit']);
Route::put('/adherents/{id}', [AdherentController::class, 'update']);
Route::delete('/adherents/{id}', [AdherentController::class, 'destroy']);

// ---------- Oussama : Livre, Notification, Parametre ----------

// Livre
Route::get('/livres', [LivreController::class, 'index']);
Route::get('/livres/create', [LivreController::class, 'create']);
Route::post('/livres', [LivreController::class, 'store']);
Route::get('/livres/{id}/edit', [LivreController::class, 'edit']);
Route::put('/livres/{id}', [LivreController::class, 'update']);
Route::delete('/livres/{id}', [LivreController::class, 'destroy']);

// Notification
Route::get('/notifications', [NotificationController::class, 'index']);
Route::get('/notifications/create', [NotificationController::class, 'create']);
Route::post('/notifications', [NotificationController::class, 'store']);
Route::get('/notifications/{id}/edit', [NotificationController::class, 'edit']);
Route::put('/notifications/{id}', [NotificationController::class, 'update']);
Route::delete('/notifications/{id}', [NotificationController::class, 'destroy']);

// Parametre
Route::get('/parametres', [ParametreController::class, 'index']);
Route::get('/parametres/create', [ParametreController::class, 'create']);
Route::post('/parametres', [ParametreController::class, 'store']);
Route::get('/parametres/{id}/edit', [ParametreController::class, 'edit']);
Route::put('/parametres/{id}', [ParametreController::class, 'update']);
Route::delete('/parametres/{id}', [ParametreController::class, 'destroy']);

// ---------- El Bouhali : Exemplaire, Emprunt, JournalActivite ----------

// ---------- Ben Moussa : User, Sanction, Reservation ----------
