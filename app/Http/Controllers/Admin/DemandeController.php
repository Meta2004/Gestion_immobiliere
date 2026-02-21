<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Demande;
use Illuminate\Http\Request;

class DemandeController extends Controller
{
    public function index()
    {
        $demandes = Demande::with(['client','bien'])->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.demandes.index', compact('demandes'));
    }

    public function show(Demande $demande)
    {
        return view('admin.demandes.show', compact('demande'));
    }

    public function destroy(Demande $demande)
    {
        $demande->delete();
        return redirect()->route('admin.demandes.index')->with('success', 'Demande supprimée.');
    }
    /**
     * Met à jour le statut d'une demande (accepter/refuser)
     */
    public function update(Request $request, Demande $demande)
    {
        $data = $request->validate([
            'statut' => ['required', 'in:acceptee,refusee']
        ]);
        $demande->update(['statut' => $data['statut']]);
        return redirect()->route('admin.demandes.show', $demande)->with('success', 'Statut de la demande mis à jour.');
    }
}
