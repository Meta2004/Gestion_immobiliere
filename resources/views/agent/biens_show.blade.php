<x-app-layout>
    <div class="min-h-screen bg-slate-50/50 py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6">
            
            <div class="mb-8 flex items-center justify-between">
                <a href="{{ route('agent.biens') }}" class="group flex items-center text-sm font-medium text-slate-500 hover:text-blue-600 transition-all">
                    <i class="fas fa-arrow-left mr-2 transform group-hover:-translate-x-1 transition-transform"></i> 
                    Retour au catalogue
                </a>
                <div class="flex gap-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $bien->statut === 'disponible' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                        {{ $bien->statut }}
                    </span>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-12">
                    
                    <div class="lg:col-span-12 p-8 lg:p-12 border-b border-slate-50">
                        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                            <div>
                                <p class="text-blue-600 font-semibold tracking-wide uppercase text-sm mb-2">{{ $bien->type }}</p>
                                <h1 class="text-4xl md:text-5xl font-black text-slate-900 leading-tight">{{ $bien->titre }}</h1>
                                <p class="mt-4 flex items-center text-slate-500">
                                    <i class="fas fa-map-marker-alt text-blue-500 mr-2"></i>
                                    {{ $bien->localisation ?? 'Adresse non communiquée' }}
                                </p>
                            </div>
                            <div class="bg-slate-900 text-white px-8 py-6 rounded-2xl text-center shadow-xl shadow-blue-900/10">
                                <p class="text-slate-400 text-xs uppercase tracking-widest mb-1">Prix de vente</p>
                                <p class="text-3xl font-bold">{{ number_format($bien->prix, 0, ',', ' ') }} <span class="text-blue-400 text-xl">FCFA</span></p>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-8 p-8 lg:p-12">
                        <h3 class="text-xl font-bold text-slate-900 mb-6 flex items-center">
                            <span class="w-8 h-8 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center mr-3 text-sm">
                                <i class="fas fa-align-left"></i>
                            </span>
                            Description du bien
                        </h3>
                        <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed italic">
                            {{ $bien->description }}
                        </div>
                    </div>

                    <div class="lg:col-span-4 bg-slate-50/50 p-8 lg:p-12 border-l border-slate-100">
                        <h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-6">Résumé rapide</h3>
                        
                        <div class="space-y-6">
                            <div class="flex items-center p-4 bg-white rounded-2xl shadow-sm border border-slate-100">
                                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mr-4">
                                    <i class="fas fa-home"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 uppercase">Catégorie</p>
                                    <p class="font-bold text-slate-800">{{ $bien->type }}</p>
                                </div>
                            </div>

                            <div class="flex items-center p-4 bg-white rounded-2xl shadow-sm border border-slate-100">
                                <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center mr-4">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 uppercase">État actuel</p>
                                    <p class="font-bold text-slate-800">{{ ucfirst($bien->statut) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>