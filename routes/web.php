<?php

use Illuminate\Support\Facades\Route;
use App\Models\Bien;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BienController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| PAGE D’ACCUEIL (PUBLIC)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $biens = Bien::where('statut', 'disponible')->latest()->take(3)->get();
    return view('welcome', compact('biens'));
});

// Liste des biens (public)
Route::get('/biens', [BienController::class, 'index'])->name('biens.index');

// Page contact (public)
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Détail bien (public)
Route::get('/biens/{bien}', [BienController::class, 'show'])
    ->name('biens.show');

Route::middleware(['auth'])->get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| ROUTES AUTHENTIFIÉES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | PROFIL
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {

            Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])
                ->name('dashboard');

            Route::resource('users', \App\Http\Controllers\Admin\UserController::class)
                ->except(['show']);

            Route::resource('biens', \App\Http\Controllers\Admin\BienController::class)
                ->only(['index','create','store','edit','update','destroy']);

            Route::resource('demandes', \App\Http\Controllers\Admin\DemandeController::class)
                ->only(['index','show','destroy','update']);

            Route::resource('transactions', \App\Http\Controllers\Admin\TransactionController::class)
                ->only(['index','show','destroy']);

            // 🔹 Visites (Admin)
            Route::get('/visites', [\App\Http\Controllers\AdminVisiteController::class, 'index'])
                ->name('visites.index');       // Liste toutes les visites
            Route::get('/visites/create', [\App\Http\Controllers\AdminVisiteController::class, 'create'])
                ->name('visites.create');      // Formulaire création
            Route::post('/visites', [\App\Http\Controllers\AdminVisiteController::class, 'store'])
                ->name('visites.store');       // Enregistrer visite
            Route::get('/visites/{visite}/edit', [\App\Http\Controllers\AdminVisiteController::class, 'edit'])
                ->name('visites.edit');        // Modifier une visite
            Route::patch('/visites/{visite}', [\App\Http\Controllers\AdminVisiteController::class, 'update'])
                ->name('visites.update');      // Mettre à jour
            Route::delete('/visites/{visite}', [\App\Http\Controllers\AdminVisiteController::class, 'destroy'])
                ->name('visites.destroy');     // Supprimer
            });

    /*
    |--------------------------------------------------------------------------
    | AGENT
    |--------------------------------------------------------------------------
    */
    Route::prefix('agent')
    ->name('agent.')
    ->middleware('role:agent')
    ->group(function () {

        Route::get('/dashboard', [AgentController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/biens', [AgentController::class, 'biens'])
            ->name('biens');
        Route::get('/biens/{bien}/edit', [AgentController::class, 'editBien'])
            ->name('biens.edit');
        Route::patch('/biens/{bien}', [AgentController::class, 'updateBien'])
            ->name('biens.update');
        Route::get('/biens/{bien}', [AgentController::class, 'showBien'])
            ->name('biens.show');

        // 🔹 Afficher formulaire création transaction
        Route::get('/transactions/create', [AgentController::class, 'create'])
            ->name('transactions.create');

        // 🔹 Enregistrer transaction
        Route::post('/transactions', [AgentController::class, 'store'])
            ->name('transactions.store');

        // 🔹 Liste personnalisée des transactions (édition possible)
        Route::get('/transactions-list', [AgentController::class, 'transactionsList'])
            ->name('transactions.list');

        // 🔹 Modifier une transaction
        Route::get('/transactions/{transaction}/edit', [AgentController::class, 'editTransaction'])
            ->name('transactions.edit');
        Route::patch('/transactions/{transaction}', [AgentController::class, 'updateTransaction'])
            ->name('transactions.update');

        Route::get('/demandes', [AgentController::class, 'demandes'])
            ->name('demandes');

        Route::post('/demandes/{demande}', [AgentController::class, 'updateDemande'])
            ->name('demandes.update');

        Route::get('/clients', [AgentController::class, 'clients'])
            ->name('clients');

        Route::get('/clients/{client}/historique', [AgentController::class, 'clientHistorique'])
            ->name('clients.historique');
        
        // 🔹 Visites (Agent)
        Route::get('/visites', [\App\Http\Controllers\AgentVisiteController::class, 'index'])
            ->name('visites.index');       // Liste des visites de l'agent
        Route::get('/visites/create', [\App\Http\Controllers\AgentVisiteController::class, 'create'])
            ->name('visites.create');      // Formulaire création
        Route::post('/visites', [\App\Http\Controllers\AgentVisiteController::class, 'store'])
            ->name('visites.store');       // Enregistrer visite
        Route::get('/visites/{visite}/edit', [\App\Http\Controllers\AgentVisiteController::class, 'edit'])
            ->name('visites.edit');        // Modifier visite
        Route::patch('/visites/{visite}', [\App\Http\Controllers\AgentVisiteController::class, 'update'])
            ->name('visites.update');      // Mettre à jour
        Route::delete('/visites/{visite}', [\App\Http\Controllers\AgentVisiteController::class, 'destroy'])
            ->name('visites.destroy');     // Supprimer
    });

    /*
    |--------------------------------------------------------------------------
    | CLIENT
    |--------------------------------------------------------------------------
    */
    Route::prefix('client')
        ->name('client.')
        ->middleware('role:client')
        ->group(function () {

            Route::get('/dashboard', [ClientController::class, 'dashboard'])
                ->name('dashboard');

            Route::get('/biens', [ClientController::class, 'biens'])
                ->name('biens');

            Route::post('/demande', [ClientController::class, 'storeDemande'])
                ->name('demande.store');

            Route::get('/demandes', [ClientController::class, 'demandes'])
                ->name('demandes');

            Route::get('/transactions', [ClientController::class, 'transactions'])
                ->name('transactions');

            Route::get('/profil', [ClientController::class, 'editProfil'])
                ->name('profil.edit');

            Route::patch('/profil', [ClientController::class, 'updateProfil'])
                ->name('profil.update');

            // 🔹 Visites (Client)
            Route::get('/visites', [\App\Http\Controllers\ClientVisiteController::class, 'index'])
                ->name('visites.index');        // Liste des visites du client
            Route::get('/visites/{visite}', [\App\Http\Controllers\ClientVisiteController::class, 'show'])
                ->name('visites.show');         // Détails d'une visite
        });
});

require __DIR__.'/auth.php';