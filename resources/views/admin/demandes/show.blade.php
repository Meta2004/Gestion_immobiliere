<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-12">
        <div class="max-w-5xl mx-auto px-6">
            
            <div class="flex items-center justify-between mb-8">
                <a href="{{ route('admin.demandes.index') }}" class="group flex items-center gap-2 text-sm font-bold text-slate-400 hover:text-slate-900 transition-all">
                    <div class="h-8 w-8 rounded-full bg-white shadow-sm border border-slate-200 flex items-center justify-center group-hover:bg-slate-900 group-hover:text-white transition-all">
                        <i class="fas fa-arrow-left text-xs"></i>
                    </div>
                    Retour à la liste
                </a>
                
                <div class="flex gap-3">
                    <span class="px-4 py-2 rounded-2xl bg-white border border-slate-200 text-xs font-black uppercase tracking-widest text-slate-500 shadow-sm">
                        ID Demande : #{{ $demande->id }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-2 space-y-8">
                    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
                        <div class="p-8 md:p-10">
                            <div class="flex items-center justify-between mb-8">
                                <h3 class="text-xl font-black text-slate-800 tracking-tight">Message du <span class="text-blue-600">Client</span></h3>
                                <div class="text-right">
                                    <p class="text-[10px] font-black uppercase text-slate-400 tracking-[0.2em]">Reçue le</p>
                                    <p class="text-sm font-bold text-slate-700">{{ $demande->created_at->format('d M Y à H:i') }}</p>
                                </div>
                            </div>
                            
                            <div class="bg-slate-50 rounded-[2rem] p-8 relative border border-slate-100">
                                <i class="fas fa-quote-left absolute top-6 left-6 text-slate-200 text-4xl"></i>
                                <p class="relative z-10 text-slate-600 leading-relaxed font-medium italic italic">
                                    "{{ $demande->message ?? 'Aucun message particulier n\'a été laissé.' }}"
                                </p>
                            </div>

                            <div class="mt-10 flex items-center gap-6">
                                <div class="flex-1 border-t border-slate-100"></div>
                                <span class="text-[10px] font-black uppercase text-slate-300 tracking-[0.3em]">Fin du message</span>
                                <div class="flex-1 border-t border-slate-100"></div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-900 rounded-[2.5rem] p-8 shadow-2xl shadow-slate-900/20 text-white">
                        <h4 class="text-sm font-black uppercase tracking-widest text-blue-400 mb-6">Actions de supervision</h4>
                        <div class="flex flex-wrap gap-4">
                            @if($demande->statut === 'en_attente')
                                <form action="{{ route('admin.demandes.update', $demande) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="statut" value="acceptee">
                                    <button class="px-6 py-3 bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-emerald-500 hover:text-white transition-all">
                                        <i class="fas fa-check mr-2"></i> Accepter
                                    </button>
                                </form>
                                <form action="{{ route('admin.demandes.update', $demande) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="statut" value="refusee">
                                    <button class="px-6 py-3 bg-red-500/10 border border-red-500/20 text-red-600 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-red-500 hover:text-white transition-all">
                                        <i class="fas fa-times mr-2"></i> Refuser
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="space-y-8">
                    <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100 text-center">
                        <p class="text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] mb-4">Statut Actuel</p>
                        @php
                            $statusColor = match($demande->statut) {
                                'acceptee' => 'bg-emerald-500 text-white shadow-emerald-200',
                                'refusee' => 'bg-red-500 text-white shadow-red-200',
                                'en_attente' => 'bg-amber-400 text-white shadow-amber-200',
                                default => 'bg-slate-500 text-white shadow-slate-200',
                            };
                        @endphp
                        <div class="{{ $statusColor }} inline-block px-8 py-3 rounded-2xl font-black uppercase text-xs tracking-widest shadow-xl">
                            {{ $demande->statut }}
                        </div>
                    </div>

                    <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100">
                        <h4 class="text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] mb-6">Émis par</h4>
                        <div class="flex items-center gap-4 mb-6">
                            <div class="h-12 w-12 rounded-2xl bg-blue-600 flex items-center justify-center text-white font-black shadow-lg shadow-blue-200">
                                {{ substr($demande->client->name ?? '?', 0, 1) }}
                            </div>
                            <div>
                                <p class="font-black text-slate-800 leading-tight">{{ optional($demande->client)->name }}</p>
                                <p class="text-xs font-medium text-slate-400">Client inscrit</p>
                            </div>
                        </div>
                        <a href="mailto:{{ optional($demande->client)->email }}" class="w-full flex items-center justify-center gap-2 py-3 bg-slate-50 rounded-xl text-xs font-bold text-slate-600 hover:bg-blue-50 hover:text-blue-600 transition-all">
                            <i class="far fa-envelope"></i> Contacter
                        </a>
                    </div>

                    <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100 overflow-hidden relative group">
                        <h4 class="text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] mb-6">Concerne le bien</h4>
                        <div class="relative z-10">
                            <p class="font-black text-slate-800 text-lg leading-tight mb-2">{{ optional($demande->bien)->titre }}</p>
                            <p class="text-blue-600 font-black text-sm mb-6">{{ number_format(optional($demande->bien)->prix, 0, ',', ' ') }} €</p>
                            
                            <a href="{{ route('admin.biens.edit', $demande->bien) }}" class="flex items-center gap-2 text-xs font-black uppercase tracking-widest text-slate-400 hover:text-slate-900 transition-all">
                                Voir la fiche bien <i class="fas fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                        <i class="fas fa-home absolute -bottom-4 -right-4 text-slate-50 text-8xl group-hover:text-slate-100 transition-colors"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>