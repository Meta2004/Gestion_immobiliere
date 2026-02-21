<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-10">
                <nav class="flex items-center gap-2 text-xs font-black uppercase tracking-widest text-slate-400 mb-4">
                    <a href="{{ route('agent.visites.index') }}" class="hover:text-blue-600 transition-colors">Visites</a>
                    <i class="fas fa-chevron-right text-[8px]"></i>
                    <span class="text-slate-600">Édition</span>
                </nav>
                <h2 class="text-4xl font-black text-slate-900 tracking-tight italic">
                    Mettre à jour la <span class="text-blue-600 underline decoration-blue-200 decoration-8 underline-offset-4">Visite</span>
                </h2>
            </div>

            <div class="mb-8 bg-slate-900 rounded-[2rem] p-6 text-white shadow-xl shadow-slate-200 flex items-center justify-between relative overflow-hidden">
                <div class="relative z-10">
                    <span class="text-[10px] font-black uppercase tracking-[0.2em] text-blue-400">Dossier #{{ $visite->id }}</span>
                    <h3 class="text-xl font-bold">{{ $visite->bien->titre ?? 'Bien immobilier' }}</h3>
                    <p class="text-slate-400 text-xs font-medium mt-1">
                        <i class="fas fa-user-circle mr-1"></i> Client : {{ $visite->client->name ?? 'Non spécifié' }}
                    </p>
                </div>
                <div class="h-12 w-12 bg-white/10 rounded-2xl flex items-center justify-center backdrop-blur-md">
                    <i class="fas fa-calendar-check text-blue-400 text-xl"></i>
                </div>
                <div class="absolute top-0 right-0 w-32 h-full bg-gradient-to-l from-blue-600/20 to-transparent"></div>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
                <form action="{{ route('agent.visites.update', $visite) }}" method="POST" class="p-8 md:p-12 space-y-8">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-3">
                            <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest ml-1">Planification</label>
                            <div class="relative">
                                <input type="datetime-local" name="date_visite" 
                                    value="{{ $visite->date_visite->format('Y-m-d\\TH:i') }}"
                                    class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-4 px-5 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700 shadow-none">
                            </div>
                            <x-input-error :messages="$errors->get('date_visite')" class="mt-2" />
                        </div>

                        <div class="space-y-3">
                            <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest ml-1">État actuel</label>
                            <div class="relative">
                                <select name="statut" 
                                    class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-4 px-5 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700 appearance-none shadow-none">
                                    <option value="planifiée" {{ $visite->statut=='planifiée' ? 'selected':'' }}>📅 Planifiée</option>
                                    <option value="effectuée" {{ $visite->statut=='effectuée' ? 'selected':'' }}>✅ Effectuée</option>
                                    <option value="annulée" {{ $visite->statut=='annulée' ? 'selected':'' }}>❌ Annulée</option>
                                </select>
                                <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-300">
                                    <i class="fas fa-chevron-down text-xs"></i>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('statut')" class="mt-2" />
                        </div>
                    </div>

                    <div class="space-y-3">
                        <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest ml-1">Compte-rendu & Notes</label>
                        <textarea name="remarques" rows="5" 
                            placeholder="Décrivez le déroulement de la visite ou les retours du client..."
                            class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-4 px-5 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700 shadow-none italic placeholder:text-slate-300">{{ $visite->remarques }}</textarea>
                    </div>

                    <div class="pt-8 border-t border-slate-50 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <a href="{{ route('agent.visites.index') }}" class="text-xs font-black uppercase tracking-widest text-slate-400 hover:text-rose-500 transition-colors">
                            Abandonner les modifications
                        </a>
                        
                        <button type="submit" 
                            class="w-full sm:w-auto flex items-center justify-center gap-3 bg-blue-600 text-white px-10 py-5 rounded-2xl font-black shadow-xl shadow-blue-100 hover:bg-slate-900 hover:scale-[1.02] active:scale-95 transition-all">
                            <i class="fas fa-save"></i>
                            Mettre à jour le dossier
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>