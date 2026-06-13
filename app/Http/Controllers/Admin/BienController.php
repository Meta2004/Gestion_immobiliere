<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use Illuminate\Http\Request;

class BienController extends Controller
{
    public function index(Request $request)
    {
        $query = Bien::query()->filtered($request);

        if ($agent = $request->query('agent_id')) {
            $query->where('user_id', $agent);
        }

        $biens = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        return view('admin.biens.index', compact('biens'));
    }

    public function edit(Bien $bien)
    {
        if ($bien->statut === 'vendu') {
            return redirect()->route('admin.biens.index')->withErrors(['bien' => 'Impossible de modifier un bien déjà vendu.']);
        }
        $agents = \App\Models\User::where('role', 'agent')->get();

        return view('admin.biens.edit', compact('bien', 'agents'));
    }

    public function update(Request $request, Bien $bien)
    {
        if ($bien->statut === 'vendu') {
            return redirect()->route('admin.biens.index')->withErrors(['bien' => 'Impossible de modifier un bien déjà vendu.']);
        }
        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'prix' => 'required|numeric',
            'surface' => 'nullable|numeric',
            'type' => 'required|string',
            'transaction_type' => 'required|string|in:vente,location',
            'localisation' => 'required|string|max:255',
            'quartier' => 'nullable|string|max:255',
            'statut' => 'required|string|in:disponible,vendu,en_attente,loué,réservé,archivé,réservé,archivé',
            'user_id' => 'required|exists:users,id',
            'gps_lat' => 'nullable|numeric',
            'gps_lng' => 'nullable|numeric',
        ]);

        // Vérifier que l'agent est actif
        $agent = \App\Models\User::where('id', $data['user_id'])->where('role', 'agent')->where('active', true)->first();
        if (! $agent) {
            return back()->withErrors(['user_id' => "L'agent assigné doit être actif."])->withInput();
        }

        $bien->update($data);

        return redirect()->route('admin.biens.index')->with('success', 'Bien modifié.');
    }

    public function destroy(Bien $bien)
    {
        $bien->delete();

        return redirect()->route('admin.biens.index')->with('success', 'Bien supprimé.');
    }

    public function create()
    {
        return view('admin.biens.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'prix' => 'required|numeric',
            'surface' => 'nullable|numeric',
            'type' => 'required|string|max:100',
            'transaction_type' => 'required|string|in:vente,location',
            'localisation' => 'required|string|max:255',
            'quartier' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:10240', // 10MB
            'statut' => 'required|string|in:disponible,vendu,en_attente,loué',
            'user_id' => 'required|exists:users,id', // agent assigné
            'gps_lat' => 'nullable|numeric',
            'gps_lng' => 'nullable|numeric',
        ]);

        // Vérifier que l'agent est actif
        $agent = \App\Models\User::where('id', $data['user_id'])->where('role', 'agent')->where('active', true)->first();
        if (! $agent) {
            return back()->withErrors(['user_id' => "L'agent assigné doit être actif."])->withInput();
        }

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $path = $image->store('biens', 'public'); // stocke dans storage/app/public/biens
            $data['image'] = $path;
        }

        // optional gps fields
        if ($request->filled('gps_lat')) {
            $data['gps_lat'] = $request->input('gps_lat');
        }
        if ($request->filled('gps_lng')) {
            $data['gps_lng'] = $request->input('gps_lng');
        }
        if ($request->filled('surface')) {
            $data['surface'] = $request->input('surface');
        }

        Bien::create($data);

        return redirect()
            ->route('admin.biens.index')
            ->with('success', 'Bien créé avec succès.');
    }
}
