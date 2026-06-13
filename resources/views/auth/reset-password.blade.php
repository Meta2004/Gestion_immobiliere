<x-guest-layout>
    <div class="relative min-h-screen bg-slate-50 py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl rounded-[2rem] overflow-hidden bg-white shadow-2xl border border-slate-200">
                <div class="grid lg:grid-cols-[1.3fr_0.7fr]">
                    <div class="p-12 lg:p-16">
                        <span class="inline-flex rounded-full bg-slate-100 px-4 py-2 text-xs uppercase tracking-[0.35em] text-slate-500">Réinitialiser le mot de passe</span>
                        <h1 class="mt-8 text-4xl font-black text-slate-900">Choisissez un nouveau mot de passe</h1>
                        <p class="mt-4 text-slate-600">Entrez votre adresse e-mail et votre nouveau mot de passe pour sécuriser à nouveau votre compte.</p>

                        <form method="POST" action="{{ route('password.store') }}" class="mt-10 space-y-6">
                            @csrf
                            <input type="hidden" name="token" value="{{ $request->route('token') }}">

                            <div>
                                <label for="email" class="block text-sm font-bold text-slate-700 mb-2">Email</label>
                                <div class="relative">
                                    <x-text-input id="email" class="block w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 pl-12 text-sm text-slate-900 focus:border-blue-500 focus:ring-blue-200 focus:ring-2" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
                                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><i class="fas fa-envelope"></i></span>
                                </div>
                                <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-500" />
                            </div>

                            <div>
                                <label for="password" class="block text-sm font-bold text-slate-700 mb-2">Nouveau mot de passe</label>
                                <div class="relative">
                                    <x-text-input id="password" class="block w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 pl-12 text-sm text-slate-900 focus:border-blue-500 focus:ring-blue-200 focus:ring-2" type="password" name="password" required autocomplete="new-password" />
                                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><i class="fas fa-lock"></i></span>
                                </div>
                                <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-500" />
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-sm font-bold text-slate-700 mb-2">Confirmez le mot de passe</label>
                                <div class="relative">
                                    <x-text-input id="password_confirmation" class="block w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 pl-12 text-sm text-slate-900 focus:border-blue-500 focus:ring-blue-200 focus:ring-2" type="password" name="password_confirmation" required autocomplete="new-password" />
                                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><i class="fas fa-lock"></i></span>
                                </div>
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-red-500" />
                            </div>

                            <div class="flex justify-end">
                                <x-primary-button class="rounded-3xl px-8 py-3">
                                    {{ __('Réinitialiser le mot de passe') }}
                                </x-primary-button>
                            </div>
                        </form>
                    </div>

                    <div class="hidden lg:block bg-blue-600 p-12 text-white">
                        <h2 class="text-3xl font-black">Accès sécurisé</h2>
                        <p class="mt-4 text-slate-100">Votre compte reste protégé par une réinitialisation sécurisée et simple à utiliser.</p>
                        <ul class="mt-8 space-y-4 text-sm text-slate-100/90">
                            <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-white/10">✓</span> Nouveau mot de passe sécurisé</li>
                            <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-white/10">✓</span> Lien envoyé par email</li>
                            <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-white/10">✓</span> Disponible 24/7</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
