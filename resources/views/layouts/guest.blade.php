<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-50 text-gray-800 font-sans antialiased flex flex-col min-h-screen">
        <!-- NAVBAR -->
        <header class="sticky top-0 z-50 w-full bg-white/80 backdrop-blur-xl border-b border-slate-100">
            <div class="container mx-auto px-6 h-20 flex items-center justify-between">
                <a href="/" class="group flex items-center gap-2">
                    <div class="bg-blue-600 p-2 rounded-xl shadow-lg shadow-blue-200 transition-transform group-hover:scale-110">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </div>
                    <span class="text-xl font-black tracking-tighter text-slate-800 uppercase">Immo<span class="text-blue-600">Gestion</span></span>
                </a>

                <nav class="hidden lg:flex items-center bg-slate-100/50 p-1.5 rounded-2xl border border-slate-200/50">
                    <a href="/" class="px-5 py-2 text-sm font-bold text-slate-600 hover:text-blue-600 hover:bg-white rounded-xl transition-all duration-200">Accueil</a>
                    <a href="{{ route('biens.index') }}" class="px-5 py-2 text-sm font-bold text-slate-600 hover:text-blue-600 hover:bg-white rounded-xl transition-all duration-200">Biens</a>
                    <a href="{{ route('contact') }}" class="px-5 py-2 text-sm font-bold text-slate-600 hover:text-blue-600 hover:bg-white rounded-xl transition-all duration-200">Contact</a>
                </nav>

                <div class="flex items-center gap-3">
                    @guest
                        <a href="{{ route('login') }}" class="hidden sm:block px-5 py-2.5 text-sm font-bold text-slate-700 hover:text-blue-600 transition-colors">Connexion</a>
                        <a href="{{ route('register') }}" class="px-6 py-2.5 bg-slate-900 text-white text-sm font-black rounded-xl hover:bg-blue-600 hover:shadow-lg hover:shadow-blue-200 transition-all duration-300">S'inscrire</a>
                    @else
                        <div class="hidden md:flex flex-col items-end mr-2">
                            <span class="text-sm font-bold text-slate-900">{{ auth()->user()->name }}</span>
                        </div>
                        <div class="flex items-center gap-2 bg-slate-50 p-1 rounded-2xl border border-slate-100">
                            <a href="{{ route('dashboard') }}" class="p-2.5 text-slate-600 hover:text-blue-600 transition-colors" title="Tableau de bord">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 6h16M4 12h16M4 18h16" />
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
                    @endguest

                    <button class="lg:hidden w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 text-slate-900 border border-slate-100" onclick="toggleMenu()">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 7h16" />
                            <path d="M4 12h16" />
                            <path d="M4 17h16" />
                        </svg>
                    </button>
                </div>
            </div>

            <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-100 bg-white p-6 space-y-4 shadow-xl">
                <a href="/" class="block text-lg font-bold text-slate-900">Accueil</a>
                <a href="{{ route('biens.index') }}" class="block text-lg font-bold text-slate-900">Biens</a>
                <a href="{{ route('contact') }}" class="block text-lg font-bold text-slate-900">Contact</a>
                <hr class="border-slate-50">
                @guest
                    <div class="grid grid-cols-2 gap-4">
                        <a href="{{ route('login') }}" class="py-3 text-center font-bold text-slate-600 bg-slate-50 rounded-xl">Connexion</a>
                        <a href="{{ route('register') }}" class="py-3 text-center font-bold text-white bg-blue-600 rounded-xl">Inscription</a>
                    </div>
                @endguest
            </div>
        </header>

        <main class="flex-grow">
            {{ $slot }}
        </main>

        <footer class="bg-white border-t py-6 mt-10">
            <div class="container mx-auto px-6 text-center text-gray-500 text-sm">
                © {{ date('Y') }} {{ config('app.name', 'Laravel') }} - Système de Gestion Immobilière
            </div>
        </footer>

        <script>
            function toggleMenu() {
                document.getElementById('mobile-menu').classList.toggle('hidden');
            }
        </script>
    </body>
</html>
