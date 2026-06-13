<?php

namespace App\Http\Controllers;

use App\Models\Bien;
use App\Models\Demande;
use App\Models\User;
use App\Models\Visite;
use Illuminate\Http\Request;

class AdminVisiteController extends Controller
{
    public function index()
    {
        $query = Visite::with(['demande', 'client', 'agent', 'bien']);

        // Recherche texte (bien titre ou client name)
        if ($q = request('q')) {
            $query->where(function ($qsql) use ($q) {
                $qsql->whereHas('bien', function ($b) use ($q) {
                    $b->where('titre', 'like', "%{$q}%");
                })->orWhereHas('client', function ($c) use ($q) {
                    $c->where('name', 'like', "%{$q}%");
                });
            });
        }

        if ($statut = request('statut')) {
            $query->where('statut', $statut);
        }

        if ($from = request('from')) {
            $query->where('date_visite', '>=', $from);
        }
        if ($to = request('to')) {
            $query->where('date_visite', '<=', $to);
        }

        $perPage = min(100, (int) request('per_page', 15));
        $visites = $query->latest('date_visite')->paginate($perPage)->appends(request()->query());

        return view('admin.visites.index', compact('visites'));
    }

    public function create(Request $request)
    {
        $demandes = Demande::where('statut', 'acceptée')->get();
        $agents = User::where('role', 'agent')->get();

        return view('admin.visites.create', compact('demandes', 'agents'));
    }

    public function store(Request $request)
    {

        $data = $request->validate([
            'demande_id' => 'required|exists:demandes,id',
            'agent_id' => 'nullable|exists:users,id',
            'date_visite' => 'required|date|after:now',
            'remarques' => 'nullable|string|max:2000',
        ]);

        $demande = Demande::findOrFail($data['demande_id']);
        if ($demande->statut !== 'acceptée') {
            return back()->withErrors(['demande_id' => 'La demande doit être acceptée pour créer une visite.']);
        }

        $visite = Visite::create([
            'demande_id' => $demande->id,
            'client_id' => $demande->client_id,
            'agent_id' => $data['agent_id'] ?? null,
            'bien_id' => $demande->bien_id,
            'date_visite' => $data['date_visite'],
            'remarques' => $data['remarques'] ?? null,
        ]);

        return redirect()->route('admin.visites.index')->with('success', 'Visite créée.');
    }

    public function edit(Visite $visite)
    {
        if ($visite->statut === 'effectuée') {
            return redirect()->route('admin.visites.index')->withErrors(['visite' => 'Impossible de modifier une visite déjà effectuée.']);
        }
        $agents = User::where('role', 'agent')->get();

        return view('admin.visites.edit', compact('visite', 'agents'));
    }

    public function update(Request $request, Visite $visite)
    {
        if ($visite->statut === 'effectuée') {
            return redirect()->route('admin.visites.index')->withErrors(['visite' => 'Impossible de modifier une visite déjà effectuée.']);
        }
        $rules = [
            'agent_id' => 'nullable|exists:users,id',
            'date_visite' => 'sometimes|required|date|after:now',
            'statut' => 'sometimes|required|in:planifiée,effectuée,annulée',
            'remarques' => 'nullable|string|max:2000',
        ];
        $data = $request->validate($rules);
        $visite->update($data);

        return redirect()->route('admin.visites.index')->with('success', 'Visite mise à jour.');
    }

    public function destroy(Visite $visite)
    {
        $visite->delete();

        return redirect()->route('admin.visites.index')->with('success', 'Visite supprimée.');
    }
}
