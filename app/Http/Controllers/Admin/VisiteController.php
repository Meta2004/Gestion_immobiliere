<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visite;
use Illuminate\Http\Request;

class VisiteController extends Controller
{
    public function index()
    {
        $visites = Visite::with(['client', 'agent', 'bien', 'demande'])
                ->orderBy('date_visite', 'desc')
                ->paginate(20);

        return view('admin.visites.index', compact('visites'));
    }

    public function edit(Visite $visite)
    {
        $visite->load(['client', 'agent', 'bien', 'demande']);
        // Charger tous les agents actifs pour la liste déroulante
        $agents = \App\Models\User::where('role', 'agent')->where('active', true)->get();
        return view('admin.visites.edit', compact('visite', 'agents'));
    }

    public function update(Request $request, Visite $visite)
    {
        $data = $request->validate([
            'date_visite'=> ['required', 'date'],
            'statut'     => ['required', 'in:planifiée,effectuée,annulée'],
            'remarques'  => ['nullable', 'string'],
        ]);

        $visite->update($data);

        return redirect()->route('admin.visites.index')->with('success', 'Visite mise à jour.');
    }

    public function destroy(Visite $visite)
    {
        $visite->delete();
        return redirect()->route('admin.visites.index')->with('success', 'Visite supprimée.');
    }
}