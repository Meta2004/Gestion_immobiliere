<?php

namespace App\Http\Controllers;

use App\Models\Visite;
use Illuminate\Http\Request;

class ClientVisiteController extends Controller
{
    public function index()
    {
        $client = auth()->user();
        $visites = Visite::with(['agent','bien'])->where('client_id', $client->id)->latest()->paginate(20);
        return view('client.visites.index', compact('visites'));
    }

    public function show(Visite $visite)
    {
        $client = auth()->user();
        if($visite->client_id !== $client->id){
            abort(403);
        }
        return view('client.visites.show', compact('visite'));
    }
}
