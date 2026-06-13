<x-guest-layout>
    <div class="relative min-h-screen bg-slate-50 py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl rounded-[2rem] overflow-hidden bg-white shadow-2xl border border-slate-200">
                <div class="grid lg:grid-cols-[1.2fr_0.8fr]">
                    <div class="p-12 lg:p-16">
                        <span class="inline-flex rounded-full bg-slate-100 px-4 py-2 text-xs uppercase tracking-[0.35em] text-slate-500">Confirmation</span>
                        <h1 class="mt-8 text-4xl font-black text-slate-900">Confirmer votre mot de passe</h1>
                        <p class="mt-4 text-slate-600">Vous êtes sur une zone sécurisée. Confirmez votre mot de passe avant de continuer.</p>

                        <form method="POST" action="{{ route('password.confirm') }}" class="mt-10 space-y-6">
                            @csrf

                            <div>
                                <label for="password" class="block text-sm font-bold text-slate-700 mb-2">Mot de passe</label>
                                <div class="relative">
                                    <x-text-input id="password" class="block w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 pl-12 text-sm text-slate-900 focus:border-blue-500 focus:ring-blue-200 focus:ring-2" type="password" name="password" required autocomplete="current-password" />
                                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><i class="fas fa-lock"></i></span>
                                </div>
                                <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-500" />
                            </div>

                            <div class="flex justify-end">
                                <x-primary-button class="rounded-3xl px-8 py-3">
                                    {{ __('Confirmer') }}
                                </x-primary-button>
                            </div>
                        </form>
                    </div>

                    <div class="hidden lg:block bg-blue-600 p-12 text-white">
                        <h2 class="text-3xl font-black">Sécurité renforcée</h2>
                        <p class="mt-4 text-slate-100">Avant d’accéder à cette page, nous vérifions votre identité pour protéger vos données.</p>
                        <ul class="mt-8 space-y-4 text-sm text-slate-100/90">
                            <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-white/10">✓</span> Vérification immédiate</li>
                            <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-white/10">✓</span> Session sécurisée</li>
                            <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-white/10">✓</span> Protection des accès</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
