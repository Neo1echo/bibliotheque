<?php

use App\Http\Controllers\AdherentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\EmpruntController;
use App\Http\Controllers\EspaceAdherentController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ParametreController;
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\SanctionController;
use App\Http\Controllers\StatistiqueController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
| Organisation des routes (section 10.1 et matrice des droits 3.1) :
| - seule la page de connexion est publique (SEC-09) ;
| - chaque groupe passe par : authentification -> compte actif / expiration -> mot de passe provisoire -> rôle ;
| - aucune action qui modifie des données n'est accessible en GET (SEC-18).
*/

Route::middleware('guest:personnel,adherent')->group(function () {
    Route::get('/login', [AuthController::class, 'formulaire'])->name('login');
    Route::post('/login', [AuthController::class, 'connecter'])->name('login.post');
});

Route::middleware(['auth:personnel,adherent', 'compte.actif', 'mdp.obligatoire'])->group(function () {
    Route::get('/', [AuthController::class, 'accueil'])->name('accueil');
    Route::post('/logout', [AuthController::class, 'deconnecter'])->name('logout');
    Route::get('/mot-de-passe', [AuthController::class, 'formulaireMotDePasse'])->name('mot-de-passe.edit');
    Route::put('/mot-de-passe', [AuthController::class, 'changerMotDePasse'])->name('mot-de-passe.update');
});

/* ---------- Personnel : bibliothécaire et administrateur ---------- */
Route::prefix('gestion')->name('gestion.')
    ->middleware(['auth:personnel,adherent', 'compte.actif', 'mdp.obligatoire', 'role:administrateur,bibliothecaire'])
    ->group(function () {
        Route::get('/', [StatistiqueController::class, 'tableauDeBord'])->name('dashboard');

        // Adhérents (F-ADH)
        Route::get('adherents/recherche', [AdherentController::class, 'rechercheJson'])->name('adherents.recherche');
        Route::resource('adherents', AdherentController::class);
        Route::post('adherents/{adherent}/desactiver', [AdherentController::class, 'desactiver'])->name('adherents.desactiver');
        Route::post('adherents/{adherent}/reactiver', [AdherentController::class, 'reactiver'])->name('adherents.reactiver');
        Route::post('adherents/{adherent}/mot-de-passe', [AdherentController::class, 'motDePasseProvisoire'])->name('adherents.mdp');

        // Catalogue (F-CAT)
        Route::get('livres/recherche', [CatalogueController::class, 'rechercheJson'])->name('livres.recherche');
        Route::resource('livres', CatalogueController::class);
        Route::post('livres/{livre}/exemplaires', [CatalogueController::class, 'ajouterExemplaire'])->name('exemplaires.store');
        Route::put('exemplaires/{exemplaire}', [CatalogueController::class, 'modifierExemplaire'])->name('exemplaires.update');
        Route::delete('exemplaires/{exemplaire}', [CatalogueController::class, 'supprimerExemplaire'])->name('exemplaires.destroy');
        Route::get('auteurs', [CatalogueController::class, 'auteurs'])->name('auteurs.index');
        Route::post('auteurs', [CatalogueController::class, 'ajouterAuteur'])->name('auteurs.store');
        Route::put('auteurs/{auteur}', [CatalogueController::class, 'modifierAuteur'])->name('auteurs.update');
        Route::delete('auteurs/{auteur}', [CatalogueController::class, 'supprimerAuteur'])->name('auteurs.destroy');
        Route::get('categories', [CatalogueController::class, 'categories'])->name('categories.index');
        Route::post('categories', [CatalogueController::class, 'ajouterCategorie'])->name('categories.store');
        Route::put('categories/{categorie}', [CatalogueController::class, 'modifierCategorie'])->name('categories.update');
        Route::delete('categories/{categorie}', [CatalogueController::class, 'supprimerCategorie'])->name('categories.destroy');

        // Prêts, restitutions, pertes (F-PRT)
        Route::get('prets', [EmpruntController::class, 'index'])->name('prets.index');
        Route::get('prets/nouveau', [EmpruntController::class, 'create'])->name('prets.create');
        Route::post('prets', [EmpruntController::class, 'store'])->name('prets.store');
        Route::get('prets/{emprunt}', [EmpruntController::class, 'show'])->name('prets.show');
        Route::post('prets/{emprunt}/prolonger', [EmpruntController::class, 'prolonger'])->name('prets.prolonger');
        Route::get('restitutions', [EmpruntController::class, 'restitutions'])->name('restitutions.index');
        Route::post('prets/{emprunt}/restituer', [EmpruntController::class, 'restituer'])->name('prets.restituer');
        Route::post('prets/{emprunt}/perte', [EmpruntController::class, 'declarerPerte'])->name('prets.perte');

        // Réservations (F-RES-02)
        Route::get('reservations', [ReservationController::class, 'index'])->name('reservations.index');
        Route::get('reservations/create', [ReservationController::class, 'create'])->name('reservations.create');
        Route::post('reservations', [ReservationController::class, 'store'])->name('reservations.store');
        Route::get('reservations/{reservation}/edit', [ReservationController::class, 'edit'])->name('reservations.edit');
        Route::put('reservations/{reservation}', [ReservationController::class, 'update'])->name('reservations.update');
        Route::delete('reservations/{reservation}', [ReservationController::class, 'destroy'])->name('reservations.destroy');
        Route::post('reservations/{reservation}/retrait', [ReservationController::class, 'confirmerRetrait'])->name('reservations.retrait');
        Route::post('reservations/{reservation}/annuler', [ReservationController::class, 'annuler'])->name('reservations.annuler');
        Route::post('reservations/{reservation}/deplacer', [ReservationController::class, 'deplacer'])->name('reservations.deplacer');

        // Sanctions (F-SAN-05)
        Route::get('sanctions', [SanctionController::class, 'index'])->name('sanctions.index');
        Route::get('sanctions/create', [SanctionController::class, 'create'])->name('sanctions.create');
        Route::post('sanctions', [SanctionController::class, 'store'])->name('sanctions.store');
        Route::get('sanctions/{sanction}/edit', [SanctionController::class, 'edit'])->name('sanctions.edit');
        Route::put('sanctions/{sanction}', [SanctionController::class, 'update'])->name('sanctions.update');
        Route::delete('sanctions/{sanction}', [SanctionController::class, 'destroy'])->name('sanctions.destroy');
        Route::post('sanctions/{sanction}/lever', [SanctionController::class, 'lever'])->name('sanctions.lever');
    });

