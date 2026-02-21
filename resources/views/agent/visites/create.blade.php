<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-10">
                <a href="{{ route('agent.visites.index') }}" class="group inline-flex items-center gap-2 text-xs font-black uppercase tracking-[0.2em] text-slate-400 hover:text-blue-600 transition-colors mb-4">
                    <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                    Retour à l'agenda
                </a>
                <h2 class="text-4xl font-black text-slate-900 tracking-tight italic">
                    Planifier une <span class="text-blue-600 underline decoration-blue-200 decoration-8 underline-offset-4">Visite</span>
                </h2>
                <p class="mt-4 text-slate-500 font-medium">Configurez les détails du rendez-vous pour votre client.</p>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
                <div class="h-2 bg-gradient-to-r from-blue-600 to-blue-400"></div>

                <form action="{{ route('agent.visites.store') }}" method="POST" class="p-8 md:p-12 space-y-8">
                    @csrf
                    
                    <div class="space-y-3">
                        <label class="text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] ml-1">
                            <i class="fas fa-link mr-1 text-blue-500"></i> Dossier de demande
                        </label>
                        <div class="relative">
                            <select name="demande_id" 
                                class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-4 px-5 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700 appearance-none shadow-none">
                                <option value="">-- Sélectionner un dossier client --</option>
                                @foreach($demandes as $d)
                                    <option value="{{ $d->id }}" {{ request('demande_id') == $d->id ? 'selected' : '' }}>
                                        Dossier #{{ $d->id }} — {{ $d->bien->titre ?? 'Bien immobilier' }} ({{ $d->client->name ?? 'Client' }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-300">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('demande_id')" class="mt-2" />
                    </div>

                    <div class="space-y-3">
                        <label class="text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] ml-1">
                            <i class="fas fa-clock mr-1 text-blue-500"></i> Date et heure du rendez-vous
                        </label>
                        <div class="relative">
                            <input type="datetime-local" name="date_visite" 
                                class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-4 px-5 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700 shadow-none">
                            <i class="fas fa-calendar-alt absolute right-5 top-1/2 -translate-y-1/2 text-slate-200"></i>
                        </div>
                        <x-input-error :messages="$errors->get('date_visite')" class="mt-2" />
                    </div>

                    <div class="space-y-3">
                        <label class="text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] ml-1">
                            <i class="fas fa-align-left mr-1 text-blue-500"></i> Remarques & Notes internes
                        </label>
                        <textarea name="remarques" rows="4" placeholder="Précisez ici les détails logistiques (code d'entrée, documents à apporter...)"
                            class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-4 px-5 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700 shadow-none italic placeholder:text-slate-300"></textarea>
                        <x-input-error :messages="$errors->get('remarques')" class="mt-2" />
                    </div>

                    <div class="pt-6 border-t border-slate-50 flex items-center justify-between">
                        <p class="text-[10px] font-bold text-slate-400 max-w-[200px] leading-relaxed italic uppercase">
                            Une notice de confirmation sera envoyé automatiquement au client.
                        </p>
                        
                        <button type="submit" 
                            class="group flex items-center gap-4 bg-slate-900 text-white px-10 py-5 rounded-2xl font-black shadow-2xl shadow-slate-200 hover:bg-blue-600 hover:scale-[1.02] active:scale-95 transition-all">
                            <span>Confirmer la planification</span>
                            <i class="fas fa-paper-plane text-blue-400 group-hover:text-white transition-colors"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>