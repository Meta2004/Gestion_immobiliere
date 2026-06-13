<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BienController as ApiBienController;
use App\Http\Controllers\Api\V1\ClientController as ApiClientController;
use App\Http\Controllers\Api\V1\TransactionController as ApiTransactionController;
use App\Http\Controllers\Api\V1\VisiteController as ApiVisiteController;
use App\Models\Bien;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::post('/v1/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    Route::get('/biens', [ApiBienController::class, 'index']);
    Route::post('/biens', [ApiBienController::class, 'store']);
    Route::get('/biens/{bien}', [ApiBienController::class, 'show']);
    Route::post('/biens/{bien}/photos', [ApiBienController::class, 'storePhotos']);
    Route::get('/clients', [ApiClientController::class, 'index']);
    Route::post('/visites', [ApiVisiteController::class, 'store']);
    Route::put('/visites/{visite}', [ApiVisiteController::class, 'update']);
    Route::post('/transactions', [ApiTransactionController::class, 'store']);

    Route::get('/dashboard', function (Request $request) {
        $biensDisponibles = Bien::whereIn('statut', ['disponible', 'Disponible'])->count();
        $biensVendusLoues = Bien::whereIn('statut', ['vendu', 'loué', 'Vendu-Loué'])->count();
        $biensArchives = Bien::whereIn('statut', ['archivé', 'Archivé'])->count();
        $revenusCommissions = Transaction::sum('commission_agence');
        $performanceParAgent = Transaction::select(
            'agent_id',
            DB::raw('count(*) as total'),
            DB::raw('sum(commission_agence) as commission')
        )
            ->groupBy('agent_id')
            ->with('agent')
            ->get();

        return response()->json([
            'biens' => [
                'disponibles' => $biensDisponibles,
                'vendus_loues' => $biensVendusLoues,
                'archives' => $biensArchives,
            ],
            'revenus_commissions' => $revenusCommissions,
            'performance_par_agent' => $performanceParAgent,
        ]);
    });
});
