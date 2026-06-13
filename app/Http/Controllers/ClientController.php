<?php

namespace App\Http\Controllers;

use App\Models\Bien;
use App\Models\Demande;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        $demandesCount = Demande::where('client_id', $user->id)->count();
        $transactionsCount = Transaction::where('client_id', $user->id)->count();
        $biensDisponibles = Bien::where('statut', 'disponible')->count();

        $dernieresDemandes = Demande::with('bien')
            ->where('client_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('client.dashboard', compact(
            'demandesCount',
            'transactionsCount',
            'biensDisponibles',
            'dernieresDemandes'
        ));
    }

    public function biens(Request $request)
    {
        $biens = Bien::where('statut', 'disponible')
            ->filtered($request)
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('client.biens', compact('biens'));
    }

    public function storeDemande(Request $request)
    {
        $request->validate([
            'bien_id' => 'required|exists:biens,id',
            'message' => 'nullable|string|max:500',
        ]);

        $bien = Bien::findOrFail($request->bien_id);

        if ($bien->statut !== 'disponible') {
            return back()->with('error', 'Ce bien n’est plus disponible.');
        }

        $existe = Demande::where('client_id', auth()->id())
            ->where('bien_id', $bien->id)
            ->exists();

        if ($existe) {
            return back()->with('error', 'Vous avez déjà fait une demande pour ce bien.');
        }

        Demande::create([
            'client_id' => auth()->id(),
            'bien_id' => $bien->id,
            'message' => $request->message,
            'statut' => 'en_attente',
        ]);

        return back()->with('success', 'Demande envoyée avec succès.');
    }

    public function transactions()
    {
        $transactions = Transaction::with('bien')
            ->where('client_id', auth()->id())
            ->latest()
            ->get();

        return view('client.transactions', compact('transactions'));
    }
}
