@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 py-10 font-sans">
    <div class="container mx-auto px-4 md:px-6">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
            <div>
                <h2 class="text-3xl font-black text-slate-800 tracking-tight">Mon <span class="text-blue-600">Espace</span></h2>
                <p class="text-slate-500 font-medium italic">"L'endroit où vos projets immobiliers prennent vie."</p>
            </div>
            <div class="flex items-center bg-white p-2 rounded-2xl shadow-sm border border-slate-100">
                <div class="bg-blue-600 h-10 w-10 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-200">
                    <i class="fas fa-user text-sm"></i>
                </div>
                <span class="ml-3 mr-4 font-bold text-slate-700">{{ auth()->user()->name }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 relative overflow-hidden group">
                <div class="relative z-10">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Mes Demandes</p>
                    <p class="text-4xl font-black text-slate-800">{{ $demandesCount }}</p>
                </div>
                <div class="absolute -right-4 -bottom-4 text-blue-50 text-7xl group-hover:scale-110 transition-transform">
                    <i class="fas fa-paper-plane"></i>
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 relative overflow-hidden group">
                <div class="relative z-10">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Mes Acquisitions</p>
                    <p class="text-4xl font-black text-slate-800">{{ $transactionsCount }}</p>
                </div>
                <div class="absolute -right-4 -bottom-4 text-emerald-50 text-7xl group-hover:scale-110 transition-transform">
                    <i class="fas fa-key"></i>
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 relative overflow-hidden group">
                <div class="relative z-10">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Opportunités</p>
                    <p class="text-4xl font-black text-slate-800 text-blue-600">{{ $biensDisponibles }}</p>
                </div>
                <div class="absolute -right-4 -bottom-4 text-amber-50 text-7xl group-hover:scale-110 transition-transform">
                    <i class="fas fa-search"></i>
                </div>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-8 mb-12">
            <a href="{{ route('client.biens') }}" 
               class="group relative overflow-hidden rounded-[2rem] p-8 h-48 flex items-end shadow-xl transition-all hover:-translate-y-2">
                <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=800&q=80" 
                     class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt="Explorer">
                <div class="absolute inset-0 bg-gradient-to-t from-blue-900/90 via-blue-900/40 to-transparent"></div>
                <div class="relative text-white">
                    <p class="text-2xl font-black uppercase tracking-tight">Explorer le catalogue</p>
                    <p class="text-blue-200 text-sm font-medium">Trouvez la maison de vos rêves</p>
                </div>
                <div class="relative ml-auto bg-white/20 backdrop-blur-md p-3 rounded-full text-white">
                    <i class="fas fa-arrow-right"></i>
                </div>
            </a>

            <a href="{{ route('client.biens') }}" 
               class="group relative overflow-hidden rounded-[2rem] p-8 h-48 flex items-end shadow-xl transition-all hover:-translate-y-2">
                <img src="https://images.unsplash.com/photo-1560520653-9e0e4c89eb11?auto=format&fit=crop&w=800&q=80" 
                     class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt="Demande">
                <div class="absolute inset-0 bg-gradient-to-t from-emerald-900/90 via-emerald-900/40 to-transparent"></div>
                <div class="relative text-white">
                    <p class="text-2xl font-black uppercase tracking-tight">Nouvelle Demande</p>
                    <p class="text-emerald-200 text-sm font-medium">Prenez rendez-vous pour une visite</p>
                </div>
                <div class="relative ml-auto bg-white/20 backdrop-blur-md p-3 rounded-full text-white">
                    <i class="fas fa-plus"></i>
                </div>
            </a>
        </div>

        <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-8 border-b border-slate-50 flex items-center justify-between">
                <h3 class="text-xl font-black text-slate-800">Suivi de mes demandes</h3>
                <span class="bg-slate-100 text-slate-500 text-xs font-bold px-3 py-1 rounded-full uppercase">Historique</span>
            </div>

            <div class="overflow-x-auto p-4">
                @if($dernieresDemandes->isEmpty())
                    <div class="text-center py-12">
                        <i class="fas fa-folder-open text-slate-200 text-5xl mb-4"></i>
                        <p class="text-slate-400 font-medium">Vous n'avez pas encore envoyé de demande.</p>
                    </div>
                @else
                    <table class="w-full">
                        <thead>
                            <tr class="text-left text-slate-400 text-xs font-black uppercase tracking-widest border-b border-slate-50">
                                <th class="px-6 py-4">Bien Immobilier</th>
                                <th class="px-6 py-4 text-center">Statut</th>
                                <th class="px-6 py-4 text-right">Date d'envoi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($dernieresDemandes as $demande)
                                <tr class="group hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-5">
                                        <div class="font-bold text-slate-700 group-hover:text-blue-600 transition-colors">
                                            {{ $demande->bien->titre }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-center">
                                        @php
                                            $statusClasses = [
                                                'en attente' => 'bg-amber-50 text-amber-600 border-amber-100',
                                                'validée' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                                'rejetée' => 'bg-red-50 text-red-600 border-red-100',
                                            ];
                                            $class = $statusClasses[strtolower($demande->statut)] ?? 'bg-slate-50 text-slate-600 border-slate-100';
                                        @endphp
                                        <span class="px-4 py-1.5 rounded-full text-xs font-bold border {{ $class }}">
                                            {{ ucfirst($demande->statut) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 text-right text-sm text-slate-500 font-medium">
                                        {{ $demande->created_at->format('d M Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection