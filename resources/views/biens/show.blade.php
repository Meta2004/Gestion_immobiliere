<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $bien->titre }} - ImmoGestion</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased">

    <header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-100">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-black text-blue-600 tracking-tighter italic">Immo<span class="text-slate-900">Gestion.</span></a>

            <nav class="hidden md:flex items-center space-x-8">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-slate-900 text-white rounded-xl font-bold hover:bg-blue-600 transition-all shadow-lg shadow-blue-900/10">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="font-bold text-slate-600 hover:text-blue-600 transition">Connexion</a>
                    <a href="{{ route('register') }}" class="px-5 py-2.5 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200">Commencer</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="py-12">
        <div class="container mx-auto px-4 max-w-6xl">
            
            <nav class="flex mb-8 text-sm text-slate-400 font-medium">
                <a href="/" class="hover:text-blue-600">Accueil</a>
                <span class="mx-2">/</span>
                <span class="text-slate-600">{{ $bien->titre }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                
                <div class="lg:col-span-2 space-y-8">
                    <div class="relative group overflow-hidden rounded-[2.5rem] shadow-2xl">
                        <img src="{{ asset('storage/'.$bien->image) }}" alt="{{ $bien->titre }}" class="w-full h-[500px] object-cover transition-transform duration-700 group-hover:scale-105">
                        <div class="absolute top-6 left-6 flex gap-2">
                            <span class="px-4 py-2 bg-white/90 backdrop-blur text-blue-600 font-bold rounded-full text-xs uppercase shadow-sm">{{ $bien->type }}</span>
                            <span class="px-4 py-2 bg-emerald-500 text-white font-bold rounded-full text-xs uppercase shadow-sm">{{ $bien->statut }}</span>
                        </div>
                    </div>

                    <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100">
                        <h1 class="text-4xl font-black text-slate-900 mb-6 leading-tight">{{ $bien->titre }}</h1>
                        <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center">
                            <i class="fas fa-info-circle text-blue-600 mr-3"></i> Description du bien
                        </h3>
                        <p class="text-slate-600 leading-relaxed text-lg italic border-l-4 border-blue-50 pl-6 mb-4">
                            {{ $bien->description }}
                        </p>
                        <div class="flex items-center mb-2">
                            <i class="fas fa-map-marker-alt text-blue-600 mr-2"></i>
                            <span class="text-slate-700 font-bold">Localisation :</span>
                            <span class="ml-2 text-slate-500">{{ $bien->localisation ?? 'Non renseignée' }}</span>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-blue-600 p-8 rounded-[2.5rem] text-white shadow-xl shadow-blue-200 relative overflow-hidden">
                        <div class="relative z-10">
                            <p class="text-blue-100 text-sm font-bold uppercase tracking-widest mb-2">Prix demandé</p>
                            <h2 class="text-4xl font-black mb-6">{{ number_format($bien->prix, 0, ',', ' ') }} <span class="text-xl">FCFA</span></h2>
                            @if($bien->statut === 'disponible')
                                <form action="{{ route('client.demande.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="bien_id" value="{{ $bien->id }}">
                                    <input type="hidden" name="type" value="vente"> <!-- ou 'loue' si location -->
                                    <button type="submit" class="w-full py-4 bg-white text-blue-600 font-black rounded-2xl hover:bg-slate-900 hover:text-white transition-all shadow-lg">
                                        <i class="fas fa-envelope mr-2"></i> Demander ce bien
                                    </button>
                                </form>
                            @else
                                <button class="w-full py-4 bg-gray-300 text-gray-500 font-black rounded-2xl cursor-not-allowed" disabled>
                                    <i class="fas fa-ban mr-2"></i> Ce bien n'est plus disponible
                                </button>
                            @endif
                        </div>
                        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
                    </div>

                    @if($bien->agent)
                    <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-slate-100 flex items-center gap-4">
                        <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 text-xl font-bold">
                            {{ substr($bien->agent->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 font-bold uppercase tracking-tighter">Agent responsable</p>
                            <p class="text-lg font-bold text-slate-900">{{ $bien->agent->name }}</p>
                        </div>
                    </div>
                    @endif

                    <a href="{{ url('/') }}" class="flex items-center justify-center gap-2 text-slate-400 font-bold hover:text-blue-600 transition-colors py-4">
                        <i class="fas fa-arrow-left text-sm"></i>
                        Retour aux annonces
                    </a>
                </div>
            </div>
        </div>
    </main>

    <!-- <footer class="bg-white border-t border-slate-100 py-12">
        <div class="container mx-auto px-6 text-center">
            <p class="text-2xl font-black text-blue-600 tracking-tighter italic mb-4">Immo<span class="text-slate-900">Gestion.</span></p>
            <p class="text-slate-400 text-sm">© {{ date('Y') }} — Tous droits réservés.</p>
        </div>
    </footer> -->

</body>
</html>