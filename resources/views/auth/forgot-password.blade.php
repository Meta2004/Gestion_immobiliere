<x-guest-layout>
    <div class="relative min-h-screen bg-slate-50 py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl rounded-[2rem] overflow-hidden bg-white shadow-2xl border border-slate-200">
                <div class="grid lg:grid-cols-[1.2fr_0.8fr]">
                    <div class="p-12 lg:p-16">
                        <span class="inline-flex rounded-full bg-slate-100 px-4 py-2 text-xs uppercase tracking-[0.35em] text-slate-500">Mot de passe oublié</span>
                        <h1 class="mt-8 text-4xl font-black text-slate-900">Réinitialisation du mot de passe</h1>
                        <p class="mt-4 text-slate-600">Entrez votre adresse email et nous vous enverrons un lien pour choisir un nouveau mot de passe.</p>

                        <div class="mt-10">
                            <x-auth-session-status class="mb-4" :status="session('status')" />

                            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                                @csrf

                                <div>
                                    <label for="email" class="block text-sm font-bold text-slate-700 mb-2">Email</label>
                                    <div class="relative">
                                        <x-text-input id="email" class="block w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 pl-12 text-sm text-slate-900 focus:border-blue-500 focus:ring-blue-200 focus:ring-2" type="email" name="email" :value="old('email')" required autofocus />
                                        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><i class="fas fa-envelope"></i></span>
                                    </div>
                                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-500" />
                                </div>

                                <div class="flex justify-end">
                                    <x-primary-button class="rounded-3xl px-8 py-3">
                                        {{ __('Envoyer le lien de réinitialisation') }}
                                    </x-primary-button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="hidden lg:block bg-blue-600 p-12 text-white">
                        <h2 class="text-3xl font-black">Besoin d'aide ?</h2>
                        <p class="mt-4 text-slate-100">Nous vous envoyons un email sécurisé pour reprendre l'accès à votre compte.</p>
                        <ul class="mt-8 space-y-4 text-sm text-slate-100/90">
                            <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-white/10">✓</span> Vérification sécurisée</li>
                            <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-white/10">✓</span> Processus facile</li>
                            <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-white/10">✓</span> Support disponible</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
