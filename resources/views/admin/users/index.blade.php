<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
            @if(session('success'))
                <div class="mb-6 px-6 py-4 rounded-xl bg-emerald-50 text-emerald-700 font-bold text-center shadow border border-emerald-100">
                    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 px-6 py-4 rounded-xl bg-red-50 text-red-700 font-bold text-center shadow border border-red-100">
                    <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
                </div>
            @endif
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
                <div>
                    <h2 class="text-3xl font-black text-slate-800 tracking-tight">Contrôle des <span class="text-blue-600">Utilisateurs</span></h2>
                    <p class="text-slate-500 font-medium">Gérez les accès, les rôles et la sécurité de la plateforme.</p>
                </div>
                    <div>
                        <a href="{{ route('admin.users.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-xl shadow transition-all text-xs uppercase tracking-widest">
                            <i class="fas fa-user-plus mr-2"></i> Ajouter un utilisateur
                        </a>
                    </div>
            </div>

            <div class="bg-white p-4 rounded-[2rem] shadow-sm border border-slate-100 mb-8">
                <form method="GET" class="flex flex-wrap items-center gap-4">
                    <div class="flex items-center gap-2">
                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-2">Rôle :</label>
                        <select name="role" class="bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-600 focus:ring-2 focus:ring-blue-500">
                            <option value="">Tous les rôles</option>
                            <option value="admin" {{ request('role')=='admin' ? 'selected' : '' }}>Administrateur</option>
                            <option value="agent" {{ request('role')=='agent' ? 'selected' : '' }}>Agent Immo</option>
                            <option value="client" {{ request('role')=='client' ? 'selected' : '' }}>Client</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-2">État :</label>
                        <select name="status" class="bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-600 focus:ring-2 focus:ring-blue-500">
                            <option value="">Tous les statuts</option>
                            <option value="active" {{ request('status')=='active' ? 'selected' : '' }}>Actifs uniquement</option>
                            <option value="disabled" {{ request('status')=='disabled' ? 'selected' : '' }}>Désactivés</option>
                        </select>
                    </div>

                    <button class="ml-auto md:ml-0 bg-blue-50 text-blue-600 px-5 py-2 rounded-xl font-black text-xs uppercase tracking-widest hover:bg-blue-600 hover:text-white transition-all">
                        Filtrer la liste
                    </button>

                    @if(request()->anyFilled(['role', 'status']))
                        <a href="{{ route('admin.users.index') }}" class="text-slate-400 hover:text-red-500 transition-colors">
                            <i class="fas fa-times-circle"></i>
                        </a>
                    @endif
                </form>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-separate border-spacing-0">
                        <thead>
                            <tr class="bg-slate-50/50">
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest">Utilisateur</th>
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest text-center">Rôle</th>
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest text-center">Statut</th>
                                <th class="px-8 py-5 text-xs font-black uppercase text-slate-400 tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($users as $user)
                            <tr class="group hover:bg-slate-50/50 transition-all">
                                <td class="px-8 py-5">
                                    <div class="flex items-center">
                                        <div class="h-11 w-11 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center text-slate-500 font-bold border border-white shadow-sm">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                        <div class="ml-4">
                                            <p class="font-bold text-slate-800">{{ $user->name }}</p>
                                            <p class="text-xs font-medium text-slate-400">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-8 py-5 text-center">
                                    @php
                                        $roleColor = match($user->role) {
                                            'admin' => 'bg-purple-50 text-purple-600 border-purple-100',
                                            'agent' => 'bg-blue-50 text-blue-600 border-blue-100',
                                            'client' => 'bg-slate-50 text-slate-600 border-slate-100',
                                            default => 'bg-gray-50 text-gray-600',
                                        };
                                    @endphp
                                    <span class="px-4 py-1.5 rounded-xl text-[10px] font-black uppercase border {{ $roleColor }}">
                                        {{ $user->role }}
                                    </span>
                                </td>

                                <td class="px-8 py-5 text-center">
                                    @if($user->active)
                                        <span class="inline-flex items-center gap-1.5 text-emerald-600 font-bold text-sm">
                                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                            Actif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 text-slate-300 font-bold text-sm">
                                            <span class="h-2 w-2 rounded-full bg-slate-300"></span>
                                            Suspendu
                                        </span>
                                    @endif
                                </td>
                                <td class="px-8 py-5 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 text-blue-600 rounded-xl font-bold text-xs uppercase tracking-wider hover:bg-blue-600 hover:text-white transition-all duration-200 border border-blue-100 shadow-sm">
                                        <i class="fas fa-user-cog text-sm"></i>
                                        <span>Gérer</span>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="bg-slate-50/50 px-8 py-4 border-t border-slate-100">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>