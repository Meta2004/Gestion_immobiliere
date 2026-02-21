<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-6">
                <div>
                    <h2 class="text-3xl font-black text-slate-800 tracking-tight uppercase italic">
                        Flux des <span class="text-blue-600">Demandes</span>
                    </h2>
                    <p class="text-slate-500 font-medium mt-1">Surveillez les interactions et les intentions d'achat en temps réel.</p>
                </div>
                
                <div class="flex gap-4">
                    <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-3">
                        <div class="p-2 bg-amber-50 rounded-lg">
                            <i class="fas fa-clock text-amber-500"></i>
                        </div>
                        <div>
                            <span class="block text-[10px] font-black uppercase text-slate-400">À traiter</span>
                            <span class="text-lg font-black text-slate-700">{{ $demandes->where('statut', 'en_attente')->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-separate border-spacing-0">
                        <thead>
                            <tr class="bg-slate-50/50">
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest">Client & Contact</th>
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest">Bien Concerné</th>
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest text-center">État du dossier</th>
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest text-center">Date d'émission</th>
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($demandes as $demande)
                            <tr class="group hover:bg-slate-50/50 transition-all duration-200">
                                <td class="px-8 py-5">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-black text-sm border border-blue-100">
                                            {{ substr($demande->client->name ?? '?', 0, 1) }}
                                        </div>
                                        <div class="ml-4">
                                            <p class="font-bold text-slate-800 leading-none">{{ optional($demande->client)->name }}</p>
                                            <p class="text-[10px] font-medium text-slate-400 mt-1 uppercase tracking-tighter italic">Compte Client</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-8 py-5">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-bold text-slate-700 truncate max-w-[200px]">{{ optional($demande->bien)->titre }}</span>
                                        <span class="text-[10px] font-black text-blue-500 bg-blue-50 px-2 py-0.5 rounded w-max mt-1 uppercase">
                                            {{ optional($demande->bien)->type }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-8 py-5 text-center">
                                    @php
                                        $statusStyles = match($demande->statut) {
                                            'acceptee' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                            'refusee' => 'bg-red-50 text-red-600 border-red-100',
                                            'en_attente' => 'bg-amber-50 text-amber-600 border-amber-100',
                                            default => 'bg-slate-50 text-slate-500 border-slate-100',
                                        };
                                    @endphp
                                    <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase border {{ $statusStyles }}">
                                        {{ str_replace('_', ' ', $demande->statut) }}
                                    </span>
                                </td>

                                <td class="px-8 py-5 text-center">
                                    <div class="flex flex-col items-center">
                                        <span class="text-sm font-bold text-slate-600">{{ $demande->created_at->format('d M Y') }}</span>
                                        <span class="text-[10px] text-slate-400 font-medium italic">{{ $demande->created_at->locale('fr')->diffForHumans() }}</span>
                                    </div>
                                </td>

                                

                                <td class="px-8 py-5 text-right whitespace-nowrap">
                                    <div class="flex justify-end items-center gap-3">
                                        <a href="{{ route('admin.demandes.show', $demande) }}" 
                                        class="inline-flex items-center gap-2 px-4 py-2 bg-amber-50 text-amber-600 rounded-xl font-bold text-xs uppercase tracking-wider hover:bg-amber-600 hover:text-white transition-all duration-200 border border-amber-100 shadow-sm">
                                            <i class="fas fa-eye text-sm"></i>
                                            <span class="hidden lg:inline">Détails de la demande</span>
                                        </a>
                                    </div>
                                </td>

                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100">
                    {{ $demandes->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>