<x-guest-layout>
    <div class="relative min-h-screen bg-slate-50 py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl rounded-[2rem] overflow-hidden bg-white shadow-2xl border border-slate-200">
                <div class="grid lg:grid-cols-[1.2fr_0.8fr]">
                    <div class="p-12 lg:p-16">
                        <span class="inline-flex rounded-full bg-slate-100 px-4 py-2 text-xs uppercase tracking-[0.35em] text-slate-500">Vérification email</span>
                        <h1 class="mt-8 text-4xl font-black text-slate-900">Vérifiez votre adresse e-mail</h1>
                        <p class="mt-4 text-slate-600">Merci de vous être inscrit(e). Cliquez sur le lien envoyé à votre adresse pour confirmer votre compte.</p>

                        @if (session('status') == 'verification-link-sent')
                            <div class="mt-6 rounded-3xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
                                {{ __('Un nouveau lien de vérification a été envoyé à l’adresse email que vous avez fournie lors de l’inscription.') }}
                            </div>
                        @endif

                        <div class="mt-10 space-y-4">
                            <form method="POST" action="{{ route('verification.send') }}">
                                @csrf
                                <x-primary-button class="w-full rounded-3xl px-8 py-3">
                                    {{ __('Renvoyer l’email de vérification') }}
                                </x-primary-button>
                            </form>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-8 py-3 text-sm font-bold text-slate-700 hover:bg-slate-100 transition">
                                    {{ __('Se déconnecter') }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="hidden lg:block bg-blue-600 p-12 text-white">
                        <h2 class="text-3xl font-black">Un compte sécurisé</h2>
                        <p class="mt-4 text-slate-100">La vérification email protège votre profil et garantit un accès fiable à nos services.</p>
                        <ul class="mt-8 space-y-4 text-sm text-slate-100/90">
                            <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-white/10">✓</span> Validation rapide</li>
                            <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-white/10">✓</span> Sécurité renforcée</li>
                            <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-white/10">✓</span> Support accessible</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
