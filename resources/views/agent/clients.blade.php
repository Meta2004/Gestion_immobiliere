@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 py-10">
    <div class="container mx-auto px-4 md:px-6">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
            <div>
                <h2 class="text-3xl font-black text-slate-800 tracking-tight">Répertoire <span class="text-blue-600">Clients</span></h2>
                <p class="text-slate-500 font-medium">Gérez votre portefeuille client et consultez l'historique des interactions.</p>
            </div>
            <div class="flex gap-3">
                <div class="relative">
                    <input type="text" placeholder="Rechercher un client..." class="pl-10 pr-4 py-2.5 bg-white border-none rounded-2xl shadow-sm focus:ring-2 focus:ring-blue-500 text-sm font-medium w-64">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-separate border-spacing-0">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest">Client</th>
                            <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest">Coordonnées</th>
                            <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest text-center">Type de compte</th>
                            <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($clients as $client)
                        <tr class="group hover:bg-slate-50/50 transition-all duration-200">
                            <td class="px-8 py-5">
                                <div class="flex items-center">
                                    <div class="relative">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($client->name) }}&background=e2e8f0&color=475569" 
                                             alt="{{ $client->name }}" 
                                             class="h-12 w-12 rounded-2xl border-2 border-white shadow-sm group-hover:scale-105 transition-transform">
                                        <div class="absolute -bottom-1 -right-1 h-3 w-3 bg-emerald-500 border-2 border-white rounded-full"></div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="font-bold text-slate-800 text-base">{{ $client->name }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="px-8 py-5">
                                <div class="flex flex-col gap-1">
                                    <a href="mailto:{{ $client->email ?? $client->contact }}" class="text-sm font-semibold text-slate-600 hover:text-blue-600 flex items-center gap-2 transition-colors">
                                        <i class="far fa-envelope text-slate-300 w-4"></i>
                                        {{ $client->email ?? 'N/A' }}
                                    </a>
                                    <div class="text-sm font-semibold text-slate-600 flex items-center gap-2">
                                        <i class="fas fa-phone-alt text-slate-300 w-4"></i>
                                        {{ $client->contact }}
                                    </div>
                                </div>
                            </td>

                            <td class="px-8 py-5 text-center">
                                <span class="bg-blue-50 text-blue-600 text-[10px] font-black px-3 py-1 rounded-full uppercase border border-blue-100">
                                    Acheteur / Locataire
                                </span>
                            </td>

                            <td class="px-8 py-5 text-right">
                                <div class="flex justify-end items-center gap-2">
                                    <a href="{{ route('agent.clients.historique', $client) }}" 
                                       class="inline-flex items-center gap-2 bg-white border border-slate-200 px-4 py-2 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-900 hover:text-white hover:border-slate-900 transition-all shadow-sm">
                                        <i class="fas fa-history text-xs"></i>
                                        Historique
                                    </a>
                                    <button class="p-2 text-slate-300 hover:text-slate-600 transition-colors">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center">
                                <div class="bg-slate-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-200 text-3xl">
                                    <i class="fas fa-users-slash"></i>
                                </div>
                                <h3 class="text-slate-800 font-bold text-lg">Aucun client enregistré</h3>
                                <p class="text-slate-400">Votre liste de clients s'affichera ici dès que vous aurez des demandes.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{-- $clients->links() --}}
        </div>
    </div>
</div>
@endsection