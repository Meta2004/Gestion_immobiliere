<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bien;
use App\Models\Transaction;
use App\Models\Demande;
Use App\Models\Agent;
use App\Models\Client;
use App\Models\User;
use App\Models\Visite;
use Illuminate\Support\Facades\DB;

class AgentController extends Controller
{
    /**
     * Affiche le formulaire d'édition d'une transaction pour l'agent
     */
    public function editTransaction(Transaction $transaction)
    {
        // Vérifier que l'agent est bien le propriétaire de la transaction
        if ($transaction->agent_id !== auth()->id()) {
            abort(403);
        }
        $biens = Bien::where('statut', 'disponible')
            ->orWhere('id', $transaction->bien_id)
            ->get();
        $clients = User::where('role', 'client')->get();
        return view('agent.transaction_edit', compact('transaction', 'biens', 'clients'));
    }

    /**
     * Met à jour une transaction pour l'agent
     */
    public function updateTransaction(Request $request, Transaction $transaction)
    {
        if ($transaction->agent_id !== auth()->id()) {
            abort(403);
        }
        $validated = $request->validate([
            'bien_id' => 'required|exists:biens,id',
            'client_id' => 'required|exists:users,id',
            'type' => 'required|in:vente,location',
            'montant' => 'required|numeric|min:0',
        ]);
        $transaction->update($validated);
        return redirect()->route('agent.transactions.list')->with('success', 'Transaction modifiée avec succès.');
    }
    public function dashboard()
    {
        $agentId = auth()->id();
        $biens_count = Bien::where('statut', 'disponible')->where('user_id', $agentId)->count();
        $transactions_count = Transaction::where('agent_id', $agentId)->count();
        $demandes_count = Demande::where('statut', 'en_attente')
            ->whereHas('bien', function($q) use ($agentId) {
                $q->where('user_id', $agentId);
            })
            ->count();
        $clients_count = User::where('role', 'client')->whereHas('demandes', function($q) use ($agentId) {
            $q->where('agent_id', $agentId);
        })->count();

        return view('agent.dashboard', compact(
            'biens_count',
            'transactions_count',
            'demandes_count',
            'clients_count'
        ));
    }

    // Lister les biens
    public function biens(Request $request)
    {
        $agent = auth()->user();
        $query = Bien::where('user_id', $agent->id);

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('localisation')) {
            $query->where('localisation', $request->localisation);
        }

        $biens = $query->get();

