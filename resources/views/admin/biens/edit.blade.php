<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-12">
        <div class="max-w-4xl mx-auto px-6">
            
            <div class="flex items-center justify-between mb-8">
                <nav class="flex items-center gap-2 text-sm font-bold text-slate-400">
                    <a href="{{ route('admin.biens.index') }}" class="hover:text-blue-600 transition-colors">Supervision</a>
                    <i class="fas fa-chevron-right text-[10px]"></i>
                    <span class="text-slate-600">Modifier l'annonce</span>
                </nav>
                <a href="{{ route('admin.biens.index') }}" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </a>
            </div>

            @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 overflow-hidden border border-slate-100">
                <div class="bg-slate-900 p-8 md:p-10 text-white relative">
                    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div>
                            <span class="text-blue-400 text-xs font-black uppercase tracking-[0.3em]">Édition du catalogue</span>
                            <h2 class="text-3xl font-black tracking-tight mt-1">{{ $bien->titre }}</h2>
                            <p class="text-slate-400 mt-2 flex items-center gap-2 font-medium">
                                <i class="fas fa-map-marker-alt text-blue-500"></i> {{ $bien->localisation ?? 'Localisation non définie' }}
                            </p>
                        </div>
                        <div class="bg-white/10 backdrop-blur-md px-6 py-4 rounded-3xl border border-white/10 text-right">
                            <span class="block text-[10px] font-black uppercase tracking-widest text-slate-300">Prix Actuel</span>
                            <span class="text-2xl font-black text-blue-400">{{ number_format($bien->prix, 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>
                </div>

                <form action="{{ route('admin.biens.update', $bien) }}" method="POST" class="p-8 md:p-12 space-y-10">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        
                        <div class="space-y-8">
                            <div>
                                <div class="space-y-2">
                                    <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Agent assigné</label>
                                    <select name="user_id" required class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700">
                                        <option value="">-- Sélectionner un agent --</option>
                                        @foreach($agents as $agent)
                                            <option value="{{ $agent->id }}" {{ old('user_id', $bien->user_id) == $agent->id ? 'selected' : '' }}>{{ $agent->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <h3 class="text-sm font-black uppercase text-blue-600 tracking-widest mb-6 flex items-center gap-2">
                                    <i class="fas fa-info-circle text-xs"></i> Informations générales
                                </h3>
                                
                                <div class="space-y-6">
                                    <div class="space-y-2">
                                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Titre de l'annonce</label>
                                        <input type="text" name="titre" value="{{ old('titre', $bien->titre) }}" required 
                                               class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700">
                                    </div>

                                    <div class="space-y-2">
                                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Prix de vente (FCFA)</label>
                                        <div class="relative">
                                            <input type="number" name="prix" value="{{ old('prix', $bien->prix) }}" required 
                                                   class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-10 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700">
                                            <i class="fas fa-tag absolute left-4 top-1/2 -translate-y-1/2 text-slate-300"></i>
                                        </div>
                                    </div>

                                    <div class="space-y-2">
                                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Type d'opération</label>
                                        <select name="transaction_type" required class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700">
                                            <option value="">-- Sélectionner --</option>
                                            <option value="vente" {{ old('transaction_type', $bien->transaction_type)=='vente' ? 'selected' : '' }}>Vente</option>
                                            <option value="location" {{ old('transaction_type', $bien->transaction_type)=='location' ? 'selected' : '' }}>Location</option>
                                        </select>
                                    </div>

                                    <div class="space-y-2">
                                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Type de bien</label>
                                        <select name="type" required class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700">
                                            <option value="">-- Sélectionner --</option>
                                            <option value="appartement" {{ old('type', $bien->type)=='appartement' ? 'selected' : '' }}>Appartement</option>
                                            <option value="maison" {{ old('type', $bien->type)=='maison' ? 'selected' : '' }}>Maison</option>
                                            <option value="villa" {{ old('type', $bien->type)=='villa' ? 'selected' : '' }}>Villa</option>
                                            <option value="terrain" {{ old('type', $bien->type)=='terrain' ? 'selected' : '' }}>Terrain</option>
                                            <option value="bureau" {{ old('type', $bien->type)=='bureau' ? 'selected' : '' }}>Bureau</option>
                                            <option value="commerce" {{ old('type', $bien->type)=='commerce' ? 'selected' : '' }}>Commerce</option>
                                            <option value="autre" {{ old('type', $bien->type)=='autre' ? 'selected' : '' }}>Autre</option>
                                        </select>
                                    </div>

                                    <div class="space-y-2">
                                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Localisation</label>
                                        <input type="text" name="localisation" value="{{ old('localisation', $bien->localisation) }}" required
                                               class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700">
                                        @error('localisation') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Quartier</label>
                                        <input type="text" name="quartier" value="{{ old('quartier', $bien->quartier) }}"
                                               class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700">
                                        @error('quartier') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Surface (m²)</label>
                                        <input type="number" step="0.01" name="surface" value="{{ old('surface', $bien->surface) }}"
                                               class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700">
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Latitude (GPS)</label>
                                            <input type="text" name="gps_lat" value="{{ old('gps_lat', $bien->gps_lat) }}"
                                                   class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700">
                                        </div>
                                        <div>
                                            <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Longitude (GPS)</label>
                                            <input type="text" name="gps_lng" value="{{ old('gps_lng', $bien->gps_lng) }}"
                                                   class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700">
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1 mb-2 block">Sélectionner les coordonnées (cliquer sur la carte)</label>
                                        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-sA+e2m0wVb0h2gVY3f4n2k0Q1p3wQw5f5s5b5v5Zc+I=" crossorigin="" />
                                        <div id="map-edit" class="w-full h-64 rounded-xl border border-slate-200"></div>
                                    </div>

                                    <script>
                                        function initEditMap() {
                                            const latInput = document.querySelector('input[name="gps_lat"]');
                                            const lngInput = document.querySelector('input[name="gps_lng"]');
                                            const localisationInput = document.querySelector('input[name="localisation"]');
                                            const initialLat = parseFloat(latInput.value) || null;
                                            const initialLng = parseFloat(lngInput.value) || null;
                                            const defaultCenter = { lat: 14.4974, lng: -14.4524 };

                                            const map = new google.maps.Map(document.getElementById('map-edit'), {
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
                                    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&libraries=places&callback=initEditMap" async defer></script>
                                </div>
                            </div>

                            <div>
                                <h3 class="text-sm font-black uppercase text-blue-600 tracking-widest mb-6 flex items-center gap-2">
                                    <i class="fas fa-toggle-on text-xs"></i> État de disponibilité
                                </h3>
                                <div class="p-6 bg-slate-50 rounded-[2rem] border border-slate-100">
                                    <select name="statut" required class="w-full bg-white border-2 border-white rounded-2xl py-3 px-4 focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700 shadow-sm">
                                        <option value="disponible" {{ old('statut', $bien->statut)=='disponible' ? 'selected' : '' }}>🟢 Disponible à la vente</option>
                                        <option value="en_attente" {{ old('statut', $bien->statut)=='en_attente' ? 'selected' : '' }}>🟡 Compromis en cours (Attente)</option>
                                        <option value="réservé" {{ old('statut', $bien->statut)=='réservé' ? 'selected' : '' }}>🟣 Réservé</option>
                                        <option value="vendu" {{ old('statut', $bien->statut)=='vendu' ? 'selected' : '' }}>🔴 Marquer comme Vendu</option>
                                        <option value="loué" {{ old('statut', $bien->statut)=='loué' ? 'selected' : '' }}>🔵 Loué</option>
                                        <option value="archivé" {{ old('statut', $bien->statut)=='archivé' ? 'selected' : '' }}>🔒 Archivé</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-8">
                            <div>
                                <h3 class="text-sm font-black uppercase text-blue-600 tracking-widest mb-6 flex items-center gap-2">
                                    <i class="fas fa-pen-fancy text-xs"></i> Présentation du bien
                                </h3>
                                <div class="space-y-2">
                                    <label class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">Description détaillée</label>
                                    <textarea name="description" rows="10" required 
                                              placeholder="Décrivez les atouts du bien..."
                                              class="w-full bg-slate-50 border-2 border-slate-50 rounded-[2rem] py-4 px-5 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-medium text-slate-600 leading-relaxed">{{ old('description', $bien->description) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-8 border-t border-slate-100">
                        <div class="text-xs text-slate-400 font-medium">
                            Dernière modification : {{ $bien->updated_at->format('d/m/Y à H:i') }}
                        </div>
                        <div class="flex gap-4">
                            <button type="reset" class="px-6 py-4 text-slate-400 font-bold hover:text-slate-600 transition-colors">
                                Réinitialiser
                            </button>
                            <button type="submit" class="bg-blue-600 text-white px-10 py-4 rounded-2xl font-black shadow-xl shadow-blue-200 hover:bg-blue-700 hover:scale-[1.05] active:scale-95 transition-all flex items-center gap-3">
                                <span>Enregistrer les modifications</span>
                                <i class="fas fa-save"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>