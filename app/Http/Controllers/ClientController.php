<?php
Namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Demande;
use App\Models\Transaction;
use App\Models\Bien;
use Illuminate\Support\Facades\DB;

class ClientController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        // Stats
        $demandesCount = Demande::where('client_id', $user->id)->count();
        $transactionsCount = Transaction::where('client_id', $user->id)->count();
        $biensDisponibles = Bien::where('statut','disponible')->count();

        // Dernières demandes
        $dernieresDemandes = Demande::with('bien')
            ->where('client_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('client.dashboard', compact(
            'demandesCount', 'transactionsCount', 'biensDisponibles', 'dernieresDemandes'
        ));
    }

    public function biens()
    {
        $biens = Bien::where('statut','disponible')
                    ->latest()
                    ->paginate(9);

        return view('client.biens', compact('biens'));
    }

    public function storeDemande(Request $request)
    {
        $request->validate([
            'bien_id' => 'required|exists:biens,id',
            'message' => 'nullable|string|max:500'
        ]);

        $bien = \App\Models\Bien::findOrFail($request->bien_id);

        // Vérifier que le bien est disponible
        if ($bien->statut !== 'disponible') {
            return back()->with('error', 'Ce bien n’est plus disponible.');
        }


        // Vérifier qu'il n'existe pas déjà une demande pour ce client et ce bien
        $existe = \App\Models\Demande::where('client_id', auth()->id())
            ->where('bien_id', $bien->id)
            ->exists();
        if ($existe) {
            return back()->with('error', 'Vous avez déjà fait une demande pour ce bien.');
        }

        \App\Models\Demande::create([
            'client_id' => auth()->id(),
            'bien_id' => $bien->id,
            'message' => $request->message,
            'statut' => 'en_attente'
        ]);

        return back()->with('success','Demande envoyée avec succès.');
    }


    public function demandes()
    {
        $demandes = Demande::with('bien')
                    ->where('client_id', auth()->id())
                    ->latest()
                    ->get();

        return view('client.demandes', compact('demandes'));
    }

    public function transactions()
    {
        $transactions = Transaction::with('bien')
                        ->where('client_id', auth()->id())
                        ->latest()
                        ->get();

        return view('client.transactions', compact('transactions'));
    }

    public function editProfil()
    {
        return view('client.profil', [
            'user' => auth()->user()
        ]);
    }

    public function updateProfil(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255'
        ]);

        $user = auth()->user();
        $user->update($request->only('name','email'));

        return back()->with('success','Profil mis à jour.');
    }

    /**
     * 🔹 Lister les visites du client
     */
    public function visites()
    {
        $clientId = auth()->id();

        $visites = Visite::with(['agent', 'bien', 'demande'])
                        ->where('client_id', $clientId)
                        ->orderBy('date_visite', 'desc')
                        ->get();

        return view('client.visites', compact('visites'));
    }

    /**
     * 🔹 Détails d'une visite spécifique
     */
    public function showVisite(Visite $visite)
    {
        // Vérifier que c'est bien la visite de ce client
        if ($visite->client_id !== auth()->id()) {
            abort(403, "Accès refusé à cette visite.");
        }

        $visite->load(['agent', 'bien', 'demande']);

        return view('client.visite_show', compact('visite'));
    }
}   