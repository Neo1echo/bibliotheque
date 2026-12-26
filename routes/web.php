<?php

use App\Http\Controllers\AdherentController;
use App\Http\Controllers\AuteurController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\EmpruntController;
use App\Http\Controllers\ExemplaireController;
use App\Http\Controllers\JournalController;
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

// ---------- El Bouhali : Exemplaire, Emprunt, JournalActivite ----------

// Exemplaire
Route::get('/exemplaires', [ExemplaireController::class, 'index']);
Route::get('/exemplaires/create', [ExemplaireController::class, 'create']);
Route::post('/exemplaires', [ExemplaireController::class, 'store']);
Route::get('/exemplaires/{id}/edit', [ExemplaireController::class, 'edit']);
Route::put('/exemplaires/{id}', [ExemplaireController::class, 'update']);
Route::delete('/exemplaires/{id}', [ExemplaireController::class, 'destroy']);

// Emprunt
Route::get('/emprunts', [EmpruntController::class, 'index']);
Route::post('/emprunts', [EmpruntController::class, 'store']);
Route::post('/emprunts/{id}/retourner', [EmpruntController::class, 'retourner']);

// JournalActivite
Route::get('/journal', [JournalController::class, 'index']);
Route::post('/journal', [JournalController::class, 'store']);

// ---------- Ben Moussa : User, Sanction, Reservation ----------