/* ---------- Administrateur seulement ---------- */
Route::prefix('admin')->name('admin.')
    ->middleware(['auth:personnel,adherent', 'compte.actif', 'mdp.obligatoire', 'role:administrateur'])
    ->group(function () {
        Route::get('parametres', [ParametreController::class, 'index'])->name('parametres.index');
        Route::put('parametres', [ParametreController::class, 'update'])->name('parametres.update');
        Route::get('personnel', [PersonnelController::class, 'index'])->name('personnel.index');
        Route::post('personnel', [PersonnelController::class, 'store'])->name('personnel.store');
        Route::post('personnel/{user}/desactiver', [PersonnelController::class, 'desactiver'])->name('personnel.desactiver');
        Route::post('personnel/{user}/reactiver', [PersonnelController::class, 'reactiver'])->name('personnel.reactiver');
        Route::post('personnel/{user}/mot-de-passe', [PersonnelController::class, 'motDePasseProvisoire'])->name('personnel.mdp');
        Route::get('rapports', [StatistiqueController::class, 'rapports'])->name('rapports.index');
        Route::get('rapports/export', [StatistiqueController::class, 'exporter'])->name('rapports.export');
        Route::get('journal', [JournalController::class, 'index'])->name('journal.index');
    });

/* ---------- Espace adhérent (F-ESP) ---------- */
Route::prefix('espace')->name('espace.')
    ->middleware(['auth:personnel,adherent', 'compte.actif', 'mdp.obligatoire', 'role:adherent'])
    ->group(function () {
        Route::get('/', [EspaceAdherentController::class, 'tableau'])->name('accueil');
        Route::get('catalogue', [EspaceAdherentController::class, 'catalogue'])->name('catalogue');
        Route::get('catalogue/recherche', [EspaceAdherentController::class, 'rechercheJson'])->name('catalogue.recherche');
        Route::get('livres/{livre}', [EspaceAdherentController::class, 'livre'])->name('livre');
        Route::post('livres/{livre}/reserver', [EspaceAdherentController::class, 'reserver'])->name('reserver');
        Route::get('emprunts', [EspaceAdherentController::class, 'emprunts'])->name('emprunts');
        Route::get('emprunts/{emprunt}', [EspaceAdherentController::class, 'emprunt'])->name('emprunt');
        Route::post('emprunts/{emprunt}/prolonger', [EspaceAdherentController::class, 'prolonger'])->name('prolonger');
        Route::get('reservations', [EspaceAdherentController::class, 'reservations'])->name('reservations');
        Route::post('reservations/{reservation}/annuler', [EspaceAdherentController::class, 'annulerReservation'])->name('reservations.annuler');
        Route::get('sanctions', [EspaceAdherentController::class, 'sanctions'])->name('sanctions');
        Route::get('profil', [EspaceAdherentController::class, 'profil'])->name('profil');
        Route::put('profil', [EspaceAdherentController::class, 'modifierProfil'])->name('profil.update');
        Route::get('notifications', [NotificationController::class, 'index'])->name('notifications');
        Route::post('notifications/{notification}/lue', [NotificationController::class, 'marquerLue'])->name('notifications.lue');
        Route::post('notifications/tout-lu', [NotificationController::class, 'toutMarquerLu'])->name('notifications.tout');
    });

