<?php

namespace App\Http\Controllers;

use App\Models\Visite;
use App\Models\Demande;
use App\Models\User;
use Illuminate\Http\Request;

class AgentVisiteController extends Controller
{
    public function index()
    {
        $agent = auth()->user();
        $query = Visite::with(['demande','client','bien'])->where('agent_id', $agent->id);

        if($q = request('q')){
            $query->where(function($qsql) use ($q){
                $qsql->whereHas('bien', function($b) use ($q){
                    $b->where('titre', 'like', "%{$q}%");
                })->orWhereHas('client', function($c) use ($q){
                    $c->where('name', 'like', "%{$q}%");
                });
            });
        }

        if($statut = request('statut')){
            $query->where('statut', $statut);
        }

        if($from = request('from')){
            $query->where('date_visite', '>=', $from);
        }
        if($to = request('to')){
            $query->where('date_visite', '<=', $to);
        }

        $perPage = min(100, (int) request('per_page', 15));
        $visites = $query->latest('date_visite')->paginate($perPage)->appends(request()->query());

        // Récupérer les demandes acceptées sans visite planifiée par cet agent
        $demandes_a_planifier = \App\Models\Demande::where('statut', 'acceptée')
            ->whereNull('agent_id')
            ->whereDoesntHave('visite')
            ->get();

        return view('agent.visites.index', compact('visites', 'demandes_a_planifier'));
    }

    public function create()
    {
        $agent = auth()->user();
        $demandes = Demande::where('statut','acceptée')->whereNull('agent_id')->get();
        return view('agent.visites.create', compact('demandes'));
    }

    public function store(Request $request)
    {
        $agent = auth()->user();
        $data = $request->validate([
            'demande_id' => 'required|exists:demandes,id',
            'date_visite' => 'required|date|after:now',
            'remarques' => 'nullable|string|max:2000',
        ]);

        $demande = Demande::findOrFail($data['demande_id']);
        if(!in_array($demande->statut, ['acceptée','acceptee'])){
            return back()->withErrors(['demande_id'=>'La demande doit être acceptée (statut actuel : ' . $demande->statut . ').']);
        }


        // Vérifier qu'il n'existe pas déjà une visite pour ce client et ce bien
        $existe = \App\Models\Visite::where('client_id', $demande->client_id)
            ->where('bien_id', $demande->bien_id)
            ->exists();
        if ($existe) {
            return back()->withErrors(['demande_id' => 'Une visite existe déjà pour ce client et ce bien.']);
        }

        $visite = Visite::create([
            'demande_id' => $demande->id,
            'client_id' => $demande->client_id,
            'agent_id' => $agent->id,
            'bien_id' => $demande->bien_id,
            'date_visite' => $data['date_visite'],
            'remarques' => $data['remarques'] ?? null,
            'statut' => 'planifiée',
        ]);

        return redirect()->route('agent.visites.index')->with('success','Visite créée.');
    }

    public function edit(Visite $visite)
    {
        $agent = auth()->user();
        if($visite->agent_id !== $agent->id){
            abort(403);
        }
        if($visite->statut === 'effectuée'){
            return redirect()->route('agent.visites.index')->withErrors(['visite'=>'Impossible de modifier une visite déjà effectuée.']);
        }
        return view('agent.visites.edit', compact('visite'));
    }

    public function update(Request $request, Visite $visite)
    {
        $agent = auth()->user();
        if($visite->agent_id !== $agent->id){
            abort(403);
        }
        if($visite->statut === 'effectuée'){
            return redirect()->route('agent.visites.index')->withErrors(['visite'=>'Impossible de modifier une visite déjà effectuée.']);
        }

        // Validation partielle : on ne valide que les champs envoyés
        $rules = [
            'date_visite' => 'sometimes|required|date', // plus de after:now
            'statut' => 'sometimes|required|in:planifiée,effectuée,annulée',
            'remarques' => 'nullable|string|max:2000',
        ];
        $data = $request->validate($rules);
        // Si la date_visite est soumise, on vérifie after:now uniquement si elle a changé
        if (array_key_exists('date_visite', $data)) {
            if ($data['date_visite'] !== $visite->date_visite && strtotime($data['date_visite']) <= time()) {
                return back()->withErrors(['date_visite' => 'La date de visite doit être une date future.']);
            }
        }
        $visite->update($data);
        return redirect()->route('agent.visites.index')->with('success','Visite mise à jour.');
    }

    public function destroy(Visite $visite)
    {
        $agent = auth()->user();
        if($visite->agent_id !== $agent->id){
            abort(403);
        }
        $visite->delete();
        return redirect()->route('agent.visites.index')->with('success','Visite supprimée.');
    }
}
