@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 py-12">
    <div class="max-w-3xl mx-auto px-6">
        
        <a href="{{ route('agent.transactions.list') }}" class="inline-flex items-center text-sm font-bold text-slate-400 hover:text-primary transition-colors mb-6">
            <i class="fas fa-arrow-left mr-2"></i> Retour aux transactions
        </a>

        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 overflow-hidden border border-slate-100">
            <div class="bg-slate-900 p-8 md:p-10 text-white relative">
                <div class="relative z-10">
                    <h2 class="text-3xl font-black tracking-tight">Nouvelle <span class="text-blue-400">Transaction</span></h2>
                    <p class="text-slate-400 mt-2 font-medium">Enregistrez une vente ou une location en quelques clics.</p>
                </div>
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 rounded-full -mr-16 -mt-16 blur-3xl"></div>
            </div>

            <form method="POST" action="{{ route('agent.transactions.store') }}" class="p-8 md:p-10 space-y-8">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest flex items-center gap-2">
                            <i class="fas fa-user-circle text-blue-500"></i> Client concerné
                        </label>
                        <select name="client_id" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700">
                            <option value="" disabled selected>Choisir un client...</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest flex items-center gap-2">
                            <i class="fas fa-tag text-blue-500"></i> Nature du contrat
                        </label>
                        <div class="flex gap-2 p-1 bg-slate-50 rounded-2xl">
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="type" value="vente" class="hidden peer" checked>
                                <div class="text-center py-2 rounded-xl font-bold text-sm peer-checked:bg-white peer-checked:text-blue-600 peer-checked:shadow-sm text-slate-500 transition-all">
                                    Vente
                                </div>
                            </label>
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="type" value="location" class="hidden peer">
                                <div class="text-center py-2 rounded-xl font-bold text-sm peer-checked:bg-white peer-checked:text-blue-600 peer-checked:shadow-sm text-slate-500 transition-all">
                                    Location
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-black uppercase text-slate-400 tracking-widest flex items-center gap-2">
                        <i class="fas fa-home text-blue-500"></i> Sélectionner les biens
                    </label>
                    <p class="text-xs text-slate-400 mb-2 italic">Maintenez Ctrl (ou Cmd) pour sélectionner plusieurs biens.</p>
                    <select name="biens[]" multiple class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-4 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-medium text-slate-700 h-48 scrollbar-thin scrollbar-thumb-slate-200">
                        @foreach($biens as $bien)
                            <option value="{{ $bien->id }}" class="py-2 px-2 rounded-lg hover:bg-blue-50">
                                {{ strtoupper($bien->description) }} — {{ $bien->localisation }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <hr class="border-slate-100">

                <div class="flex items-center justify-between gap-4">
                    <button type="reset" class="text-slate-400 font-bold hover:text-slate-600 transition-colors">
                        Réinitialiser
                    </button>
                    <button type="submit" class="bg-blue-600 text-white px-10 py-4 rounded-2xl font-black shadow-xl shadow-blue-200 hover:bg-blue-700 hover:scale-[1.02] active:scale-95 transition-all flex items-center gap-3">
                        <span>Valider la transaction</span>
                        <i class="fas fa-check-circle"></i>
                    </button>
                </div>
            </form>
        </div>

        <div class="mt-8 p-6 bg-amber-50 rounded-3xl border border-amber-100 flex gap-4">
            <div class="text-amber-500 text-xl"><i class="fas fa-info-circle"></i></div>
            <p class="text-sm text-amber-700 leading-relaxed">
                <strong>Note :</strong> La validation de cette transaction modifiera automatiquement le statut des biens sélectionnés en "Vendu" ou "Loué". Assurez-vous d'avoir vérifié les documents du client.
            </p>
        </div>
    </div>
</div>
@endsection