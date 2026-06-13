<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-6">
                <div>
                    <h2 class="text-3xl font-black text-slate-800 tracking-tight italic">
                        Registre des <span class="text-blue-600">Transactions</span>
                    </h2>
                    <p class="text-slate-500 font-medium">Historique complet des ventes et des locations conclues.</p>
                </div>
                
                <div class="flex gap-4">
                    <div class="bg-white p-4 rounded-3xl shadow-sm border border-slate-100 flex items-center gap-4">
                        <div class="h-12 w-12 bg-blue-600 rounded-2xl flex items-center justify-center text-white shadow-inner">
                            <i class="fas fa-wallet text-xl"></i>
                        </div>
                        <div>
                            <span class="block text-[10px] font-black uppercase text-slate-400 tracking-widest">Volume Total</span>
                            <span class="text-xl font-black text-slate-800">
                                {{ number_format($transactions->sum('montant'), 0, ',', ' ') }} <span class="text-xs text-slate-400">FCFA</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-separate border-spacing-0">
                        <thead>
                            <tr class="bg-slate-50/50">
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest">Bien Immobilier</th>
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest">Parties (Client/Agent)</th>
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest text-center">Type</th>
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest text-center">Montant</th>
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest text-center">Date</th>
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($transactions as $tx)
                            <tr class="group hover:bg-slate-50/50 transition-all duration-200">
                                <td class="px-8 py-5">
                                    <div class="flex flex-col">
                                        <span class="font-bold text-slate-800 group-hover:text-blue-600 transition-colors">{{ optional($tx->bien)->titre }}</span>
                                        <span class="text-[10px] font-medium text-slate-400 uppercase tracking-tighter"></span>
                                    </div>
                                </td>

                                <td class="px-8 py-5">
                                    <div class="flex flex-col gap-1">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-user-circle text-slate-300 text-xs"></i>
                                            <span class="text-xs font-bold text-slate-600">{{ optional($tx->client)->name }}</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-user-tie text-blue-300 text-xs"></i>
                                            <span class="text-[11px] font-medium text-slate-400">{{ optional($tx->agent)->name }}</span>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-8 py-5 text-center">
                                    @php
                                        $typeColor = $tx->type === 'vente' ? 'bg-purple-50 text-purple-600 border-purple-100' : 'bg-blue-50 text-blue-600 border-blue-100';
                                    @endphp
                                    <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase border {{ $typeColor }}">
                                        {{ $tx->type }}
                                    </span>
                                </td>

                                <td class="px-8 py-5 text-center">
                                    <span class="text-sm font-black text-slate-800">
                                        {{ number_format($tx->montant, 0, ',', ' ') }}
                                    </span>
                                    <span class="text-[10px] font-bold text-emerald-600 ml-1 italic">FCFA</span>
                                </td>

                                <td class="px-8 py-5 text-center">
                                    <div class="inline-flex flex-col items-center bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-100">
                                        <span class="text-xs font-black text-slate-700">{{ $tx->date_transaction->format('d M') }}</span>
                                        <span class="text-[10px] font-bold text-slate-400 tracking-tighter">{{ $tx->date_transaction->format('Y') }}</span>
                                    </div>
                                </td>

                                <td class="px-8 py-5 text-right whitespace-nowrap">
                                    <div class="flex justify-end items-center gap-3">
                                        <a href="{{ route('admin.transactions.show', $tx) }}" 
                                        class="inline-flex items-center gap-2 px-4 py-2 bg-amber-50 text-amber-600 rounded-xl font-bold text-xs uppercase tracking-wider hover:bg-amber-600 hover:text-white transition-all duration-200 border border-amber-100 shadow-sm">
                                            <i class="fas fa-eye text-sm"></i>
                                            <span class="hidden lg:inline">Détails</span>
                                        </a>
                                        <a href="{{ route('transactions.facture', $tx) }}" target="_blank"
                                        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 text-blue-600 rounded-xl font-bold text-xs uppercase tracking-wider hover:bg-blue-600 hover:text-white transition-all duration-200 border border-blue-100 shadow-sm">
                                            <i class="fas fa-file-invoice text-sm"></i>
                                            <span class="hidden lg:inline">Facture</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>