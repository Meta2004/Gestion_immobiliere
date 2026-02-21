<section class="max-w-4xl">
    <header class="flex items-center gap-4 mb-8">
        <div class="h-12 w-12 bg-rose-50 rounded-2xl flex items-center justify-center text-rose-600 border border-rose-100 shadow-sm">
            <i class="fas fa-exclamation-triangle text-xl"></i>
        </div>
        <div>
            <h2 class="text-2xl font-black text-slate-800 tracking-tight italic">
                {{ __('Zone de Danger') }}
            </h2>
            <p class="text-sm font-medium text-slate-500">
                {{ __('Actions irréversibles concernant votre identité numérique.') }}
            </p>
        </div>
    </header>

    <div class="bg-rose-50/30 rounded-[2.5rem] p-8 md:p-10 border border-rose-100 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="max-w-xl">
                <h3 class="text-lg font-black text-rose-900 mb-2 italic">{{ __('Supprimer définitivement le compte') }}</h3>
                <p class="text-sm text-rose-700/70 font-medium leading-relaxed">
                    {{ __('Une fois votre compte supprimé, toutes ses ressources et données seront définitivement effacées. Veuillez télécharger les données que vous souhaitez conserver avant de confirmer.') }}
                </p>
            </div>

            <x-danger-button
                x-data=""
                x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
                class="bg-rose-600 text-white px-8 py-4 rounded-2xl font-black shadow-xl shadow-rose-200 hover:bg-rose-700 transition-all whitespace-nowrap"
            >
                {{ __('Supprimer mon compte') }}
            </x-danger-button>
        </div>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-10 bg-white">
            @csrf
            @method('delete')

            <div class="text-center mb-8">
                <div class="h-16 w-16 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-times text-2xl"></i>
                </div>
                <h2 class="text-2xl font-black text-slate-900 tracking-tight">
                    {{ __('Êtes-vous absolument sûr ?') }}
                </h2>
                <p class="mt-3 text-sm text-slate-500 font-medium leading-relaxed px-4">
                    {{ __('Cette action est définitive. Pour confirmer que vous souhaitez supprimer votre compte, veuillez saisir votre mot de passe ci-dessous.') }}
                </p>
            </div>

            <div class="max-w-md mx-auto">
                <div class="space-y-2">
                    <x-input-label for="password" value="{{ __('Mot de passe de confirmation') }}" class="sr-only" />

                    <x-text-input
                        id="password"
                        name="password"
                        type="password"
                        class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl py-4 px-6 focus:bg-white focus:border-rose-500 focus:ring-0 transition-all font-bold text-center text-slate-700 shadow-none placeholder:text-slate-300"
                        placeholder="{{ __('Saisissez votre mot de passe') }}"
                    />

                    <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-center" />
                </div>

                <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center">
                    <button type="button" x-on:click="$dispatch('close')" class="px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest text-slate-400 hover:text-slate-600 transition-colors">
                        {{ __('Annuler l\'action') }}
                    </button>

                    <x-danger-button class="bg-rose-600 text-white px-10 py-4 rounded-2xl font-black shadow-xl shadow-rose-200 hover:bg-rose-700 transition-all uppercase text-xs tracking-widest">
                        {{ __('Confirmer la suppression') }}
                    </x-danger-button>
                </div>
            </div>
        </form>
    </x-modal>
</section>