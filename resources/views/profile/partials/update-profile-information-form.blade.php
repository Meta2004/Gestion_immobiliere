<section class="max-w-4xl">
    <header class="flex items-center gap-4 mb-8">
        <div class="h-12 w-12 bg-blue-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-blue-200">
            <i class="fas fa-user-edit text-xl"></i>
        </div>
        <div>
            <h2 class="text-2xl font-black text-slate-800 tracking-tight italic">
                {{ __('Informations Personnelles') }}
            </h2>
            <p class="text-sm font-medium text-slate-500">
                {{ __("Gérez les détails de votre compte et votre adresse de contact.") }}
            </p>
        </div>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <div class="bg-white rounded-[2.5rem] p-8 md:p-10 shadow-sm border border-slate-100">
        <form method="post" action="{{ route('profile.update') }}" class="space-y-8">
            @csrf
            @method('patch')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <x-input-label for="name" class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1" :value="__('Nom Complet')" />
                    <x-text-input id="name" name="name" type="text" 
                        class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700 shadow-none" 
                        :value="old('name', $user->name)" required autofocus autocomplete="name" />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div class="space-y-2">
                    <x-input-label for="email" class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1" :value="__('Adresse Email')" />
                    <x-text-input id="email" name="email" type="email" 
                        class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700 shadow-none" 
                        :value="old('email', $user->email)" required autocomplete="username" />
                    <x-input-error class="mt-2" :messages="$errors->get('email')" />

                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                        <div class="mt-4 p-4 bg-amber-50 rounded-2xl border border-amber-100">
                            <p class="text-xs font-bold text-amber-700">
                                {{ __('Votre adresse email n\'est pas vérifiée.') }}
                                <button form="send-verification" class="block mt-1 underline text-amber-800 hover:text-amber-900 font-black uppercase tracking-tighter">
                                    {{ __('Cliquez ici pour renvoyer l\'email de vérification.') }}
                                </button>
                            </p>

                            @if (session('status') === 'verification-link-sent')
                                <p class="mt-2 font-black text-[10px] uppercase text-emerald-600 tracking-widest">
                                    {{ __('Un nouveau lien a été envoyé.') }}
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <div class="pt-6 border-t border-slate-50 flex items-center gap-4">
                <button type="submit" class="bg-slate-900 text-white px-10 py-4 rounded-2xl font-black shadow-xl shadow-slate-200 hover:bg-blue-600 hover:scale-[1.02] active:scale-95 transition-all flex items-center gap-3">
                    <span>{{ __('Enregistrer les modifications') }}</span>
                    <i class="fas fa-check-circle text-blue-400"></i>
                </button>

                @if (session('status') === 'profile-updated')
                    <div x-data="{ show: true }"
                         x-show="show"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-x-4"
                         x-transition:enter-end="opacity-100 translate-x-0"
                         x-init="setTimeout(() => show = false, 3000)"
                         class="flex items-center gap-2 text-emerald-600 font-bold text-sm">
                        <i class="fas fa-check"></i>
                        <span>{{ __('Profil mis à jour avec succès.') }}</span>
                    </div>
                @endif
            </div>
        </form>
    </div>
</section>