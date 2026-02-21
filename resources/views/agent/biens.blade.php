@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 py-10">
    <div class="container mx-auto px-4 md:px-6">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
            <div>
                <h2 class="text-3xl font-black text-slate-800 tracking-tight">Catalogue des <span class="text-blue-600">Biens</span></h2>
                <p class="text-slate-500 font-medium">Gérez et filtrez votre parc immobilier en temps réel.</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 mb-8">
            <form method="GET" action="" class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
                <div class="flex flex-col gap-2">
                    <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Statut</label>
                    <select name="statut" class="w-full bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-blue-500 font-medium text-slate-700">
                        <option value="">Tous les statuts</option>
                        <option value="disponible" {{ request('statut') == 'disponible' ? 'selected' : '' }}>Disponible</option>
                        <option value="vendu" {{ request('statut') == 'vendu' ? 'selected' : '' }}>Vendu</option>
                        <option value="loué" {{ request('statut') == 'loué' ? 'selected' : '' }}>Loué</option>
                    </select>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Type de bien</label>
                    <input type="text" name="type" value="{{ request('type') }}" placeholder="Ex: Villa, Studio..." 
                           class="w-full bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-blue-500 font-medium text-slate-700 placeholder:text-slate-300">
                </div>

                <div class="flex flex-col gap-2">
                    <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Localisation</label>
                    <div class="relative">
                        <i class="fas fa-map-marker-alt absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input type="text" name="localisation" value="{{ request('localisation') }}" placeholder="Ville ou quartier" 
                               class="w-full bg-slate-50 border-none rounded-xl pl-11 focus:ring-2 focus:ring-blue-500 font-medium text-slate-700 placeholder:text-slate-300">
                    </div>
                </div>

                <button type="submit" class="bg-slate-800 text-white h-[46px] rounded-xl font-bold hover:bg-slate-900 transition-all flex items-center justify-center gap-2 shadow-inner">
                    <i class="fas fa-filter text-sm"></i> Appliquer les filtres
                </button>
            </form>
        </div>

        <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="px-6 py-5 text-xs font-black uppercase text-slate-400 tracking-widest">Type</th>
                            <th class="px-6 py-5 text-xs font-black uppercase text-slate-400 tracking-widest text-center">Statut</th>
                            <th class="px-6 py-5 text-xs font-black uppercase text-slate-400 tracking-widest">Localisation</th>
                            <th class="px-6 py-5 text-xs font-black uppercase text-slate-400 tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($biens as $bien)
                        <tr class="group hover:bg-blue-50/30 transition-colors">
                            <td class="px-6 py-5 font-bold text-slate-700 italic">{{ $bien->type }}</td>
                            <td class="px-6 py-5 text-center">
                                @php
                                    $badgeColor = match(strtolower($bien->statut)) {
                                        'disponible' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                        'vendu' => 'bg-red-50 text-red-600 border-red-100',
                                        'loué' => 'bg-blue-50 text-blue-600 border-blue-100',
                                        default => 'bg-slate-50 text-slate-600 border-slate-100',
                                    };
                                @endphp
                                <span class="px-4 py-1.5 rounded-full text-xs font-black border {{ $badgeColor }}">
                                    {{ strtoupper($bien->statut) }}
                                </span>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-2 text-slate-600 font-medium">
                                    <i class="fas fa-location-arrow text-slate-300 text-xs"></i>
                                    {{ $bien->localisation }}
                                </div>
                            </td>
                            <td class="px-8 py-5 text-right whitespace-nowrap">
                                    <div class="flex justify-end items-center gap-3">
                                        {{-- L'agent ne peut pas modifier le statut d'un bien --}}
                                        <a href="{{ route('agent.biens.show', $bien) }}" 
                                        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 text-blue-600 rounded-xl font-bold text-xs uppercase tracking-wider hover:bg-blue-600 hover:text-white transition-all duration-200 border border-blue-100 shadow-sm">
                                            <i class="fas fa-eye text-sm"></i>
                                            <span class="hidden lg:inline">Détail</span>
                                        </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-search text-slate-200 text-6xl mb-4"></i>
                                    <p class="text-slate-400 font-bold text-xl">Aucun bien ne correspond à vos critères.</p>
                                    <a href="{{ url()->current() }}" class="text-blue-600 mt-2 font-medium hover:underline">Réinitialiser les filtres</a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection