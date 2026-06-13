@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 py-12">
    <div class="max-w-xl mx-auto px-6">
        <h2 class="text-2xl font-black mb-8 text-blue-900">Modifier la transaction #{{ $transaction->id }}</h2>

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-100 text-red-800 rounded-xl">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('agent.transactions.update', $transaction) }}" class="space-y-8">
            @csrf
            @method('PATCH')

            <div class="space-y-2">
                <label class="text-xs font-black uppercase text-slate-400 tracking-widest">Bien concerné</label>
                <select name="bien_id" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700">
                    @foreach($biens as $bien)
                        <option value="{{ $bien->id }}" @if($transaction->bien_id == $bien->id) selected @endif>
                            {{ $bien->titre }} — {{ $bien->localisation }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-black uppercase text-slate-400 tracking-widest">Client</label>
                <select name="client_id" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700">
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" @if($transaction->client_id == $client->id) selected @endif>
                            {{ $client->name }} ({{ $client->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-black uppercase text-slate-400 tracking-widest">Type de transaction</label>
                <select name="type" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700">
                    <option value="vente" @if($transaction->type == 'vente') selected @endif>Vente</option>
                    <option value="location" @if($transaction->type == 'location') selected @endif>Location</option>
                </select>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-black uppercase text-slate-400 tracking-widest">Montant</label>
                <input type="number" name="montant" value="{{ old('montant', $transaction->montant) }}" min="0" step="1" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700">
            </div>

            <div class="space-y-2">
                <label class="text-xs font-black uppercase text-slate-400 tracking-widest">Commission Agence (FCFA)</label>
                <input type="number" name="commission_agence" value="{{ old('commission_agence', $transaction->commission_agence) }}" min="0" step="1" required class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700">
            </div>

            <div class="flex items-center justify-between gap-4 mt-8">
                <a href="{{ route('agent.transactions.list') }}" class="text-slate-400 font-bold hover:text-slate-600 transition-colors">
                    Annuler
                </a>
                <button type="submit" class="bg-blue-600 text-white px-10 py-4 rounded-2xl font-black shadow-xl shadow-blue-200 hover:bg-blue-700 hover:scale-[1.02] active:scale-95 transition-all flex items-center gap-3">
                    <span>Enregistrer</span>
                    <i class="fas fa-save"></i>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
