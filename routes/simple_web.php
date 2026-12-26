<?php

use App\Http\Controllers\LivreController;
use Illuminate\Support\Facades\Route;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
})->name('accueil');

// Liste des livres (READ)
Route::get('/livres', [LivreController::class, 'index']);

// Formulaire d'ajout (CREATE)
Route::get('/livres/ajouter', [LivreController::class, 'create']);

// Enregistrer le nouveau livre (CREATE)
Route::post('/livres', [LivreController::class, 'store']);

// Formulaire de modification (UPDATE)
Route::get('/livres/{id}/modifier', [LivreController::class, 'edit']);

// Mettre à jour le livre (UPDATE)
Route::post('/livres/{id}/modifier', [LivreController::class, 'update']);

// Supprimer le livre (DELETE)
Route::post('/livres/{id}/supprimer', [LivreController::class, 'destroy']);
