<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();
        if (! in_array($user->role, ['agent', 'admin'])) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($request->has('type')) {
            $request->merge(['type' => strtolower($request->input('type'))]);
        }

        $validated = $request->validate([
            'bien_id' => 'required|exists:biens,id',
            'client_id' => 'required|exists:users,id',
            'agent_id' => 'required|exists:users,id',
            'type' => ['required', 'in:vente,location'],
            'montant' => 'required|numeric|min:0',
            'commission_agence' => 'required|numeric|min:0',
            'documents.*' => 'nullable|file|max:10240',
        ]);

        $bien = Bien::findOrFail($validated['bien_id']);
        if ($bien->statut === 'Archivé') {
            return response()->json(['message' => 'Ce bien ne peut pas être vendu ou loué.'], 422);
        }

        $transaction = DB::transaction(function () use ($validated, $bien) {
            $storedDocs = [];
            if (request()->hasFile('documents')) {
                foreach (request()->file('documents') as $document) {
                    $path = $document->store('transaction_documents', 'public');
                    $storedDocs[] = [
                        'path' => $path,
                        'name' => $document->getClientOriginalName(),
                    ];
                }
            }

            $transaction = Transaction::create([
                'bien_id' => $validated['bien_id'],
                'client_id' => $validated['client_id'],
                'agent_id' => $validated['agent_id'],
                'type' => $validated['type'],
                'montant' => $validated['montant'],
                'commission_agence' => $validated['commission_agence'],
                'date_transaction' => now(),
                'documents' => $storedDocs,
            ]);

            $bien->update(['statut' => $validated['type'] === 'vente' ? 'Vendu-Loué' : 'Vendu-Loué']);

            return $transaction;
        });

        return response()->json($transaction->load(['bien', 'client', 'agent']), 201);
    }
}
