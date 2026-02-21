<section class="max-w-4xl">
    <header class="flex items-center gap-4 mb-8">
        <div class="h-12 w-12 bg-slate-900 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-slate-200">
            <i class="fas fa-shield-virus text-xl text-blue-400"></i>
        </div>
        <div>
            <h2 class="text-2xl font-black text-slate-800 tracking-tight italic">
                {{ __('Sécurité du Compte') }}
            </h2>
            <p class="text-sm font-medium text-slate-500">
                {{ __('Utilisez un mot de passe long et complexe pour garantir la sécurité de vos données.') }}
            </p>
        </div>
    </header>

    <div class="bg-white rounded-[2.5rem] p-8 md:p-10 shadow-sm border border-slate-100 relative overflow-hidden">
        <i class="fas fa-lock absolute -right-4 -top-4 text-slate-50 text-8xl opacity-50"></i>

        <form method="post" action="{{ route('password.update') }}" class="space-y-8 relative z-10">
            @csrf
            @method('put')

            <div class="grid grid-cols-1 md:grid-cols-2.5 gap-8">
                
                <div class="space-y-2">
                    <x-input-label for="update_password_current_password" class="text-[10px] font-black uppercase text-blue-600 tracking-widest ml-1" :value="__('Mot de passe actuel')" />
                    <div class="relative">
                        <x-text-input id="update_password_current_password" name="current_password" type="password" 
                            class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700 shadow-none" 
                            autocomplete="current-password" />
                        <i class="fas fa-key absolute right-4 top-1/2 -translate-y-1/2 text-slate-200 text-xs"></i>
                    </div>
                    <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                </div>

                <div class="space-y-2">
                    <x-input-label for="update_password_password" class="text-[10px] font-black uppercase text-blue-600 tracking-widest ml-1" :value="__('Nouveau mot de passe')" />
                    <div class="relative">
                        <x-text-input id="update_password_password" name="password" type="password" 
                            class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-600 focus:ring-0 transition-all font-bold text-slate-700 shadow-none" 
                            autocomplete="new-password" />
                        <i class="fas fa-fingerprint absolute right-4 top-1/2 -translate-y-1/2 text-blue-200 text-xs"></i>
                    </div>
                    <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                </div>

                <div class="space-y-2">
                    <x-input-label for="update_password_password_confirmation" class="text-[10px] font-black uppercase text-blue-600 tracking-widest ml-1" :value="__('Confirmer le mot de passe')" />
                    <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" 
                        class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl py-3 px-4 focus:bg-white focus:border-blue-500 focus:ring-0 transition-all font-bold text-slate-700 shadow-none" 
                        autocomplete="new-password" />
                    <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                </div>
            </div>

            <div class="pt-6 border-t border-slate-50 flex items-center gap-4">
                <button type="submit" class="bg-blue-600 text-white px-10 py-4 rounded-2xl font-black shadow-xl shadow-blue-200 hover:bg-blue-700 hover:scale-[1.02] active:scale-95 transition-all flex items-center gap-3">
                    <span>{{ __('Mettre à jour') }}</span>
                    <i class="fas fa-lock-open text-blue-200"></i>
                </button>

                @if (session('status') === 'password-updated')
                    <div x-data="{ show: true }"
                         x-show="show"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-x-4"
                         x-transition:enter-end="opacity-100 translate-x-0"
                         x-init="setTimeout(() => show = false, 3000)"
                         class="flex items-center gap-2 text-emerald-600 font-bold text-sm">
                        <div class="h-6 w-6 rounded-full bg-emerald-100 flex items-center justify-center">
                            <i class="fas fa-check text-[10px]"></i>
                        </div>
                        <span>{{ __('Sécurité mise à jour.') }}</span>
                    </div>
                @endif
            </div>
        </form>
    </div>
</section>