        return view('agent.biens', compact('biens'));
    }

    // Voir les détails d'un bien
    public function showBien(Bien $bien)
    {
        $agent = auth()->user();
        if($bien->user_id !== $agent->id){
            abort(403);
        }
        return view('agent.biens_show', compact('bien'));
    }

    // Modifier le statut d'un bien (formulaire)
    public function editBien(Bien $bien)
    {
        $agent = auth()->user();
        if($bien->user_id !== $agent->id){
            abort(403);
        }
        if($bien->statut !== 'disponible'){
            return redirect()->route('agent.biens')->withErrors(['bien'=>'Impossible de modifier le statut d’un bien non disponible.']);
        }
        return view('agent.biens_edit', compact('bien'));
    }

    // Mise à jour du statut d'un bien
    public function updateBien(Request $request, Bien $bien)
    {
        $agent = auth()->user();
        if($bien->user_id !== $agent->id){
            abort(403);
        }
        if($bien->statut !== 'disponible'){
            return redirect()->route('agent.biens')->withErrors(['bien'=>'Impossible de modifier le statut d’un bien non disponible.']);
        }
        $data = $request->validate([
            'statut' => 'required|string|in:disponible,vendu,en_attente,loué',
        ]);
        $bien->update($data);
        return redirect()->route('agent.biens')->with('success','Statut du bien mis à jour.');
    }

    // 🔹 Afficher formulaire création transaction
    public function create()
    {
        // Récupérer les clients ayant fait une demande ou une visite avec cet agent
        $agentId = auth()->id();
        $clients = User::where('role', 'client')
            ->where(function($query) use ($agentId) {
                $query->whereHas('demandes', function($q) use ($agentId) {
                    $q->where('agent_id', $agentId);
                })
                ->orWhereHas('transactionsAsClient', function($q) use ($agentId) {
                    $q->where('agent_id', $agentId);
                })
                ->orWhereHas('transactionsAsClient.bien', function($q) use ($agentId) {
                    $q->where('user_id', $agentId);
                })
                ->orWhereHas('demandes.visite', function($q) use ($agentId) {
                    $q->where('agent_id', $agentId);
                });
            })
            ->distinct()
            ->get();
        $biens = Bien::where('statut','disponible')->get();

        return view('agent.transactions', compact('clients','biens'));
    }

    // 🔹 Enregistrer transaction
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:users,id',
            'biens' => 'required|array',
            'biens.*' => 'exists:biens,id',
            'type' => 'required|in:vente,location',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                foreach ($validated['biens'] as $bienId) {
                    $bien = Bien::findOrFail($bienId);
                    if ($bien->statut !== 'disponible') {
                        throw new \Exception('Un des biens n’est plus disponible.');
                    }

                    // Vérifier qu'une visite effectuée existe pour ce bien par cet agent
                    $visiteEffectuee = \App\Models\Visite::where('bien_id', $bien->id)
                        ->where('agent_id', auth()->id())
                        ->where('statut', 'effectuée')
                        ->exists();
                    if (!$visiteEffectuee) {
                        throw new \Exception("Impossible de valider la transaction : aucune visite effectuée pour ce bien par cet agent.");
                    }

                    $montant = $bien->prix ?? 0;

                    $transaction = Transaction::create([
                        'bien_id' => $bien->id,
                        'client_id' => $validated['client_id'],
                        'agent_id' => auth()->id(),
                        'type' => $validated['type'],
                        'montant' => $montant,
                        'date_transaction' => now(),
                    ]);

                    // Mettre à jour le statut du bien automatiquement
                    $bien->statut = $validated['type'] === 'vente' ? 'vendu' : 'loué';
                    $bien->save();
                }
            });
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('agent.transactions.list')
            ->with('success','Transaction créée avec succès.');
    }

    public function transactionsList()
    {
        $transactions = \App\Models\Transaction::with(['bien','client'])
            ->where('agent_id', auth()->id())
            ->latest()
            ->get();
        return view('agent.transactions_list', compact('transactions'));
    }

    // Voir les demandes en attente
    public function demandes()
    {
        $agentId = auth()->id();
        $demandes = Demande::with(['bien','client'])
            ->where('statut', 'en_attente')
            ->whereHas('bien', function($q) use ($agentId) {
                $q->where('user_id', $agentId);
            })
            ->get();

        return view('agent.demandes', compact('demandes'));
    }

    // Accepter ou refuser demande
    public function updateDemande(Request $request, Demande $demande)
    {
        $request->validate([
            'statut' => 'required|in:acceptee,refusee',
            'type' => $request->statut === 'acceptee' ? 'required|in:vente,location' : 'nullable',
        ]);

        DB::transaction(function () use ($demande, $request) {

            $bien = $demande->bien;
            $bien->refresh();

            if ($bien->statut !== 'disponible') {
                throw new \Exception('Ce bien n’est plus disponible.');
            }

            $demande->update([
                'statut' => $request->statut
            ]);

            if ($request->statut === 'acceptee') {
                // Créer une visite liée à la demande pour que l'agent puisse planifier la date
                // On crée une date provisoire (aujourd'hui) que l'agent pourra modifier ensuite
                Visite::create([
                    'demande_id' => $demande->id,
                    'client_id' => $demande->client_id,
                    'agent_id' => auth()->id(),
                    'bien_id' => $bien->id,
                    'date_visite' => now(),
                    'statut' => 'planifiée',
                    'remarques' => null,
                ]);
            }
        });

        return back()->with('success', 'Demande traitée avec succès.');
    }

    // Liste clients
    public function clients()
    {
        $clientIds = Transaction::where('agent_id', auth()->id())
            ->pluck('client_id')->unique();
        $clients = User::where('role', 'client')->whereIn('id', $clientIds)->get();

        return view('agent.clients', compact('clients'));
    }
    
    // Afficher l'historique d'un client pour un agent
    public function clientHistorique(User $client)
    {
        // Vérifier que l'utilisateur est bien un client
        if ($client->role !== 'client') {
            abort(404, "Utilisateur non trouvé ou n'est pas un client.");
        }

        // Charger uniquement les demandes et transactions liées à cet agent
        $client->load([
            'demandes' => function($query) {
                $query->where('agent_id', auth()->id())
                    ->with('bien'); // charger le bien associé
            },
            'transactionsAsClient' => function($query) {
                $query->where('agent_id', auth()->id())
                    ->with('bien'); // charger le bien associé
            }
        ]);
        $transactions = $client->transactionsAsClient;
        return view('agent.client_historique', compact('client','transactions'));
    }

    public function visites()
    {
        $visites = Visite::where('agent_id', auth()->id())
                        ->with(['client', 'bien', 'demande'])
                        ->orderBy('date_visite', 'desc')
                        ->get();

        return view('agent.visites', compact('visites'));
    }

    /**
     * 🔹 Afficher formulaire création d'une visite
     */
    public function createVisite()
    {
        $demandes = Demande::where('statut', 'acceptee')
                        ->where('agent_id', auth()->id())
                        ->get();

        $clients = User::where('role', 'client')->get();
        $biens   = Bien::where('statut', 'disponible')->get();

        return view('agent.visites_create', compact('demandes','clients','biens'));
    }

    /**
     * 🔹 Enregistrer une nouvelle visite
     */
    public function storeVisite(Request $request)
    {
        $data = $request->validate([
            'demande_id'  => 'required|exists:demandes,id',
            'client_id'   => 'required|exists:users,id',
            'bien_id'     => 'required|exists:biens,id',
            'date_visite' => 'required|date',
            'statut'      => 'required|in:planifiée,effectuée,annulée',
            'remarques'   => 'nullable|string',
        ]);

        $data['agent_id'] = auth()->id();

        Visite::create($data);

        return redirect()->route('agent.visites')->with('success', 'Visite créée avec succès.');
    }

    /**
     * 🔹 Afficher formulaire édition d'une visite
     */
    public function editVisite(Visite $visite)
    {
        if ($visite->agent_id !== auth()->id()) abort(403);

        $demandes = Demande::where('statut', 'acceptee')
                        ->where('agent_id', auth()->id())
                        ->get();

        $clients = User::where('role', 'client')->get();
        $biens   = Bien::all();

        return view('agent.visites_edit', compact('visite','demandes','clients','biens'));
    }

    /**
     * 🔹 Mettre à jour une visite
     */
    public function updateVisite(Request $request, Visite $visite)
    {
        if ($visite->agent_id !== auth()->id()) abort(403);

        $rules = [
            'demande_id'  => 'sometimes|required|exists:demandes,id',
            'client_id'   => 'sometimes|required|exists:users,id',
            'bien_id'     => 'sometimes|required|exists:biens,id',
            'date_visite' => 'sometimes|required|date',
            'statut'      => 'sometimes|required|in:planifiée,effectuée,annulée',
            'remarques'   => 'nullable|string',
        ];
        $data = $request->validate($rules);
        $data['agent_id'] = auth()->id();
        $visite->update($data);
        return redirect()->route('agent.visites')->with('success', 'Visite mise à jour.');
    }

    /**
     * 🔹 Supprimer une visite
     */
    public function destroyVisite(Visite $visite)
    {
        if ($visite->agent_id !== auth()->id()) abort(403);

        $visite->delete();

        return redirect()->route('agent.visites')->with('success', 'Visite supprimée.');
    }
}