<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionInvoiceController extends Controller
{
    /**
     * Display the transaction invoice.
     */
    public function show(Transaction $transaction)
    {
        $user = auth()->user();

        // Check authorization: Admin, the managing Agent, or the buying Client
        if ($user->role === 'admin' || 
            ($user->role === 'agent' && $transaction->agent_id === $user->id) || 
            ($user->role === 'client' && $transaction->client_id === $user->id)) {

            $transaction->load(['bien', 'client', 'agent']);

            return view('transactions.facture', compact('transaction'));
        }

        abort(403, 'Accès non autorisé à cette facture.');
    }
}
