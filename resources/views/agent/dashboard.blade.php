@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50 py-10 font-sans">
    <div class="container mx-auto px-4 md:px-6">
        
        <div class="flex flex-col md:flex-row items-center justify-between mb-10 gap-6">
            <div class="flex items-center">
                <div class="relative">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=1e40af&color=fff" alt="Agent Avatar" class="h-16 w-16 rounded-2xl shadow-2xl border-2 border-white">
                    <div class="absolute -bottom-1 -right-1 h-5 w-5 bg-emerald-500 border-2 border-white rounded-full"></div>
                </div>
                <div class="ml-5">
                    <h2 class="text-3xl font-black text-slate-800 tracking-tight">Espace <span class="text-primary">Agent</span></h2>
                    <p class="text-slate-500 font-medium">Content de vous revoir, {{ auth()->user()->name }} 👋</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            
            <div class="relative overflow-hidden bg-white p-6 rounded-3xl shadow-sm border border-slate-100 group hover:shadow-xl transition-all duration-300">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 rounded-2xl bg-blue-50 text-primary group-hover:bg-primary group-hover:text-white transition-colors duration-300">
                        <i class="fas fa-home text-2xl"></i>
                    </div>
                    <span class="text-xs font-black text-slate-400 uppercase tracking-widest">Portefeuille</span>
                </div>
                <div class="relative z-10">
                    <h3 class="text-4xl font-black text-slate-800">{{ $biens_count ?? 0 }}</h3>
                    <p class="text-slate-500 font-medium mt-1">Biens en ligne</p>
                </div>
                <a href="{{ route('agent.biens') }}" class="mt-4 flex items-center text-sm font-bold text-primary hover:gap-2 transition-all">
                    Gérer le catalogue <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </a>
            </div>

            <div class="relative overflow-hidden bg-white p-6 rounded-3xl shadow-sm border border-slate-100 group hover:shadow-xl transition-all duration-300">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 rounded-2xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                        <i class="fas fa-handshake text-2xl"></i>
                    </div>
                    <span class="text-xs font-black text-slate-400 uppercase tracking-widest">Succès</span>
                </div>
                <div class="relative z-10">
                    <h3 class="text-4xl font-black text-slate-800">{{ $transactions_count ?? 0 }}</h3>
                    <p class="text-slate-500 font-medium mt-1">Ventes clôturées</p>
                </div>
                <a href="{{ route('agent.transactions.list') }}" class="mt-4 flex items-center text-sm font-bold text-emerald-600 hover:gap-2 transition-all">
                    Historique <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </a>
            </div>

            <div class="relative overflow-hidden bg-white p-6 rounded-3xl shadow-sm border border-slate-100 group hover:shadow-xl transition-all duration-300">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 rounded-2xl bg-amber-50 text-amber-600 group-hover:bg-amber-500 group-hover:text-white transition-colors duration-300">
                        <i class="fas fa-comment-dots text-2xl"></i>
                    </div>
                    @if(($demandes_count ?? 0) > 0)
                        <span class="flex h-3 w-3 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-amber-500"></span>
                        </span>
                    @endif
                </div>
                <div class="relative z-10">
                    <h3 class="text-4xl font-black text-slate-800">{{ $demandes_count ?? 0 }}</h3>
                    <p class="text-slate-500 font-medium mt-1">Nouvelles demandes</p>
                </div>
                <a href="{{ route('agent.demandes') }}" class="mt-4 flex items-center text-sm font-bold text-amber-600 hover:gap-2 transition-all">
                    Répondre aux clients <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </a>
            </div>

            <div class="relative overflow-hidden bg-white p-6 rounded-3xl shadow-sm border border-slate-100 group hover:shadow-xl transition-all duration-300">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 rounded-2xl bg-slate-800 text-white group-hover:bg-slate-700 transition-colors duration-300">
                        <i class="fas fa-user-friends text-2xl"></i>
                    </div>
                    <span class="text-xs font-black text-slate-400 uppercase tracking-widest">Réseau</span>
                </div>
                <div class="relative z-10">
                    <h3 class="text-4xl font-black text-slate-800">{{ $clients_count ?? 0 }}</h3>
                    <p class="text-slate-500 font-medium mt-1">Clients actifs</p>
                </div>
                <a href="{{ route('agent.clients') }}" class="mt-4 flex items-center text-sm font-bold text-slate-800 hover:gap-2 transition-all">
                    Voir la liste <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </a>
            </div>
        </div>

        <div class="bg-slate-900 rounded-[2rem] p-8 md:p-12 shadow-2xl relative overflow-hidden">
            <div class="relative z-10">
                <h3 class="text-2xl md:text-3xl font-bold text-white mb-4">Optimisez vos ventes aujourd'hui</h3>
                <p class="text-slate-400 text-lg max-w-2xl">
                    N'oubliez pas de mettre à jour les photos de vos biens. Une annonce avec des photos professionnelles reçoit <span class="text-emerald-400 font-bold">3x plus de demandes</span>.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <div class="flex items-center gap-2 text-sm text-slate-300 bg-white/5 px-4 py-2 rounded-full border border-white/10">
                        <i class="fas fa-check-circle text-emerald-500"></i> Profil vérifié
                    </div>
                    <div class="flex items-center gap-2 text-sm text-slate-300 bg-white/5 px-4 py-2 rounded-full border border-white/10">
                        <i class="fas fa-star text-amber-400"></i> Top Agent du mois
                    </div>
                </div>
            </div>
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-80 h-80 bg-primary/20 rounded-full blur-[100px]"></div>
        </div>
    </div>
</div>
@endsection