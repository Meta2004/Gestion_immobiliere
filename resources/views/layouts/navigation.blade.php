<nav x-data="{ open: false }" class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20"> <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="/" class="group flex items-center gap-2">
                        <div class="bg-blue-600 p-2 rounded-xl shadow-lg shadow-blue-200 transition-transform group-hover:scale-110">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                        </div>
                        <span class="text-xl font-black tracking-tighter text-slate-800 uppercase">
                            Immo<span class="text-blue-600">Gestion</span>
                        </span>
                    </a>
                </div>

                <div class="hidden space-x-4 sm:ms-12 sm:flex items-center">
                    @php
                        $role = auth()->user()->role;
                    @endphp

                    @if($role === 'admin')
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')" class="px-4 py-2 rounded-xl transition-all">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                        @endif

                    @if($role === 'agent')
                        <x-nav-link :href="route('agent.dashboard')" :active="request()->routeIs('agent.dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                        <x-nav-link :href="route('agent.biens')" :active="request()->routeIs('agent.biens')">
                            {{ __('Biens') }}
                        </x-nav-link>
                        <x-nav-link :href="route('agent.transactions.list')" :active="request()->routeIs('agent.transactions.list')">
                            {{ __('Transactions') }}
                        </x-nav-link>
                        <x-nav-link :href="route('agent.demandes')" :active="request()->routeIs('agent.demandes')">
                            {{ __('Demandes') }}
                        </x-nav-link>
                        <x-nav-link :href="route('agent.visites.index')" :active="request()->routeIs('agent.visites.*')">
                            {{ __('Visites') }}
                        </x-nav-link>
                        <x-nav-link :href="route('agent.clients')" :active="request()->routeIs('agent.clients')">
                            {{ __('Clients') }}
                        </x-nav-link>
                    @endif

                    @if($role === 'client')
                        <x-nav-link :href="route('client.dashboard')" :active="request()->routeIs('client.dashboard')">
                            {{ __('Mon Espace') }}
                        </x-nav-link>
                        <x-nav-link :href="route('client.biens')" :active="request()->routeIs('client.biens')">
                            {{ __('Explorer') }}
                        </x-nav-link>
                        <x-nav-link :href="route('client.visites.index')" :active="request()->routeIs('client.visites.*')">
                            {{ __('Visites') }}
                        </x-nav-link>

                        <x-nav-link :href="route('client.transactions')" :active="request()->routeIs('client.transactions')">
                            {{ __('Acquisitions') }}
                        </x-nav-link>

                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <div class="ms-3 relative">
                    <x-dropdown align="right" width="56">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-4 py-2 border border-slate-200 text-sm font-bold rounded-2xl text-slate-700 bg-white hover:bg-slate-50 hover:border-slate-300 focus:outline-none transition-all duration-200 shadow-sm">
                                <div class="h-8 w-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center me-3 border border-blue-200">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-2">
                                    <svg class="fill-current h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 py-3 border-b border-slate-100">
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-widest">Compte {{ ucfirst(auth()->user()->role) }}</p>
                                <p class="text-sm font-bold text-slate-700 truncate">{{ Auth::user()->email }}</p>
                            </div>

                            <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-2 py-3 mt-1">
                                <i class="fas fa-user-circle text-slate-400"></i> {{ __('Mon Profil') }}
                            </x-dropdown-link>

                            <div class="border-t border-slate-100 my-1"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" class="flex items-center gap-2 py-3 text-red-600 hover:bg-red-50"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                    <i class="fas fa-sign-out-alt"></i> {{ __('Déconnexion') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-3 rounded-xl text-slate-500 hover:bg-slate-100 focus:outline-none transition duration-200">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-slate-100">
        <div class="pt-4 pb-6 space-y-2 px-4">
            @if($role === 'admin')
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')" class="rounded-xl font-bold">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
            @endif

            @if($role === 'agent')
                <x-responsive-nav-link :href="route('agent.dashboard')" :active="request()->routeIs('agent.dashboard')" class="rounded-xl font-bold">Dashboard</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('agent.biens')" :active="request()->routeIs('agent.biens')" class="rounded-xl font-bold">Biens</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('agent.transactions.create')" :active="request()->routeIs('agent.transactions.*')" class="rounded-xl font-bold">Transactions</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('agent.visites.index')" :active="request()->routeIs('agent.visites.*')" class="rounded-xl font-bold">Visites</x-responsive-nav-link>
            @endif
            
            @if($role === 'client')
                <x-responsive-nav-link :href="route('client.dashboard')" :active="request()->routeIs('client.dashboard')" class="rounded-xl font-bold">Mon Espace</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('client.biens')" :active="request()->routeIs('client.biens')" class="rounded-xl font-bold">Explorer les biens</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('client.visites.index')" :active="request()->routeIs('client.visites.*')" class="rounded-xl font-bold">Visites</x-responsive-nav-link>
            @endif
        </div>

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
                    <i class="fas fa-user-circle me-2"></i> {{ __('Mon Profil') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" class="text-red-600 rounded-xl"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                        <i class="fas fa-sign-out-alt me-2"></i> {{ __('Déconnexion') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>