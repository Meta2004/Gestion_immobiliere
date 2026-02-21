<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-12">
        <div class="max-w-3xl mx-auto px-6">
            
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center text-sm font-bold text-slate-400 hover:text-blue-600 transition-colors mb-6 group">
                <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i> 
                Retour à la liste
            </a>

            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 overflow-hidden border border-slate-100">
                <div class="bg-slate-900 p-8 md:p-10 text-white relative">
                    <div class="relative z-10 flex items-center gap-4">
                        <div class="h-12 w-12 bg-blue-500 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/20">
                            <i class="fas fa-user-plus text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-3xl font-black tracking-tight">Nouvel <span class="text-blue-400">Utilisateur</span></h2>
                            <p class="text-slate-400 mt-1 font-medium">Configurez les accès et le profil du nouveau membre.</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('admin.users.store') }}" method="POST" class="p-8 md:p-10 space-y-8">
                        @if($errors->any())
                            <div class="mb-6 px-6 py-4 rounded-xl bg-red-50 text-red-700 font-bold text-center shadow border border-red-100">
                                <i class="fas fa-exclamation-circle mr-2"></i> Veuillez corriger les erreurs suivantes :
                                <ul class="mt-2 text-left font-normal">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    @csrf

                    <div class="space-y-6">
                        <h3 class="text-sm font-black uppercase text-blue-600 tracking-[0.2em] mb-4">Informations de base</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="name" class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Nom Complet</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" required 
                                       placeholder="Ilimane Ndao"
                                       class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700 placeholder:text-slate-300">
                            </div>

                            <div class="space-y-2">
                                <label for="email" class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Adresse Email</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" required 
                                       placeholder="Ili@gmail.sn"
                                       class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700 placeholder:text-slate-300">
                            </div>
                        </div>
                    </div>

                    <hr class="border-slate-100">

                    <div class="space-y-6">
                        <h3 class="text-sm font-black uppercase text-blue-600 tracking-[0.2em] mb-4">Sécurité</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="password" class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Mot de passe</label>
                                <input type="password" name="password" id="password" required 
                                       class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700">
                            </div>

                            <div class="space-y-2">
                                <label for="password_confirmation" class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Confirmation</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" required 
                                       class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700">
                            </div>
                        </div>
                    </div>

                    <hr class="border-slate-100">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                        <div class="space-y-2">
                            <label for="role" class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Attribuer un rôle</label>
                            <select name="role" id="role" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700">
                                <option value="agent" {{ old('role')=='agent' ? 'selected' : '' }}>Agent Immobilier</option>
                                <option value="client" {{ old('role')=='client' ? 'selected' : '' }}>Client</option>
                                <option value="admin" {{ old('role')=='admin' ? 'selected' : '' }}>Administrateur</option>
                            </select>
                        </div>

                        <div class="flex items-center gap-3 pt-6 md:pt-4">
                            <div class="relative inline-block w-12 h-6 transition duration-200 ease-in-out rounded-full cursor-pointer">
                                <input type="checkbox" name="active" id="active" value="1" {{ old('active',1) ? 'checked' : '' }}
                                       class="absolute w-6 h-6 transition duration-200 ease-in-out transform bg-white border-2 border-slate-200 rounded-full appearance-none cursor-pointer checked:translate-x-6 checked:border-blue-500 focus:outline-none"/>
                                <label for="active" class="block h-6 overflow-hidden transition duration-200 ease-in-out bg-slate-200 rounded-full cursor-pointer peer-checked:bg-blue-500"></label>
                            </div>
                            <label for="active" class="text-sm font-bold text-slate-700 cursor-pointer">Compte actif immédiatement</label>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-4">
                        <button type="reset" class="text-slate-400 font-bold hover:text-slate-600 transition-colors px-4">
                            Annuler
                        </button>
                        <button type="submit" class="bg-blue-600 text-white px-10 py-4 rounded-2xl font-black shadow-xl shadow-blue-200 hover:bg-blue-700 hover:scale-[1.02] active:scale-95 transition-all flex items-center gap-3">
                            <span>Créer le compte</span>
                            <i class="fas fa-check-circle"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>