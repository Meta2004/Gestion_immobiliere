@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50/50 py-12 font-sans">
    <div class="max-w-6xl mx-auto px-6">

        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-6">
            <div>
                <h2 class="text-4xl font-black text-slate-900 tracking-tight italic">Journal des <span class="text-blue-600">Transactions</span></h2>
                <p class="text-slate-500 font-medium mt-2">Suivez vos performances et les mouvements de votre portefeuille.</p>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="hidden lg:flex bg-white px-5 py-3 rounded-2xl shadow-sm border border-slate-100 items-center gap-3">
                    <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black uppercase text-slate-400 leading-none">Total Volume</p>
                        <p class="text-lg font-black text-slate-900">{{ number_format($transactions->sum('montant'), 0, ',', ' ') }} <span class="text-[10px]">FCFA</span></p>
                    </div>
                </div>
                
                <a href="{{ route('agent.transactions.create') }}" class="inline-flex items-center px-6 py-4 bg-slate-900 text-white rounded-2xl font-black shadow-xl shadow-slate-200 hover:bg-blue-600 hover:-translate-y-1 transition-all duration-300">
                    <i class="fas fa-plus-circle mr-2"></i> Nouveau Dossier
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-8 flex items-center p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-r-2xl shadow-sm animate-pulse">
                <i class="fas fa-check-circle mr-3"></i>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-8 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Bien & Localisation</th>
                            <th class="px-8 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Client</th>
                            <th class="px-8 py-5 text-center text-[10px] font-black text-slate-400 uppercase tracking-widest">Type</th>
                            <th class="px-8 py-5 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest">Montant</th>
                            <th class="px-8 py-5 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest">Date</th>
                            <th class="px-8 py-5 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($transactions as $transaction)
                            <tr class="hover:bg-blue-50/30 transition-colors group">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-2xl bg-slate-100 overflow-hidden flex-shrink-0 group-hover:scale-110 transition-transform">
                                            @if($transaction->bien && $transaction->bien->image)
                                                <img src="{{ asset('storage/'.$transaction->bien->image) }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-slate-300"><i class="fas fa-image"></i></div>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-black text-slate-900 leading-tight">{{ $transaction->bien->titre ?? 'Bien archivé' }}</div>
                                            <div class="text-xs text-slate-400 mt-1 flex items-center">
                                                <i class="fas fa-map-marker-alt text-blue-400 mr-1 text-[10px]"></i>
                                                {{ $transaction->bien->localisation ?? '-' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex flex-col">
                                        <span class="font-bold text-slate-700 text-sm">{{ $transaction->client->name ?? 'Client Inconnu' }}</span>
                                        <span class="text-[11px] text-slate-400 tracking-tighter">{{ $transaction->client->email ?? '-' }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-center">
                                    <span class="px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-tighter 
                                        {{ $transaction->type === 'vente' ? 'bg-amber-100 text-amber-700' : 'bg-purple-100 text-purple-700' }}">
                                        {{ $transaction->type }}
                                    </span>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <div class="font-black text-slate-900">{{ number_format($transaction->montant, 0, ',', ' ') }}</div>
                                    <div class="text-[10px] font-bold text-blue-600 italic">FCFA</div>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <div class="inline-flex items-center px-3 py-1 bg-slate-100 rounded-lg text-xs font-bold text-slate-500">
                                        <i class="far fa-calendar-alt mr-2 text-blue-400"></i>
                                        {{ $transaction->date_transaction->format('d M Y') }}
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-right whitespace-nowrap">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('agent.transactions.edit', $transaction) }}" class="inline-flex items-center px-3 py-1.5 bg-amber-50 text-amber-600 rounded-lg text-xs font-bold hover:bg-amber-600 hover:text-white transition-colors border border-amber-100">
                                            <i class="fas fa-edit mr-1"></i> Modifier
                                        </a>
                                        <a href="{{ route('transactions.facture', $transaction) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg text-xs font-bold hover:bg-blue-600 hover:text-white transition-colors border border-blue-100">
                                            <i class="fas fa-file-invoice mr-1"></i> Facture
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-8 py-20 text-center">
                                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-200">
                                        <i class="fas fa-receipt text-3xl"></i>
                                    </div>
                                    <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">Aucun mouvement enregistré</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection