<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-6">
                <div class="flex items-center gap-6">
                    <div class="h-20 w-20 rounded-[2rem] bg-slate-900 flex items-center justify-center text-3xl text-white font-black shadow-2xl shadow-slate-300">
                        {{ substr($client->name, 0, 1) }}
                    </div>
                    <div>
                        <nav class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">
                            <a href="{{ route('agent.clients') }}" class="hover:text-blue-600 transition-colors">Portefeuille Clients</a>
                            <i class="fas fa-chevron-right text-[8px]"></i>
                            <span class="text-slate-600">Fiche Historique</span>
                        </nav>
                        <h2 class="text-4xl font-black text-slate-800 tracking-tight italic">
                            {{ $client->name }}
                        </h2>
                        <p class="text-slate-500 font-medium italic text-sm">Membre depuis le {{ $client->created_at->format('d/m/Y') }}</p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <div class="bg-white px-6 py-3 rounded-2xl border border-slate-100 shadow-sm">
                        <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Activités</span>
                        <span class="text-xl font-black text-slate-800">{{ $transactions->count() }}</span>
                    </div>
                    <div class="bg-blue-600 px-6 py-3 rounded-2xl shadow-lg shadow-blue-100">
                        <span class="block text-[10px] font-black text-blue-200 uppercase tracking-widest mb-1">Statut</span>
                        <span class="text-sm font-bold text-white uppercase">Client Actif</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-8">
                <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between bg-slate-50/50">
                        <h3 class="text-xs font-black uppercase tracking-[0.2em] text-slate-400">Flux des transactions & contrats</h3>
                        <i class="fas fa-exchange-alt text-slate-300"></i>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-separate border-spacing-0">
                            <thead>
                                <tr>
                                    <th class="px-8 py-5 text-[10px] font-black uppercase text-slate-400 tracking-widest">Type d'acte</th>
                                    <th class="px-8 py-5 text-[10px] font-black uppercase text-slate-400 tracking-widest">Désignation du bien</th>
                                    <th class="px-8 py-5 text-[10px] font-black uppercase text-slate-400 tracking-widest text-right">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($transactions as $transaction)
                                <tr class="group hover:bg-slate-50/50 transition-all">
                                    
                                    <td class="px-8 py-5">
                                        @php
                                            $typeStyles = match($transaction->type) {
                                                'vente' => 'text-emerald-600 bg-emerald-50 border-emerald-100',
                                                'location' => 'text-blue-600 bg-blue-50 border-blue-100',
                                                'achat' => 'text-amber-600 bg-amber-50 border-amber-100',
                                                default => 'text-slate-600 bg-slate-50 border-slate-100',
                                            };
                                        @endphp
                                        <span class="px-3 py-1 rounded-full border text-[10px] font-black uppercase tracking-tighter {{ $typeStyles }}">
                                            {{ $transaction->type }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-5">
                                        @if($transaction->bien)
                                        <div class="flex flex-col">
                                            <span class="font-bold text-slate-800">{{ $transaction->bien->type }}</span>
                                            <span class="text-[11px] text-slate-400 flex items-center gap-1 leading-none mt-1">
                                                <i class="fas fa-map-marker-alt text-[9px]"></i>
                                                {{ $transaction->bien->localisation }}
                                            </span>
                                        </div>
                                        @else
                                        <span class="text-xs italic text-slate-300">Bien non répertorié</span>
                                        @endif
                                    </td>
                                    <td class="px-8 py-5 text-right">
                                        <span class="text-xs font-bold text-slate-500">
                                            {{ $transaction->created_at->translatedFormat('d M Y') }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-8 py-20 text-center">
                                        <div class="flex flex-col items-center gap-3">
                                            <div class="h-12 w-12 rounded-full bg-slate-50 flex items-center justify-center text-slate-200 text-xl">
                                                <i class="fas fa-folder-open"></i>
                                            </div>
                                            <p class="text-slate-400 font-bold italic tracking-tight text-sm">Aucun mouvement enregistré pour ce client.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="flex justify-center gap-4">
                    <button onclick="window.print()" class="flex items-center gap-2 px-6 py-3 bg-white border border-slate-200 text-slate-600 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-slate-50 transition-all">
                        <i class="fas fa-print"></i> Exporter l'historique
                    </button>
                    <a href="mailto:{{ $client->email }}" class="flex items-center gap-2 px-6 py-3 bg-slate-900 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-blue-600 transition-all shadow-xl shadow-slate-200">
                        <i class="fas fa-envelope"></i> Contacter le client
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>