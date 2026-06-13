<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'client');

        if ($request->filled('agent_id')) {
            $query->where('referent_agent_id', $request->agent_id);
        }

        if ($request->filled('budget_min')) {
            $query->where('budget', '>=', $request->budget_min);
        }

        if ($request->filled('budget_max')) {
            $query->where('budget', '<=', $request->budget_max);
        }

        if ($request->filled('preferences')) {
            $query->where('preferences', 'like', '%'.$request->preferences.'%');
        }

        $clients = $query->with([
            'referentAgent',
            'visitesAsClient.bien',
            'transactionsAsClient.bien',
        ])->paginate(20);

        return response()->json($clients);
    }
}
