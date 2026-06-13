<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-extrabold text-2xl text-slate-800 leading-tight">
                    Tableau de bord <span class="text-blue-600">Admin</span>
                </h2>
                <p class="text-sm text-slate-500">Bienvenue, voici l'état actuel de votre parc immobilier.</p>
            </div>
            <div class="text-sm font-medium bg-blue-50 text-blue-700 px-4 py-2 rounded-full border border-blue-100">
                {{ now()->format('d M Y') }}
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-gradient-to-b from-slate-50 to-slate-100 min-h-screen font-sans">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-10">
                <div class="bg-slate-900 rounded-3xl p-8 shadow-2xl relative overflow-hidden">
                    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                        <div class="flex flex-col sm:flex-row gap-8 lg:gap-12">
                            <div>
                                <p class="text-slate-400 text-sm font-medium mb-1">Volume des ventes (CA)</p>
                                <h3 class="text-3xl md:text-4xl font-black text-white">
                                    {{ number_format($ca ?? 0, 0, ',', ' ') }} <span class="text-lg font-light text-slate-400">FCFA</span>
                                </h3>
                            </div>
                            <div class="border-t sm:border-t-0 sm:border-l border-white/10 pt-4 sm:pt-0 sm:pl-8 lg:pl-12">
                                <p class="text-slate-400 text-sm font-medium mb-1">Commissions agence cumulées</p>
                                <h3 class="text-3xl md:text-4xl font-black text-emerald-400">
                                    {{ number_format($revenusCommissions ?? 0, 0, ',', ' ') }} <span class="text-lg font-light text-slate-400">FCFA</span>
                                </h3>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <div class="bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/10">
                                <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">Transactions</p>
                                <p class="text-xl font-bold text-white">{{ $totalTransactions ?? 0 }}</p>
                            </div>
                            <div class="bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/10">
                                <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">Vendus</p>
                                <p class="text-xl font-bold text-emerald-400">{{ $biensVendus ?? 0 }}</p>
                            </div>
                            <div class="bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/10">
                                <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">Loués</p>
                                <p class="text-xl font-bold text-blue-400">{{ $biensLoues ?? 0 }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-blue-600 rounded-full blur-[100px] opacity-20"></div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 hover:border-blue-300 transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 rounded-xl bg-blue-50 text-blue-600 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <span class="text-xs font-bold text-slate-400 uppercase">Communauté</span>
                    </div>
                    <p class="text-3xl font-black text-slate-800 tracking-tight">{{ $totalUsers ?? 0 }}</p>
                    <p class="text-sm text-slate-500 mt-1">Membres inscrits</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 hover:border-indigo-300 transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 rounded-xl bg-indigo-50 text-indigo-600 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <span class="text-xs font-bold text-slate-400 uppercase">Staff</span>
                    </div>
                    <p class="text-3xl font-black text-slate-800 tracking-tight">{{ $agents ?? 0 }}</p>
                    <p class="text-sm text-slate-500 mt-1">Agents actifs</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 hover:border-emerald-300 transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 rounded-xl bg-emerald-50 text-emerald-600 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        </div>
                        <span class="text-xs font-bold text-slate-400 uppercase">Catalogue</span>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <p class="text-3xl font-black text-slate-800 tracking-tight">{{ $totalBiens ?? 0 }}</p>
                        <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">{{ $biensDispo ?? 0 }} dispo.</span>
                    </div>
                    <p class="text-sm text-slate-500 mt-1">Propriétés totales</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 hover:border-amber-300 transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 rounded-xl bg-amber-50 text-amber-600 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                        </div>
                        <span class="text-xs font-bold text-slate-400 uppercase">Activité</span>
                    </div>
                    <p class="text-3xl font-black text-slate-800 tracking-tight">{{ $totalDemandes ?? 0 }}</p>
                    <p class="text-sm text-slate-500 mt-1">Demandes de visite</p>
                </div>
            </div>

            <div class="mb-6">
                <h4 class="text-lg font-bold text-slate-700 mb-4 ml-1">Gestion du système</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    
                    <a href="{{ route('admin.users.index') }}" class="group bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:bg-blue-600 transition-all duration-300">
                        <div class="flex items-center gap-4">
                            <div class="p-3 rounded-xl bg-blue-50 text-blue-600 group-hover:bg-white/20 group-hover:text-white transition-colors">
                                <i class="fas fa-users-cog text-xl"></i>
                            </div>
                            <div>
                                <h5 class="font-bold text-slate-800 group-hover:text-white transition-colors">Utilisateurs</h5>
                                <p class="text-xs text-slate-500 group-hover:text-blue-100 transition-colors">Agents & Clients</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('admin.biens.index') }}" class="group bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:bg-emerald-600 transition-all duration-300">
                        <div class="flex items-center gap-4">
                            <div class="p-3 rounded-xl bg-emerald-50 text-emerald-600 group-hover:bg-white/20 group-hover:text-white transition-colors">
                                <i class="fas fa-home text-xl"></i>
                            </div>
                            <div>
                                <h5 class="font-bold text-slate-800 group-hover:text-white transition-colors">Biens</h5>
                                <p class="text-xs text-slate-500 group-hover:text-emerald-100 transition-colors">Catalogue immo</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('admin.demandes.index') }}" class="group bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:bg-amber-600 transition-all duration-300">
                        <div class="flex items-center gap-4">
                            <div class="p-3 rounded-xl bg-amber-50 text-amber-600 group-hover:bg-white/20 group-hover:text-white transition-colors">
                                <i class="fas fa-envelope-open-text text-xl"></i>
                            </div>
                            <div>
                                <h5 class="font-bold text-slate-800 group-hover:text-white transition-colors">Demandes</h5>
                                <p class="text-xs text-slate-500 group-hover:text-amber-100 transition-colors">Suivi des demandes</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('admin.transactions.index') }}" class="group bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:bg-slate-800 transition-all duration-300">
                        <div class="flex items-center gap-4">
                            <div class="p-3 rounded-xl bg-slate-100 text-slate-600 group-hover:bg-white/20 group-hover:text-white transition-colors">
                                <i class="fas fa-file-invoice-dollar text-xl"></i>
                            </div>
                            <div>
                                <h5 class="font-bold text-slate-800 group-hover:text-white transition-colors">Transactions</h5>
                                <p class="text-xs text-slate-500 group-hover:text-slate-300 transition-colors">Historique ventes</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('admin.visites.index') }}" class="group bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:bg-violet-600 transition-all duration-300">
                        <div class="flex items-center gap-4">
                            <div class="p-3 rounded-xl bg-slate-100 text-slate-600 group-hover:bg-white/20 group-hover:text-white transition-colors">
                                <i class="fas fa-calendar-check text-xl"></i>
                            </div>
                            <div>
                                <h5 class="font-bold text-slate-800 group-hover:text-white transition-colors">Visites</h5>
                                <p class="text-xs text-slate-500 group-hover:text-slate-300 transition-colors">Historique visites</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Performance des agents -->
            <div class="mb-12">
                <div class="flex items-center justify-between mb-4 ml-1">
                    <h4 class="text-lg font-bold text-slate-700">Performance des agents</h4>
                    <span class="text-xs font-semibold text-slate-500 bg-slate-200 px-3 py-1 rounded-full">{{ $performanceParAgent->count() }} Agents actifs</span>
                </div>
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Agent</th>
                                    <th scope="col" class="px-6 py-4 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Transactions signées</th>
                                    <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Commissions générées</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse($performanceParAgent as $perf)
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-sm uppercase">
                                                    {{ substr($perf->agent->name ?? 'A', 0, 2) }}
                                                </div>
                                                <div>
                                                    <p class="text-sm font-semibold text-slate-800">{{ $perf->agent->name ?? 'Agent inconnu' }}</p>
                                                    <p class="text-xs text-slate-500">{{ $perf->agent->email ?? '' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            <span class="inline-flex items-center justify-center px-3 py-1 text-sm font-bold text-indigo-700 bg-indigo-50 rounded-full border border-indigo-100">
                                                {{ $perf->total }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-bold text-emerald-600">
                                            {{ number_format($perf->commission, 0, ',', ' ') }} FCFA
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-8 text-center text-slate-500 text-sm">
                                            Aucune transaction enregistrée pour le moment.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>