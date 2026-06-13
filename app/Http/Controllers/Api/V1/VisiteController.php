<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Visite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VisiteController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();
        if (! in_array($user->role, ['agent', 'admin'])) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'client_id' => 'required|exists:users,id',
            'bien_id' => 'required|exists:biens,id',
            'agent_id' => 'required|exists:users,id',
            'date_visite' => 'required|date',
            'statut' => ['required', 'in:Planifiée,Réalisée,Annulée'],
            'rapport' => 'nullable|string',
        ]);

        $visite = Visite::create([
            'client_id' => $validated['client_id'],
            'bien_id' => $validated['bien_id'],
            'agent_id' => $validated['agent_id'],
            'date_visite' => $validated['date_visite'],
            'statut' => $validated['statut'],
            'remarques' => $validated['rapport'] ?? null,
        ]);

        return response()->json($visite->load(['client', 'agent', 'bien']), 201);
    }

    public function update(Request $request, Visite $visite)
    {
        $user = Auth::user();
        if ($visite->agent_id !== $user->id && $user->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'statut' => ['required', 'in:Planifiée,Réalisée,Annulée'],
            'rapport' => 'nullable|string',
        ]);

        $visite->update([
            'statut' => $validated['statut'],
            'remarques' => $validated['rapport'] ?? $visite->remarques,
        ]);

        return response()->json($visite->load(['client', 'agent', 'bien']));
    }
}
