@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50/50 py-12">
    <div class="container mx-auto px-6">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
            <div>
                <h2 class="text-4xl font-black text-slate-900 tracking-tight">Biens <span class="text-blue-600">disponibles</span></h2>
                <p class="text-slate-500 mt-2 font-medium">Trouvez la perle rare parmi nos meilleures opportunités.</p>
            </div>
            <div class="flex bg-white p-1 rounded-2xl shadow-sm border border-slate-100">
                <button class="px-6 py-2 bg-blue-600 text-white rounded-xl font-bold shadow-md transition">Tout voir</button>
                <button class="px-6 py-2 text-slate-500 font-bold hover:text-blue-600 transition">Ventes</button>
                <button class="px-6 py-2 text-slate-500 font-bold hover:text-blue-600 transition">Locations</button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($biens as $bien)
                <div class="group bg-white rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-2xl hover:-translate-y-1 transition-all duration-500 overflow-hidden flex flex-col">
                    
                    <div class="relative h-64 overflow-hidden">
                        <a href="{{ route('biens.show', $bien) }}">
                            <img src="{{ asset('storage/'.$bien->image) }}" 
                                 alt="{{ $bien->titre }}" 
                                 class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                        </a>
                        
                        @if($bien->statut !== 'disponible')
                            <div class="absolute top-4 right-4 backdrop-blur-md bg-red-500/90 text-white px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest shadow-lg">
                                {{ $bien->statut }}
                            </div>
                        @else
                            <div class="absolute top-4 right-4 backdrop-blur-md bg-white/90 text-blue-600 px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest shadow-sm">
                                Nouveau
                            </div>
                        @endif

                        <div class="absolute bottom-4 left-4">
                            <span class="bg-slate-900/80 backdrop-blur-sm text-white px-4 py-2 rounded-xl font-bold text-lg">
                                {{ number_format($bien->prix, 0, ',', ' ') }} <span class="text-xs text-blue-300">FCFA</span>
                            </span>
                        </div>
                    </div>

                    <div class="p-8 flex-grow">
                        <a href="{{ route('biens.show', $bien) }}" class="block group/title">
                            <h3 class="text-2xl font-black text-slate-900 mb-3 group-hover/title:text-blue-600 transition-colors">
                                {{ $bien->titre }}
                            </h3>
                        </a>
                        <p class="text-slate-500 text-sm leading-relaxed mb-6 line-clamp-2 italic">
                            "{{ Str::limit($bien->description, 80) }}"
                        </p>

                        <div class="border-t border-slate-50 pt-6">
                            <!-- Bouton pour ouvrir la modale -->
                            <button 
                                x-data="{}"
                                @click="$dispatch('open-modal-{{ $bien->id }}')"
                                class="w-full flex items-center justify-center gap-2 py-4 px-6 rounded-2xl font-black transition-all duration-300
                                    {{ $bien->statut === 'disponible' 
                                        ? 'bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white shadow-blue-100' 
                                        : 'bg-slate-100 text-slate-400 cursor-not-allowed' }}"
                                {{ $bien->statut !== 'disponible' ? 'disabled' : '' }}>
                                @if($bien->statut === 'disponible')
                                    <i class="fas fa-paper-plane text-sm"></i>
                                    Faire une demande
                                @else
                                    <i class="fas fa-lock text-sm"></i>
                                    Indisponible
                                @endif
                            </button>

                            <!-- Modale pour entrer le message -->
                            <div 
                                x-data="{ show: false }"
                                x-on:open-modal-{{ $bien->id }}.window="show = true"
                                x-show="show"
                                style="display: none;"
                                class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
                                <div class="bg-white rounded-2xl shadow-lg p-8 w-full max-w-md relative">
                                    <button @click="show = false" class="absolute top-2 right-2 text-slate-400 hover:text-red-500 text-2xl">&times;</button>
                                    <h2 class="text-xl font-black mb-4 text-slate-900">Envoyer une demande</h2>
                                    <form action="{{ route('client.demande.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="bien_id" value="{{ $bien->id }}">
                                        <input type="hidden" name="type" value="vente">
                                        <div class="mb-4">
                                            <label for="message-{{ $bien->id }}" class="block text-slate-700 font-bold mb-2">Message (optionnel)</label>
                                            <textarea id="message-{{ $bien->id }}" name="message" rows="3" maxlength="500" class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-200"></textarea>
                                        </div>
                                        <div class="flex justify-end gap-2">
                                            <button type="button" @click="show = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 font-bold">Annuler</button>
                                            <button type="submit" class="px-6 py-2 rounded-xl bg-blue-600 text-white font-black hover:bg-blue-700">Envoyer</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-16 flex justify-center">
            <div class="bg-white px-4 py-2 rounded-2xl shadow-sm border border-slate-100">
                {{ $biens->links() }}
            </div>
        </div>
    </div>
</div>
@endsection