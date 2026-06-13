<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\Demande;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $agents = User::where('role','agent')->count();
        $clients = User::where('role','client')->count();

        $totalBiens = Bien::count();
        $biensDispo = Bien::where('statut','disponible')->count();
        $biensVendus = Bien::where('statut','vendu')->count();
        $biensLoues = Bien::where('statut','loué')->count();

        $totalDemandes = Demande::count();
        $totalTransactions = Transaction::count();

        $ca = Transaction::sum('montant');
        $revenusCommissions = Transaction::sum('commission_agence');

        $performanceParAgent = Transaction::select(
            'agent_id',
            DB::raw('count(*) as total'),
            DB::raw('sum(commission_agence) as commission')
        )
            ->groupBy('agent_id')
            ->with('agent')
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers','agents','clients','totalBiens','biensDispo','biensVendus','biensLoues',
            'totalDemandes','totalTransactions','ca', 'revenusCommissions', 'performanceParAgent'
        ));
    }
}

