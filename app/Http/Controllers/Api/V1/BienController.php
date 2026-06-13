<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\BienPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class BienController extends Controller
{
    public function index(Request $request)
    {
        $query = Bien::with(['photos', 'agent'])->filtered($request);

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $biens = $query->orderBy('created_at', 'desc')->paginate(15);

        return response()->json($biens);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if (! in_array($user->role, ['agent', 'admin'])) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($request->has('transaction') && ! $request->has('transaction_type')) {
            $request->merge(['transaction_type' => $request->input('transaction')]);
        }

        if ($request->has('transaction_type')) {
            $request->merge(['transaction_type' => strtolower($request->input('transaction_type'))]);
        }

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'prix' => 'required|numeric|min:0',
            'surface' => 'nullable|numeric|min:0',
            'type' => ['required', Rule::in(['Appartement', 'Villa', 'Bureau', 'Terrain', 'Commerce'])],
            'transaction_type' => ['required', Rule::in(['vente', 'location'])],
            'statut' => ['required', Rule::in([
                'Disponible', 'Réservé', 'Vendu-Loué', 'Archivé',
                'disponible', 'réservé', 'vendu', 'loué', 'archivé', 'en_attente',
            ])],
            'quartier' => 'nullable|string|max:255',
            'localisation' => 'nullable|string|max:255',
            'gps_lat' => 'nullable|numeric',
            'gps_lng' => 'nullable|numeric',
            'photos.*' => 'nullable|image|max:4096',
        ]);

        $bien = Bien::create(array_merge($validated, [
            'user_id' => $user->id,
        ]));

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('bien_photos', 'public');
                BienPhoto::create([
                    'bien_id' => $bien->id,
                    'path' => $path,
                ]);
            }
        }

        return response()->json($bien->load(['photos', 'agent']), 201);
    }

    public function show(Bien $bien)
    {
        return response()->json($bien->load(['photos', 'agent']));
    }

    public function storePhotos(Request $request, Bien $bien)
    {
        $user = Auth::user();
        if ($bien->user_id !== $user->id && $user->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'photos' => 'required|array',
            'photos.*' => 'image|max:4096',
        ]);

        $files = [];
        foreach ($request->file('photos') as $photo) {
            $path = $photo->store('bien_photos', 'public');
            $photoRecord = BienPhoto::create([
                'bien_id' => $bien->id,
                'path' => $path,
            ]);
            $files[] = $photoRecord;
        }

        return response()->json(['photos' => $files], 201);
    }
}
