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
                                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Type d'opération</label>
                                        <select name="transaction_type" required
                                                class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 font-bold">
                                            <option value="">-- Choisir --</option>
                                            <option value="vente" {{ old('transaction_type')=='vente' ? 'selected' : '' }}>Vente</option>
                                            <option value="location" {{ old('transaction_type')=='location' ? 'selected' : '' }}>Location</option>
                                        </select>
                                        @error('transaction_type') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Type</label>
                                        <select name="type" required
                                                class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 font-bold">
                                            <option value="">-- Choisir --</option>
                                            <option value="maison">Maison</option>
                                            <option value="appartement">Appartement</option>
                                            <option value="villa">Villa</option>
                                            <option value="terrain">Terrain</option>
                                            <option value="bureau">Bureau</option>
                                            <option value="commerce">Commerce</option>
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
                                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Quartier</label>
                                        <input type="text" name="quartier" value="{{ old('quartier') }}" 
                                               class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 font-bold">
                                        @error('quartier') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Surface (m²)</label>
                                        <input type="number" step="0.01" name="surface" value="{{ old('surface') }}"
                                               class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 font-bold">
                                        @error('surface') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Latitude (GPS)</label>
                                            <input type="text" name="gps_lat" value="{{ old('gps_lat') }}"
                                                   class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 font-bold">
                                            @error('gps_lat') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                        </div>
                                        <div>
                                            <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Longitude (GPS)</label>
                                            <input type="text" name="gps_lng" value="{{ old('gps_lng') }}"
                                                   class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 font-bold">
                                            @error('gps_lng') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1 mb-2 block">Sélectionner les coordonnées (cliquer sur la carte)</label>
                                        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-sA+e2m0wVb0h2gVY3f4n2k0Q1p3wQw5f5s5b5v5Zc+I=" crossorigin="" />
                                        <div id="map" class="w-full h-64 rounded-xl border border-slate-200"></div>
                                    </div>

                                    <script>
                                        function initCreateMap() {
                                            const latInput = document.querySelector('input[name="gps_lat"]');
                                            const lngInput = document.querySelector('input[name="gps_lng"]');
                                            const localisationInput = document.querySelector('input[name="localisation"]');
                                            const initialLat = parseFloat(latInput.value) || null;
                                            const initialLng = parseFloat(lngInput.value) || null;
                                            const defaultCenter = { lat: 14.4974, lng: -14.4524 };

                                            const map = new google.maps.Map(document.getElementById('map'), {
                                                center: initialLat && initialLng ? { lat: initialLat, lng: initialLng } : defaultCenter,
                                                zoom: initialLat && initialLng ? 15 : 7,
                                            });

                                            let marker = null;
                                            if (initialLat && initialLng) {
                                                marker = new google.maps.Marker({
                                                    position: { lat: initialLat, lng: initialLng },
                                                    map: map,
                                                    draggable: true,
                                                });
                                                marker.addListener('dragend', function(event) {
                                                    latInput.value = event.latLng.lat().toFixed(6);
                                                    lngInput.value = event.latLng.lng().toFixed(6);
                                                });
                                            }

                                            map.addListener('click', function(event) {
                                                const latlng = event.latLng;
                                                if (!marker) {
                                                    marker = new google.maps.Marker({
                                                        position: latlng,
                                                        map: map,
                                                        draggable: true,
                                                    });
                                                    marker.addListener('dragend', function(event) {
                                                        latInput.value = event.latLng.lat().toFixed(6);
                                                        lngInput.value = event.latLng.lng().toFixed(6);
                                                    });
                                                } else {
                                                    marker.setPosition(latlng);
                                                }
                                                latInput.value = latlng.lat().toFixed(6);
                                                lngInput.value = latlng.lng().toFixed(6);
                                            });

                                            const autocomplete = new google.maps.places.Autocomplete(localisationInput);
                                            autocomplete.addListener('place_changed', function() {
                                                const place = autocomplete.getPlace();
                                                if (!place.geometry) return;
                                                const latlng = place.geometry.location;
                                                map.setCenter(latlng);
                                                map.setZoom(15);
                                                if (!marker) {
                                                    marker = new google.maps.Marker({
                                                        map: map,
                                                        position: latlng,
                                                        draggable: true,
                                                    });
                                                    marker.addListener('dragend', function(event) {
                                                        latInput.value = event.latLng.lat().toFixed(6);
                                                        lngInput.value = event.latLng.lng().toFixed(6);
                                                    });
                                                } else {
                                                    marker.setPosition(latlng);
                                                }
                                                latInput.value = latlng.lat().toFixed(6);
                                                lngInput.value = latlng.lng().toFixed(6);
                                            });
                                        }
                                    </script>
                                    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&libraries=places&callback=initCreateMap" async defer></script>

                                    <div>
                                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Statut</label>
                                        <select name="statut" required
                                                class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 font-bold">
                                            <option value="disponible">🟢 Disponible</option>
                                            <option value="en_attente">🟡 En attente</option>
                                            <option value="réservé">🟣 Réservé</option>
                                            <option value="vendu">🔴 Vendu</option>
                                            <option value="loué">🔵 Loué</option>
                                            <option value="archivé">🔒 Archivé</option>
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