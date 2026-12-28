<?php
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\AdherentController;
use App\Http\Controllers\AuteurController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\LivreController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ParametreController;
use App\Http\Controllers\EmpruntController;
use App\Http\Controllers\ExemplaireController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\SanctionController;
use Illuminate\Support\Facades\Route;

// Connexion 
Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store']);
Route::post('/logout', [AuthController::class, 'destroy']);


Route::middleware('auth')->group(function () {
    Route::get('/', [AccueilController::class, 'index']);

Route::get('/livres/export', [AccueilController::class, 'exporter']);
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


    // Exemplaire
    Route::get('/exemplaires', [ExemplaireController::class, 'index']);
    Route::get('/exemplaires/create', [ExemplaireController::class, 'create']);
    Route::post('/exemplaires', [ExemplaireController::class, 'store']);
    Route::get('/exemplaires/{id}/edit', [ExemplaireController::class, 'edit']);
    Route::put('/exemplaires/{id}', [ExemplaireController::class, 'update']);
    Route::delete('/exemplaires/{id}', [ExemplaireController::class, 'destroy']);

    // Emprunt
    Route::get('/emprunts', [EmpruntController::class, 'index']);
    Route::get('/emprunts/create', [EmpruntController::class, 'create']);
    Route::post('/emprunts', [EmpruntController::class, 'store']);
    Route::post('/emprunts/{id}/retourner', [EmpruntController::class, 'retourner']);

    // JournalActivite
    Route::get('/journal', [JournalController::class, 'index']);
    Route::post('/journal', [JournalController::class, 'store']);


    // Sanction
    Route::get('/sanctions', [SanctionController::class, 'index']);
    Route::get('/sanctions/create', [SanctionController::class, 'create']);
    Route::post('/sanctions', [SanctionController::class, 'store']);
    Route::get('/sanctions/{id}/edit', [SanctionController::class, 'edit']);
    Route::put('/sanctions/{id}', [SanctionController::class, 'update']);
    Route::delete('/sanctions/{id}', [SanctionController::class, 'destroy']);

    // Reservation
    Route::get('/reservations', [ReservationController::class, 'index']);
    Route::get('/reservations/create', [ReservationController::class, 'create']);
    Route::post('/reservations', [ReservationController::class, 'store']);
    Route::get('/reservations/{id}/edit', [ReservationController::class, 'edit']);
    Route::put('/reservations/{id}', [ReservationController::class, 'update']);
    Route::delete('/reservations/{id}', [ReservationController::class, 'destroy']);
});
