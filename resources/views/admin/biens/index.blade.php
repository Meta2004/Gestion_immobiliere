<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-6">
                <div>
                    <h2 class="text-3xl font-black text-slate-800 tracking-tight italic">
                        Supervision du <span class="text-blue-600">Parc Immobilier</span>
                    </h2>
                    <p class="text-slate-500 font-medium text-sm">Contrôlez l'inventaire global et les performances des agents.</p>
                </div>
                
                <div class="flex items-center gap-4">
                    <div class="bg-white p-2 rounded-2xl shadow-sm border border-slate-100 flex gap-2">
                        <div class="px-4 py-2 bg-blue-50 rounded-xl text-center">
                            <span class="block text-[10px] font-black text-blue-400 uppercase tracking-widest">Total</span>
                            <span class="text-xl font-black text-blue-700">{{ $biens->total() }}</span>
                        </div>
                    </div>

                    <a href="{{ route('admin.biens.create') }}" 
                       class="group flex items-center gap-3 bg-slate-900 text-white px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-blue-600 hover:scale-[1.02] active:scale-95 transition-all shadow-xl shadow-slate-200">
                        <div class="h-6 w-6 bg-blue-500 rounded-lg flex items-center justify-center group-hover:bg-white group-hover:text-blue-600 transition-colors">
                            <i class="fas fa-plus"></i>
                        </div>
                        Ajouter un bien
                    </a>
                </div>
            </div>

            <div class="bg-white p-4 rounded-[2rem] shadow-sm border border-slate-100 mb-8">
                <form method="GET" class="flex flex-wrap items-center gap-4">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-filter text-slate-300 ml-2"></i>
                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest">Statut :</label>
                        <select name="statut" class="bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-600 focus:ring-2 focus:ring-blue-500 py-2 pr-10">
                            <option value="">Tous les états</option>
                            <option value="disponible" {{ request('statut')=='disponible' ? 'selected' : '' }}>Disponible</option>
                            <option value="vendu" {{ request('statut')=='vendu' ? 'selected' : '' }}>Vendu</option>
                            <option value="en_attente" {{ request('statut')=='en_attente' ? 'selected' : '' }}>En attente</option>
                        </select>
                    </div>

                    <button class="bg-slate-100 text-slate-600 px-6 py-2 rounded-xl font-black text-xs uppercase tracking-widest hover:bg-slate-200 transition-all">
                        Actualiser
                    </button>

                    @if(request('statut'))
                        <a href="{{ route('admin.biens.index') }}" class="text-slate-400 hover:text-red-500 transition-colors text-sm font-bold">
                            Effacer les filtres
                        </a>
                    @endif
                </form>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-separate border-spacing-0">
                        <thead>
                            <tr class="bg-slate-50/50">
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest">Description du Bien</th>
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest">Localisation</th>
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest">Agent Responsable</th>
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest text-center">Valeur</th>
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest text-center">État</th>
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($biens as $bien)
                            <tr class="group hover:bg-slate-50/50 transition-all">
                                <td class="px-8 py-5">
                                    <div class="flex flex-col">
                                        <span class="font-bold text-slate-800 group-hover:text-blue-600 transition-colors">{{ $bien->titre }}</span>
                                        <span class="text-[10px] font-medium text-slate-400 uppercase tracking-tighter"></span>
                                    </div>
                                </td>

                                <td class="px-8 py-5">
                                    <span class="text-sm text-slate-700">{{ $bien->localisation ?? 'Non renseignée' }}</span>
                                </td>

                                <td class="px-8 py-5">
                                    @if($bien->agent)
                                        <div class="flex items-center gap-2 bg-slate-100 w-max px-3 py-1 rounded-full border border-slate-200">
                                            <div class="h-5 w-5 rounded-full bg-blue-500 flex items-center justify-center text-[10px] text-white font-black">
                                                {{ substr($bien->agent->name, 0, 1) }}
                                            </div>
                                            <span class="text-sm font-bold text-slate-600">{{ $bien->agent->name }}</span>
                                        </div>
                                    @else
                                        <span class="text-xs italic text-slate-300">Non assigné</span>
                                    @endif
                                </td>

                                <td class="px-8 py-5 text-center">
                                    <span class="text-sm font-black text-slate-700">
                                        {{ number_format($bien->prix, 0, ',', ' ') }} FCFA
                                    </span>
                                </td>

                                <td class="px-8 py-5 text-center">
                                    @php
                                        $statusClass = match($bien->statut) {
                                            'disponible' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                            'vendu' => 'bg-slate-100 text-slate-400 border-slate-200',
                                            'en_attente' => 'bg-amber-50 text-amber-600 border-amber-100',
                                            default => 'bg-gray-50 text-gray-500',
                                        };
                                    @endphp
                                    <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase border {{ $statusClass }}">
                                        {{ $bien->statut }}
                                    </span>
                                </td>

                                <td class="px-8 py-5 text-right whitespace-nowrap">
                                    <div class="flex justify-end items-center gap-3">
                                        @if($bien->statut !== 'vendu')
                                            <a href="{{ route('admin.biens.edit', $bien) }}" 
                                            class="inline-flex items-center gap-2 px-4 py-2 bg-amber-50 text-amber-600 rounded-xl font-bold text-xs uppercase tracking-wider hover:bg-amber-600 hover:text-white transition-all duration-200 border border-amber-100 shadow-sm">
                                                <i class="fas fa-edit text-sm"></i>
                                                <span class="hidden lg:inline">Modifier</span>
                                            </a>
                                        @endif
                                        
                                        <form action="{{ route('admin.biens.destroy', $bien) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    onclick="return confirm('Attention : Cette action est irréversible. Supprimer ?')"
                                                    class="inline-flex items-center gap-2 px-4 py-2 bg-red-50 text-red-600 rounded-xl font-bold text-xs uppercase tracking-wider hover:bg-red-600 hover:text-white transition-all duration-200 border border-red-100 shadow-sm">
                                                <i class="fas fa-trash-alt text-sm"></i>
                                                <span class="hidden lg:inline">Supprimer</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100">
                    {{ $biens->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>