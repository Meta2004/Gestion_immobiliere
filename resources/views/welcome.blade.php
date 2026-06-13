@extends('layouts.app')

@section('content')
    <div class="relative overflow-hidden bg-slate-50">
        <section class="relative bg-cover bg-center h-[520px] flex items-center" style="background-image: url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');">
            <div class="absolute inset-0 bg-slate-950/70"></div>
            <div class="relative container mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
                <div class="max-w-3xl mx-auto py-24">
                    <p class="text-sm uppercase tracking-[0.35em] text-sky-300 mb-4">ImmoGestion</p>
                    <h1 class="text-4xl md:text-6xl font-black leading-tight mb-6">Trouvez le bien immobilier idéal</h1>
                    <p class="text-lg md:text-xl text-slate-200 mb-8">Achetez, louez ou investissez en toute confiance avec notre sélection de biens disponibles.</p>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="{{ route('biens.index') }}" class="inline-flex items-center justify-center rounded-full bg-blue-600 px-8 py-4 text-sm font-bold uppercase tracking-wide text-white shadow-xl shadow-blue-500/20 hover:bg-blue-700 transition">Voir les biens</a>
                        @guest
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full bg-white px-8 py-4 text-sm font-bold uppercase tracking-wide text-slate-900 shadow-lg shadow-slate-900/10 hover:bg-slate-100 transition">Créer un compte</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-full bg-white px-8 py-4 text-sm font-bold uppercase tracking-wide text-slate-900 shadow-lg shadow-slate-900/10 hover:bg-slate-100 transition">Accéder au tableau de bord</a>
                        @endguest
                    </div>
                </div>
            </div>
        </section>

        <section class="py-16">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <p class="text-sm uppercase tracking-[0.35em] text-slate-400 mb-3">Biens récents</p>
                    <h2 class="text-3xl md:text-4xl font-black text-slate-900">Nos meilleures offres disponibles</h2>
                </div>

                <div class="grid gap-8 lg:grid-cols-3">
                    @foreach($biens as $bien)
                        <div class="rounded-[2rem] overflow-hidden border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                            <img src="{{ asset('storage/'.$bien->image) }}" alt="{{ $bien->titre }}" class="h-56 w-full object-cover">
                            <div class="p-6">
                                <span class="inline-flex rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.25em] text-sky-700">{{ ucfirst($bien->transaction_type ?? 'Vente') }}</span>
                                <h3 class="mt-4 text-2xl font-black text-slate-900">{{ $bien->titre }}</h3>
                                <p class="mt-3 text-slate-600 leading-relaxed">{{ \Illuminate\Support\Str::limit($bien->description, 80) }}</p>
                                <div class="mt-6 flex items-center justify-between gap-4">
                                    <span class="text-xl font-black text-slate-900">{{ number_format($bien->prix, 0, ',', ' ') }} FCFA</span>
                                    <a href="{{ route('biens.show', $bien->id) }}" class="rounded-full bg-blue-600 px-5 py-3 text-sm font-bold uppercase tracking-wide text-white hover:bg-blue-700 transition">Voir</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="bg-slate-900 py-16 text-white">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid gap-10 lg:grid-cols-3">
                    <div class="rounded-[2rem] border border-white/10 bg-white/5 p-8 shadow-2xl shadow-slate-950/10">
                        <div class="mb-5 inline-flex h-14 w-14 items-center justify-center rounded-3xl bg-blue-500 text-white text-2xl">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3 class="text-2xl font-black mb-3">Explorez</h3>
                        <p class="text-slate-300">Parcourez rapidement des biens triés par statut, type et localisation.</p>
                    </div>
                    <div class="rounded-[2rem] border border-white/10 bg-white/5 p-8 shadow-2xl shadow-slate-950/10">
                        <div class="mb-5 inline-flex h-14 w-14 items-center justify-center rounded-3xl bg-amber-400 text-slate-900 text-2xl">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h3 class="text-2xl font-black mb-3">Contactez</h3>
                        <p class="text-slate-300">Envoyez une demande ou planifiez une visite directement depuis le détail du bien.</p>
                    </div>
                    <div class="rounded-[2rem] border border-white/10 bg-white/5 p-8 shadow-2xl shadow-slate-950/10">
                        <div class="mb-5 inline-flex h-14 w-14 items-center justify-center rounded-3xl bg-emerald-500 text-white text-2xl">
                            <i class="fas fa-home"></i>
                        </div>
                        <h3 class="text-2xl font-black mb-3">Finalisez</h3>
                        <p class="text-slate-300">Suivez votre transaction, gérez vos demandes et réalisez votre projet immobilier sereinement.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-16 bg-white">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid gap-8 lg:grid-cols-3">
                    <div>
                        <h4 class="text-lg font-semibold text-slate-900 mb-4">Contact</h4>
                        <p class="text-slate-600 mb-2"><i class="fas fa-phone mr-2"></i>+221 77 123 45 67</p>
                        <p class="text-slate-600 mb-2"><i class="fas fa-envelope mr-2"></i>contact@immogestion.sn</p>
                        <p class="text-slate-600"><i class="fas fa-map-marker-alt mr-2"></i>Dakar, Sénégal</p>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold text-slate-900 mb-4">Liens utiles</h4>
                        <ul class="space-y-3 text-slate-600">
                            <li><a href="{{ url('/') }}" class="hover:text-slate-900 transition">Accueil</a></li>
                            <li><a href="{{ route('biens.index') }}" class="hover:text-slate-900 transition">Biens</a></li>
                            <li><a href="{{ route('contact') }}" class="hover:text-slate-900 transition">Contact</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold text-slate-900 mb-4">Suivez-nous</h4>
                        <div class="flex items-center gap-4 text-slate-600">
                            <a href="#" class="hover:text-slate-900 transition"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="hover:text-slate-900 transition"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="hover:text-slate-900 transition"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
                <div class="mt-12 border-t border-slate-200 pt-6 text-center text-sm text-slate-500">
                    © {{ date('Y') }} ImmoGestion. Tous droits réservés.
                </div>
            </div>
        </section>
    </div>
@endsection