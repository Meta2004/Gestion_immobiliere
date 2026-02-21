<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-12">
        <div class="max-w-4xl mx-auto px-6">
            
            <nav class="flex items-center gap-2 text-sm font-bold text-slate-400 mb-6">
                <a href="{{ route('admin.users.index') }}" class="hover:text-blue-600 transition-colors">Utilisateurs</a>
                <i class="fas fa-chevron-right text-[10px]"></i>
                <span class="text-slate-600">Modifier le profil</span>
            </nav>

            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 overflow-hidden border border-slate-100">
                <div class="bg-slate-900 p-8 md:p-12 text-white relative">
                    <div class="relative z-10 flex flex-col md:flex-row md:items-center gap-6">
                        <div class="h-20 w-20 bg-gradient-to-tr from-blue-600 to-indigo-400 rounded-3xl flex items-center justify-center text-3xl font-black shadow-2xl border-4 border-slate-800">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <div>
                            <h2 class="text-3xl font-black tracking-tight">{{ $user->name }}</h2>
                            <p class="text-slate-400 font-medium flex items-center gap-2">
                                <i class="far fa-envelope text-blue-400"></i> {{ $user->email }}
                            </p>
                            <div class="mt-3 inline-flex items-center bg-white/10 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border border-white/10">
                                Rôle actuel : {{ $user->role }}
                            </div>
                        </div>
                    </div>
                    <div class="absolute top-0 right-0 w-64 h-64 bg-blue-500/10 rounded-full -mr-32 -mt-32 blur-3xl"></div>
                </div>

                <form action="{{ route('admin.users.update', $user) }}" method="POST" class="p-8 md:p-12 space-y-10">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                        
                        <div class="lg:col-span-2 space-y-8">
                            <div>
                                <h3 class="text-sm font-black uppercase text-blue-600 tracking-[0.2em] mb-6 flex items-center gap-2">
                                    <span class="w-8 h-[2px] bg-blue-600"></span>
                                    Identité & Accès
                                </h3>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Suppression de la modification du nom et de l'email -->

                                    <div class="space-y-2 md:col-span-2">
                                        <label for="role" class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Niveau d'autorisation</label>
                                        <select name="role" id="role" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700 appearance-none">
                                            <option value="agent" {{ old('role', $user->role)=='agent' ? 'selected' : '' }}>Agent Immobilier</option>
                                            <option value="client" {{ old('role', $user->role)=='client' ? 'selected' : '' }}>Client</option>
                                            <option value="admin" {{ old('role', $user->role)=='admin' ? 'selected' : '' }}>Administrateur Système</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-slate-50 p-6 rounded-[2rem] border border-slate-100">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="font-black text-slate-800 italic">État du compte</h4>
                                        <p class="text-xs text-slate-500 font-medium">Si désactivé, l'utilisateur ne pourra plus se connecter.</p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" name="active" value="1" {{ old('active', $user->active) ? 'checked' : '' }} class="sr-only peer">
                                            <div class="w-14 h-7 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-emerald-500"></div>
                                        </label>
                                        <span class="text-xs font-black uppercase text-slate-400 tracking-wider">Actif</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Suppression de la section sécurité (mot de passe) -->
                    </div>

                    <div class="flex items-center justify-between pt-6 border-t border-slate-100">
                        <button type="button" onclick="window.history.back()" class="text-slate-400 font-bold hover:text-slate-600 transition-colors">
                            Ignorer les changements
                        </button>
                        <button type="submit" class="bg-blue-600 text-white px-10 py-4 rounded-2xl font-black shadow-xl shadow-blue-200 hover:bg-blue-700 hover:scale-[1.02] active:scale-95 transition-all flex items-center gap-3">
                            <span>Mettre à jour le profil</span>
                            <i class="fas fa-save"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>