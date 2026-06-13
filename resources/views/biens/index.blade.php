@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 py-16">
    <div class="container mx-auto px-4 sm:px-6">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
            <div>
                <span class="text-blue-600 font-bold uppercase tracking-widest text-sm">Découvrez nos opportunités</span>
                <h2 class="text-4xl md:text-5xl font-black text-slate-900 mt-2">Liste des <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-500">biens immobiliers</span></h2>
            </div>
            <p class="text-slate-500 font-medium">{{ $biens->total() }} propriétés trouvées</p>
        </div>

        <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-6 mb-10">
            <x-biens-filtres :action="route('biens.index')" :reset-url="route('biens.index')" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach($biens as $bien)
                <div class="group bg-white rounded-[2rem] overflow-hidden border border-slate-100 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                    
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('storage/' . ($bien->photos->first()?->path ?? $bien->image)) }}" 
                             alt="{{ $bien->titre }}" 
                             class="h-72 w-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                        
                        <div class="absolute top-4 left-4 space-y-2">
                            <span class="bg-white/90 text-slate-900 text-xs font-black px-4 py-2 rounded-full uppercase tracking-widest shadow-sm">{{ $bien->type ?? 'Type inconnu' }}</span>
                            <span class="bg-slate-900/80 text-white text-xs font-black px-4 py-2 rounded-full uppercase tracking-widest">{{ ucfirst($bien->transaction_type ?? 'Transaction') }}</span>
                        </div>

                        <div class="absolute bottom-4 right-4">
                            <div class="bg-blue-600 text-white px-4 py-2 rounded-xl font-bold shadow-lg">
                                {{ number_format($bien->prix, 0, ',', ' ') }} <span class="text-xs">FCFA</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-8">
                        <div class="flex items-center text-slate-400 text-xs mb-3">
                            <i class="fas fa-map-marker-alt mr-2 text-blue-500"></i>
                            <span class="truncate">{{ $bien->localisation ?? 'Dakar, Sénégal' }}</span>
                        </div>

                        <h4 class="text-2xl font-bold text-slate-900 mb-3 group-hover:text-blue-600 transition-colors">
                            {{ $bien->titre }}
                        </h4>

                        <p class="text-slate-500 leading-relaxed text-sm mb-6 line-clamp-2">
                            {{ Str::limit($bien->description, 100) }}
                        </p>

                        <div class="w-full h-px bg-slate-50 mb-6"></div>

                        <div class="flex items-center justify-between">
                            <a href="{{ route('biens.show', $bien->id) }}" 
                               class="inline-flex items-center font-bold text-slate-900 hover:text-blue-600 transition-colors group/link">
                                Voir les détails
                                <i class="fas fa-chevron-right ml-2 text-xs transform group-hover/link:translate-x-1 transition-transform"></i>
                            </a>
                            
                            <button class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-red-50 hover:text-red-500 transition-all">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $biens->links() }}
        </div>
    </div>
</div>
@endsection