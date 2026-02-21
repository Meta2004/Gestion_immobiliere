<?php

namespace App\Http\Controllers;

use App\Models\Bien;
use Illuminate\Http\Request;

class BienController extends Controller
{
    /**
     * Affiche la liste des biens (public)
     */
    public function index()
    {
        $biens = Bien::where('statut', 'disponible')->orderBy('created_at', 'desc')->paginate(12);
        return view('biens.index', compact('biens'));
    }
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Bien  $bien
     * @return \Illuminate\Http\Response
     */
    public function show(Bien $bien)
    {
        return view('biens.show', compact('bien'));
    }
}
