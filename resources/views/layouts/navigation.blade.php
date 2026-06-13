<nav x-data="{ open: false }" class="sticky top-0 z-50 w-full bg-white/80 backdrop-blur-xl border-b border-slate-100">
    <div class="container mx-auto px-6 h-20 flex items-center justify-between">
        <a href="/" class="group flex items-center gap-2">
            <div class="bg-blue-600 p-2 rounded-xl shadow-lg shadow-blue-200 transition-transform group-hover:scale-110">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
            </div>
            <span class="text-xl font-black tracking-tighter text-slate-800 uppercase">Immo<span class="text-blue-600">Gestion</span></span>
        </a>

        <div class="hidden lg:flex items-center bg-slate-100/50 p-1.5 rounded-2xl border border-slate-200/50">
            @if(!auth()->check() || auth()->user()->role === 'client')
                <x-nav-link :href="route('biens.index')" :active="request()->routeIs('biens.index')" class="px-5 py-2">{{ __('Biens') }}</x-nav-link>
                <x-nav-link :href="route('contact')" :active="request()->routeIs('contact')" class="px-5 py-2">{{ __('Contact') }}</x-nav-link>
            @endif

            @auth
                @php $role = auth()->user()->role; @endphp

                @if($role === 'admin')
                    <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')" class="px-5 py-2">{{ __('Dashboard') }}</x-nav-link>
                @endif

                @if($role === 'agent')
                    <x-nav-link :href="route('agent.dashboard')" :active="request()->routeIs('agent.dashboard')" class="px-5 py-2">{{ __('Dashboard') }}</x-nav-link>
                    <x-nav-link :href="route('agent.biens')" :active="request()->routeIs('agent.biens')" class="px-5 py-2">{{ __('Biens') }}</x-nav-link>
                    <x-nav-link :href="route('agent.transactions.list')" :active="request()->routeIs('agent.transactions.list')" class="px-5 py-2">{{ __('Transactions') }}</x-nav-link>
                    <x-nav-link :href="route('agent.demandes')" :active="request()->routeIs('agent.demandes')" class="px-5 py-2">{{ __('Demandes') }}</x-nav-link>
                    <x-nav-link :href="route('agent.visites.index')" :active="request()->routeIs('agent.visites.*')" class="px-5 py-2">{{ __('Visites') }}</x-nav-link>
                    <x-nav-link :href="route('agent.clients')" :active="request()->routeIs('agent.clients')" class="px-5 py-2">{{ __('Clients') }}</x-nav-link>
                @endif

                @if($role === 'client')
                    <x-nav-link :href="route('client.dashboard')" :active="request()->routeIs('client.dashboard')" class="px-5 py-2">{{ __('Mon Espace') }}</x-nav-link>
                    <x-nav-link :href="route('client.visites.index')" :active="request()->routeIs('client.visites.*')" class="px-5 py-2">{{ __('Visites') }}</x-nav-link>
                    <x-nav-link :href="route('client.transactions')" :active="request()->routeIs('client.transactions')" class="px-5 py-2">{{ __('Acquisitions') }}</x-nav-link>
                @endif
            @endauth
        </div>

        <div class="flex items-center gap-3">
            @auth
                <div class="hidden md:flex flex-col items-end mr-2">
                    <span class="text-sm font-bold text-slate-900">{{ auth()->user()->name }}</span>
                </div>
                <div class="flex items-center gap-2 bg-slate-50 p-1 rounded-2xl border border-slate-100">
                    <a href="{{ route('dashboard') }}" class="p-2.5 text-slate-600 hover:text-blue-600 transition-colors" title="Tableau de bord">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3h7v7H3V3z" />
                            <path d="M14 3h7v7h-7V3z" />
                            <path d="M14 14h7v7h-7v-7z" />
                            <path d="M3 14h7v7H3v-7z" />
                        </svg>
                    </a>
                    <a href="{{ route('profile.edit') }}" class="p-2.5 text-slate-600 hover:text-blue-600 transition-colors" title="Mon Profil">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="flex items-center">
                        @csrf
                        <button type="submit" class="p-2.5 text-slate-400 hover:text-red-500 transition-colors">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8l4 4-4 4" />
                                <path d="M14 12H2" />
                            </svg>
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="hidden sm:block px-5 py-2.5 text-sm font-bold text-slate-700 hover:text-blue-600 transition-colors">Connexion</a>
                <a href="{{ route('register') }}" class="px-6 py-2.5 bg-slate-900 text-white text-sm font-black rounded-xl hover:bg-blue-600 hover:shadow-lg hover:shadow-blue-200 transition-all duration-300">S'inscrire</a>
            @endauth

            <button @click="open = ! open" class="lg:hidden w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 text-slate-900 border border-slate-100">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Menu mobile --}}
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-slate-100">
        <div class="pt-4 pb-6 space-y-2 px-4">
            {{-- Liens publics mobile --}}
            @if(!auth()->check() || auth()->user()->role === 'client')
                <x-responsive-nav-link :href="route('biens.index')" :active="request()->routeIs('biens.index')" class="rounded-xl font-bold">Biens</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('contact')" :active="request()->routeIs('contact')" class="rounded-xl font-bold">Contact</x-responsive-nav-link>
            @endif

            @auth
                @php $role = auth()->user()->role; @endphp

                @if($role === 'admin')
                    <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')" class="rounded-xl font-bold">Dashboard</x-responsive-nav-link>
                @endif

                @if($role === 'agent')
                    <x-responsive-nav-link :href="route('agent.dashboard')" :active="request()->routeIs('agent.dashboard')" class="rounded-xl font-bold">Dashboard</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('agent.biens')" :active="request()->routeIs('agent.biens')" class="rounded-xl font-bold">Biens</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('agent.transactions.create')" :active="request()->routeIs('agent.transactions.*')" class="rounded-xl font-bold">Transactions</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('agent.visites.index')" :active="request()->routeIs('agent.visites.*')" class="rounded-xl font-bold">Visites</x-responsive-nav-link>
                @endif

                @if($role === 'client')
                    <x-responsive-nav-link :href="route('client.dashboard')" :active="request()->routeIs('client.dashboard')" class="rounded-xl font-bold">Mon Espace</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('client.visites.index')" :active="request()->routeIs('client.visites.*')" class="rounded-xl font-bold">Visites</x-responsive-nav-link>
                @endif
            @endauth
        </div>

        {{-- Profil mobile --}}
        @auth
            <div class="pt-4 pb-4 border-t border-slate-100 bg-slate-50 px-4 rounded-t-3xl">
                <div class="flex items-center px-4 mb-4">
                    <div class="h-10 w-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="ms-3">
                        <div class="font-bold text-slate-800">{{ Auth::user()->name }}</div>
                        <div class="font-medium text-xs text-slate-500">{{ Auth::user()->email }}</div>
                    </div>
                </div>
                <div class="space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')" class="rounded-xl">
                        <span class="inline-flex items-center gap-2">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                            {{ __('Mon Profil') }}
                        </span>
                    </x-responsive-nav-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')" class="text-red-600 rounded-xl"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                            <span class="inline-flex items-center gap-2">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4" />
                                    <path d="M16 17l5-5-5-5" />
                                    <path d="M21 12H9" />
                                </svg>
                                {{ __('Déconnexion') }}
                            </span>
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @else
            <div class="pt-4 pb-4 border-t border-slate-100 px-6 flex gap-3">
                <a href="{{ route('login') }}" class="flex-1 text-center py-2 text-sm font-bold text-slate-700 border border-slate-200 rounded-xl hover:bg-slate-50 transition">Connexion</a>
                <a href="{{ route('register') }}" class="flex-1 text-center py-2 text-sm font-bold bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">S'inscrire</a>
            </div>
        @endauth
    </div>
</nav>