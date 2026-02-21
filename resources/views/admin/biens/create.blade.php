<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-12">
        <div class="max-w-4xl mx-auto px-6">
            
            <div class="flex items-center justify-between mb-8">
                <nav class="flex items-center gap-2 text-sm font-bold text-slate-400">
                    <a href="{{ route('admin.biens.index') }}" class="hover:text-blue-600 transition-colors">Supervision</a>
                    <i class="fas fa-chevron-right text-[10px]"></i>
                    <span class="text-slate-600">Nouvelle annonce</span>
                </nav>
                <a href="{{ route('admin.biens.index') }}" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </a>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 overflow-hidden border border-slate-100">
                
                <div class="bg-slate-900 p-8 md:p-10 text-white">
                    <span class="text-blue-400 text-xs font-black uppercase tracking-[0.3em]">Ajout au catalogue</span>
                    <h2 class="text-3xl font-black tracking-tight mt-1">Créer un nouveau bien</h2>
                    <p class="text-slate-400 mt-2 font-medium">
                        Complétez les informations pour publier une nouvelle annonce.
                    </p>
                </div>

                <form action="{{ route('admin.biens.store') }}" 
                    method="POST" 
                    enctype="multipart/form-data"
                    class="p-8 md:p-12 space-y-10">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        
                        {{-- COLONNE GAUCHE --}}
                        <div class="space-y-8">
                            
                            <div>
                                <h3 class="text-sm font-black uppercase text-blue-600 tracking-widest mb-6 flex items-center gap-2">
                                    <i class="fas fa-info-circle text-xs"></i> Informations générales
                                </h3>
                                
                                <div class="space-y-6">
                                    <div>
                                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Titre</label>
                                        <input type="text" name="titre" value="{{ old('titre') }}" required
                                               class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 font-bold">
                                        @error('titre') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Prix (FCFA)</label>
                                        <input type="number" name="prix" value="{{ old('prix') }}" required
                                               class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 font-bold">
                                        @error('prix') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                    </div>


                                    <div>
                                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Type</label>
                                        <select name="type" required
                                                class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 font-bold">
                                            <option value="">-- Choisir --</option>
                                            <option value="maison">Maison</option>
                                            <option value="appartement">Appartement</option>
                                            <option value="terrain">Terrain</option>
                                        </select>
                                        @error('type') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Localisation</label>
                                        <input type="text" name="localisation" value="{{ old('localisation') }}" required
                                               class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 font-bold">
                                        @error('localisation') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Statut</label>
                                        <select name="statut" required
                                                class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 font-bold">
                                            <option value="disponible">🟢 Disponible</option>
                                            <option value="en_attente">🟡 En attente</option>
                                            <option value="vendu">🔴 Vendu</option>
                                            <option value="loué">🔵 Loué</option>
                                        </select>
                                        @error('statut') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Agent assigné</label>
                                        <select name="user_id" required
                                                class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 font-bold">
                                            <option value="">-- Sélectionner un agent --</option>
                                            @foreach(\App\Models\User::where('role','agent')->get() as $agent)
                                                <option value="{{ $agent->id }}">
                                                    {{ $agent->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('user_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- COLONNE DROITE --}}
                        <div class="space-y-8">

                            <div>
                                <h3 class="text-sm font-black uppercase text-blue-600 tracking-widest mb-6 flex items-center gap-2">
                                    <i class="fas fa-pen-fancy text-xs"></i> Description
                                </h3>
                                <textarea name="description" rows="8" required
                                          class="w-full bg-slate-50 border-2 border-slate-50 rounded-[2rem] py-4 px-5 focus:bg-white focus:border-blue-500 font-medium">{{ old('description') }}</textarea>
                                @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <h3 class="text-sm font-black uppercase text-blue-600 tracking-widest mb-6 flex items-center gap-2">
                                    <i class="fas fa-image text-xs"></i> Image du bien
                                </h3>

                                <div class="border-2 border-dashed border-slate-200 rounded-3xl p-8 text-center bg-slate-50">
                                    <input type="file" name="image" accept="image/*" class="block mx-auto">
                                    <p class="text-xs text-slate-400 mt-3">Format accepté : JPG, PNG — max 2MB</p>
                                </div>
                                @error('image') <p class="text-red-500 text-sm mt-2">{{ $message }}</p> @enderror
                            </div>

                        </div>
                    </div>

                    <div class="flex justify-end pt-8 border-t border-slate-100">
                        <button type="submit"
                                class="bg-blue-600 text-white px-10 py-4 rounded-2xl font-black shadow-xl shadow-blue-200 hover:bg-blue-700 hover:scale-[1.05] transition-all flex items-center gap-3">
                            <span>Créer le bien</span>
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>