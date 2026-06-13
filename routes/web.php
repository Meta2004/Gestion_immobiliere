<?php

use App\Http\Controllers\AgentController;
use App\Http\Controllers\BienController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Models\Bien;
use Illuminate\Support\Facades\Route;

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
                ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

            Route::resource('demandes', \App\Http\Controllers\Admin\DemandeController::class)
                ->only(['index', 'show', 'destroy', 'update']);

            Route::resource('transactions', \App\Http\Controllers\Admin\TransactionController::class)
                ->only(['index', 'show', 'destroy']);

            Route::get('/visites', [\App\Http\Controllers\AdminVisiteController::class, 'index'])
                ->name('visites.index');
            Route::get('/visites/create', [\App\Http\Controllers\AdminVisiteController::class, 'create'])
                ->name('visites.create');
            Route::post('/visites', [\App\Http\Controllers\AdminVisiteController::class, 'store'])
                ->name('visites.store');
            Route::get('/visites/{visite}/edit', [\App\Http\Controllers\AdminVisiteController::class, 'edit'])
                ->name('visites.edit');
            Route::patch('/visites/{visite}', [\App\Http\Controllers\AdminVisiteController::class, 'update'])
                ->name('visites.update');
            Route::delete('/visites/{visite}', [\App\Http\Controllers\AdminVisiteController::class, 'destroy'])
                ->name('visites.destroy');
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
            Route::get('/biens/{bien}', [AgentController::class, 'showBien'])
                ->name('biens.show');

            Route::get('/transactions/create', [AgentController::class, 'create'])
                ->name('transactions.create');

            Route::post('/transactions', [AgentController::class, 'store'])
                ->name('transactions.store');

            Route::get('/transactions-list', [AgentController::class, 'transactionsList'])
                ->name('transactions.list');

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

            Route::get('/visites', [\App\Http\Controllers\AgentVisiteController::class, 'index'])
                ->name('visites.index');
            Route::get('/visites/create', [\App\Http\Controllers\AgentVisiteController::class, 'create'])
                ->name('visites.create');
            Route::post('/visites', [\App\Http\Controllers\AgentVisiteController::class, 'store'])
                ->name('visites.store');
            Route::get('/visites/{visite}/edit', [\App\Http\Controllers\AgentVisiteController::class, 'edit'])
                ->name('visites.edit');
            Route::patch('/visites/{visite}', [\App\Http\Controllers\AgentVisiteController::class, 'update'])
                ->name('visites.update');
            Route::delete('/visites/{visite}', [\App\Http\Controllers\AgentVisiteController::class, 'destroy'])
                ->name('visites.destroy');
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

            Route::get('/transactions', [ClientController::class, 'transactions'])
                ->name('transactions');

            Route::get('/visites', [\App\Http\Controllers\ClientVisiteController::class, 'index'])
                ->name('visites.index');
            Route::get('/visites/{visite}', [\App\Http\Controllers\ClientVisiteController::class, 'show'])
                ->name('visites.show');
        });

        Route::get('/transactions/{transaction}/facture', [\App\Http\Controllers\TransactionInvoiceController::class, 'show'])
            ->name('transactions.facture');
});

require __DIR__.'/auth.php';
