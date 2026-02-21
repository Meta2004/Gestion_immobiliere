<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-6">
                <div>
                    <h2 class="text-3xl font-black text-slate-800 tracking-tight italic">
                        Mes <span class="text-blue-600">Visites & Missions</span>
                    </h2>
                    <p class="text-slate-500 font-medium">Gérez votre emploi du temps et validez vos rendez-vous terminés.</p>
                </div>

                <a href="{{ route('agent.visites.create') }}" 
                   class="group flex items-center gap-3 bg-slate-900 text-white px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-blue-600 hover:scale-[1.02] active:scale-95 transition-all shadow-xl shadow-slate-200">
                    <div class="h-6 w-6 bg-blue-500 rounded-lg flex items-center justify-center group-hover:bg-white group-hover:text-blue-600 transition-colors">
                        <i class="fas fa-plus"></i>
                    </div>
                    Programmer une visite
                </a>
            </div>

            {{-- SECTION : PRIORITÉS (Demandes à planifier) --}}
            @if(isset($demandes_a_planifier) && $demandes_a_planifier->count())
            <div class="mb-12 relative">
                <div class="flex items-center gap-3 mb-4 ml-2">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-blue-500"></span>
                    </span>
                    <h3 class="text-sm font-black uppercase tracking-widest text-slate-400">Demandes en attente de planification</h3>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    @foreach($demandes_a_planifier as $demande)
                    <div class="bg-blue-600 rounded-[2rem] p-6 shadow-xl shadow-blue-100 flex items-center justify-between group overflow-hidden relative">
                        <i class="fas fa-paper-plane absolute -right-4 -bottom-4 text-blue-500 text-7xl opacity-20 group-hover:rotate-12 transition-transform"></i>
                        
                        <div class="relative z-10">
                            <h4 class="text-white font-black text-lg leading-tight mb-1">{{ $demande->bien->titre ?? 'Bien inconnu' }}</h4>
                            <div class="flex items-center gap-3 text-blue-100 text-xs font-bold uppercase tracking-wider">
                                <span>{{ $demande->client->name ?? 'Client anonyme' }}</span>
                                <span class="h-1 w-1 bg-blue-300 rounded-full"></span>
                                <span class="line-clamp-1 max-w-[150px] italic opacity-80">"{{ $demande->message }}"</span>
                            </div>
                        </div>

                        <a href="{{ route('agent.visites.create', ['demande_id' => $demande->id]) }}" 
                        class="relative z-10 bg-white text-blue-600 px-5 py-3 rounded-xl font-black text-[10px] uppercase tracking-tighter hover:bg-slate-900 hover:text-white transition-all">
                            Planifier maintenant
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="bg-white p-4 rounded-[2rem] shadow-sm border border-slate-100 mb-8">
                <form method="GET" class="flex flex-wrap items-center gap-4">
                    <div class="relative flex-1 min-w-[200px]">
                        <input type="text" name="q" placeholder="Rechercher un bien ou client..." value="{{ request('q') }}" 
                               class="w-full bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-600 focus:ring-2 focus:ring-blue-500 py-3 pl-10">
                        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1-2 text-slate-300 text-xs"></i>
                    </div>

                    <select name="statut" class="bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-600 focus:ring-2 focus:ring-blue-500 py-3 pr-10">
                        <option value="">Tous les statuts</option>
                        <option value="planifiée" {{ request('statut')=='planifiée'?'selected':'' }}>Planifiée</option>
                        <option value="effectuée" {{ request('statut')=='effectuée'?'selected':'' }}>Effectuée</option>
                        <option value="annulée" {{ request('statut')=='annulée'?'selected':'' }}>Annulée</option>
                    </select>

                    <div class="flex items-center gap-2 bg-slate-50 rounded-xl px-3">
                        <i class="far fa-calendar text-slate-300"></i>
                        <input type="date" name="from" value="{{ request('from') }}" class="bg-transparent border-none text-xs font-bold text-slate-600 focus:ring-0">
                        <span class="text-slate-300 text-xs">au</span>
                        <input type="date" name="to" value="{{ request('to') }}" class="bg-transparent border-none text-xs font-bold text-slate-600 focus:ring-0">
                    </div>

                    <button class="bg-slate-900 text-white px-6 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-blue-600 transition-all">
                        Filtrer
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-separate border-spacing-0">
                        <thead>
                            <tr class="bg-slate-50/50">
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest">Détails de la mission</th>
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest text-center">Date & Heure</th>
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest text-center">État</th>
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest text-right">Gestion</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($visites as $v)
                            <tr class="group hover:bg-slate-50/50 transition-all">
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-4">
                                        <div class="h-10 w-10 bg-slate-100 rounded-xl flex items-center justify-center text-slate-400 group-hover:bg-blue-50 group-hover:text-blue-500 transition-colors">
                                            <i class="fas fa-home text-sm"></i>
                                        </div>
                                        <div>
                                            <span class="block font-bold text-slate-800">{{ $v->bien->titre ?? '-' }}</span>
                                            <span class="text-xs font-medium text-slate-400">Client : {{ $v->client->name ?? '-' }}</span>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-8 py-5 text-center">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-black text-slate-700">{{ optional($v->date_visite)->format('d/m/Y') }}</span>
                                        <span class="text-[10px] font-bold text-blue-500 uppercase tracking-tighter">{{ optional($v->date_visite)->format('H:i') }}</span>
                                    </div>
                                </td>

                                <td class="px-8 py-5 text-center">
                                    <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase border 
                                        {{ $v->statut === 'effectuée' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : '' }}
                                        {{ $v->statut === 'planifiée' ? 'bg-blue-50 text-blue-600 border-blue-100' : '' }}
                                        {{ $v->statut === 'annulée' ? 'bg-rose-50 text-rose-600 border-rose-100' : '' }}">
                                        {{ $v->statut }}
                                    </span>
                                </td>

                                <td class="px-8 py-5 text-right whitespace-nowrap">
                                    <div class="flex justify-end items-center gap-2">
                                        @if($v->statut === 'planifiée')
                                            <form action="{{ route('agent.visites.update', $v) }}" method="POST" class="inline">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="statut" value="effectuée">
                                                <button type="submit" onclick="return confirm('Confirmer la visite ?')"
                                                        class="flex items-center gap-2 px-4 py-2 bg-emerald-500 text-white rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-emerald-600 transition-all shadow-lg shadow-emerald-100">
                                                    <i class="fas fa-check"></i>
                                                    Valider
                                                </button>
                                            </form>
                                        @endif

                                        @if($v->statut !== 'effectuée')
                                            <a href="{{ route('agent.visites.edit', $v) }}" class="p-2.5 bg-white border border-slate-100 text-slate-400 rounded-xl hover:bg-slate-900 hover:text-white transition-all shadow-sm">
                                                <i class="fas fa-edit text-xs"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-8 py-20 text-center text-slate-400 italic font-medium">
                                    Aucune visite programmée pour le moment.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="mt-8">
                {{ $visites->links() }}
            </div>
        </div>
    </div>
</x-app-layout>