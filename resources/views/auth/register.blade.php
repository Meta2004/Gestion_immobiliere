<x-guest-layout>
    <div class="relative min-h-screen bg-slate-50 py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-[1.5fr_1fr] items-center rounded-[2rem] overflow-hidden bg-white shadow-2xl border border-slate-200">
                <div class="p-10 lg:p-16">
                    <span class="inline-flex rounded-full bg-slate-100 px-4 py-2 text-xs uppercase tracking-[0.35em] text-slate-500">Inscription</span>
                    <h1 class="mt-8 text-4xl font-black text-slate-900">Rejoignez ImmoGestion</h1>
                    <p class="mt-4 max-w-xl text-slate-600">Créez votre compte pour suivre vos biens, gérer vos visites et faciliter vos transactions.</p>

                    <form method="POST" action="{{ route('register') }}" class="mt-12 space-y-6">
                        @csrf

                        <div>
                            <label for="name" class="block text-sm font-bold text-slate-700 mb-2">Nom complet</label>
                            <div class="relative">
                                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Kane Mouhamed"
                                       class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 pl-12 text-sm text-slate-900 focus:border-blue-500 focus:ring-blue-200 focus:ring-2 outline-none" />
                                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                    <i class="fas fa-user"></i>
                                </span>
                            </div>
                            <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm text-red-500" />
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-bold text-slate-700 mb-2">Email</label>
                            <div class="relative">
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="votre@email.com"
                                       class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 pl-12 text-sm text-slate-900 focus:border-blue-500 focus:ring-blue-200 focus:ring-2 outline-none" />
                                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                    <i class="fas fa-envelope"></i>
                                </span>
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-500" />
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-bold text-slate-700 mb-2">Mot de passe</label>
                            <div class="relative">
                                <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="••••••••"
                                       class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 pl-12 text-sm text-slate-900 focus:border-blue-500 focus:ring-blue-200 focus:ring-2 outline-none" />
                                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                    <i class="fas fa-lock"></i>
                                </span>
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-500" />
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-bold text-slate-700 mb-2">Confirmer le mot de passe</label>
                            <div class="relative">
                                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••"
                                       class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 pl-12 text-sm text-slate-900 focus:border-blue-500 focus:ring-blue-200 focus:ring-2 outline-none" />
                                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                    <i class="fas fa-lock"></i>
                                </span>
                            </div>
                        </div>

                        <button type="submit" class="w-full rounded-3xl bg-blue-600 px-5 py-3 text-sm font-bold uppercase tracking-[0.2em] text-white shadow-lg shadow-blue-600/20 hover:bg-blue-700 transition">S'inscrire</button>
                    </form>

                    <p class="mt-8 text-sm text-slate-600">Vous avez déjà un compte ? <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:text-blue-800 transition">Connectez-vous</a>.</p>
                </div>

                <div class="hidden lg:block bg-blue-600 px-10 py-12 text-white">
                    <h2 class="text-3xl font-black">Accédez plus vite à vos biens</h2>
                    <p class="mt-4 text-slate-100">Gérez vos recherches, visualisez vos visites programmées et suivez l’avancement de chaque transaction en un seul endroit.</p>
                    <ul class="mt-8 space-y-4 text-sm text-slate-100/90">
                        <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-white/10 text-blue-100">✓</span> Suivi des demandes</li>
                        <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-white/10 text-blue-100">✓</span> Gestion de vos visites</li>
                        <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-white/10 text-blue-100">✓</span> Tableau de bord personnalisé</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>