<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-12">
                <nav class="flex items-center gap-2 text-xs font-black uppercase tracking-[0.2em] text-slate-400 mb-4">
                    <a href="{{ route('dashboard') }}" class="hover:text-blue-600 transition-colors">Dashboard</a>
                    <i class="fas fa-chevron-right text-[8px]"></i>
                    <span class="text-slate-600">Paramètres du compte</span>
                </nav>
                <h1 class="text-4xl font-black text-slate-900 tracking-tight italic">
                    Mon <span class="text-blue-600 underline decoration-blue-200 decoration-8 underline-offset-4">Profil</span>
                </h1>
            </div>

            <div class="space-y-12">
                <div class="relative">
                    <div class="absolute -left-4 top-0 bottom-0 w-1 bg-blue-600 rounded-full opacity-20 hidden lg:block"></div>
                    <div class="p-2">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="relative">
                    <div class="absolute -left-4 top-0 bottom-0 w-1 bg-slate-900 rounded-full opacity-20 hidden lg:block"></div>
                    <div class="p-2">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <div class="relative">
                    <div class="absolute -left-4 top-0 bottom-0 w-1 bg-rose-600 rounded-full opacity-20 hidden lg:block"></div>
                    <div class="p-2">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>

            <div class="mt-20 text-center">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">
                    Besoin d'assistance ? <a href="#" class="text-blue-600 hover:underline">Contactez le support technique</a>
                </p>
            </div>
        </div>
    </div>
</x-app-layout>