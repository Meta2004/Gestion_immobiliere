<?php

namespace App\Http\Controllers;

use App\Models\Bien;
use Illuminate\Http\Request;

class BienController extends Controller
{
    /**
     * Affiche la liste des biens (public)
     */
    public function index(Request $request)
    {
        $biens = Bien::query()
            ->where('statut', 'disponible')
            ->filtered($request)
            ->with(['photos', 'agent'])
            ->orderBy('created_at', 'desc')
            ->paginate(12)
            ->withQueryString();

        return view('biens.index', compact('biens'));
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show(Bien $bien)
    {
        return view('biens.show', ['bien' => $bien->load(['photos', 'agent'])]);
    }
}