// Routes React publiques (login)
Route::get('/login', function () {
    return view('react-login');
})->name('login.react');

// Routes React protégées par authentification
Route::middleware(['auth:personnel,adherent'])->group(function () {
    Route::get('/', function () {
        return view('react-dashboard');
    })->name('dashboard.react');

    Route::get('/react-livres', function () {
        return view('react-livres');
    });

    Route::get('/react-sanctions', function () {
        return view('react-sanctions');
    });

    Route::get('/react-reservations', function () {
        return view('react-reservations');
    });
});

// Routes API pour React (préfixe /api, middleware web pour les sessions)
Route::prefix('api')->middleware(['web'])->group(function () {
    // Authentification
    Route::post('/login', function (Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::guard('personnel')->attempt($credentials)) {
            $request->session()->regenerate();
            return response()->json([
                'user' => Auth::guard('personnel')->user(),
                'guard' => 'personnel',
                'redirect' => '/',
            ]);
        }

        if (Auth::guard('adherent')->attempt($credentials)) {
            $request->session()->regenerate();
            return response()->json([
                'user' => Auth::guard('adherent')->user(),
                'guard' => 'adherent',
                'redirect' => '/',
            ]);
        }

        return response()->json(['message' => 'Identifiants incorrects.'], 401);
    });

    Route::post('/logout', function (Request $request) {
        Auth::guard('personnel')->logout();
        Auth::guard('adherent')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return response()->json(['message' => 'Déconnecté.']);
    });

    // Livres
    Route::get('/livres', function () {
        return response()->json(App\Models\Livre::with('categorie')->get());
    });

    Route::post('/livres', function (Request $request) {
        $livre = App\Models\Livre::create($request->all());
        return response()->json($livre, 201);
    });

    Route::delete('/livres/{id}', function ($id) {
        $livre = App\Models\Livre::find($id);
        if ($livre) {
            $livre->delete();
            return response()->json(['message' => 'Supprimé.']);
        }
        return response()->json(['message' => 'Non trouvé.'], 404);
    });

    // Sanctions
    Route::get('/sanctions', function () {
        return response()->json(App\Models\Sanction::with('adherent')->get());
    });

    Route::post('/sanctions', function (Request $request) {
        $sanction = App\Models\Sanction::create($request->all());
        return response()->json($sanction, 201);
    });

    Route::delete('/sanctions/{id}', function ($id) {
        $sanction = App\Models\Sanction::find($id);
        if ($sanction) {
            $sanction->delete();
            return response()->json(['message' => 'Supprimé.']);
        }
        return response()->json(['message' => 'Non trouvé.'], 404);
    });

    // Réservations
    Route::get('/reservations', function () {
        return response()->json(App\Models\Reservation::with(['adherent', 'livre'])->get());
    });

    Route::post('/reservations', function (Request $request) {
        $reservation = App\Models\Reservation::create($request->all());
        return response()->json($reservation, 201);
    });

    Route::delete('/reservations/{id}', function ($id) {
        $reservation = App\Models\Reservation::find($id);
        if ($reservation) {
            $reservation->delete();
            return response()->json(['message' => 'Supprimé.']);
        }
        return response()->json(['message' => 'Non trouvé.'], 404);
    });

    // Listes pour formulaires
    Route::get('/adherents', function () {
        return response()->json(App\Models\Adherent::all());
    });

    Route::get('/categories', function () {
        return response()->json(App\Models\Categorie::all());
    });
});
