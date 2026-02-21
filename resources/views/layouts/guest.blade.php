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
        <header class="bg-white shadow-md">
            <div class="container mx-auto px-6 py-4 flex justify-between items-center">
                <h1 class="text-2xl font-bold text-blue-600">{{ config('app.name', 'Laravel') }}</h1>

                <div class="space-x-4">
                    @auth
                        <a href="{{ route('dashboard') }}" 
                           class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" 
                           class="px-4 py-2 text-blue-600 font-semibold hover:underline">
                            Connexion
                        </a>
                        <a href="{{ route('register') }}" 
                           class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            Inscription
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        <main class="flex-grow">
            <!-- HERO BANNER -->
            <section id="hero" x-data x-init="$el.classList.remove('opacity-0')" class="bg-blue-600 text-white py-20 opacity-0 transition-opacity duration-1000">
                <div class="container mx-auto px-6 text-center">
                    @isset($title)
                        <h2 class="text-3xl md:text-4xl font-bold mb-4">{{ $title }}</h2>
                    @endisset
                    <p class="text-blue-100">Bienvenue sur {{ config('app.name', 'Laravel') }}</p>
                    <img src="https://source.unsplash.com/collection/483251/800x400" alt="Illustration immobilier" class="mx-auto mt-6 rounded-lg shadow-lg">
                </div>
            </section>

            <!-- FORM CARD -->
            <section class="flex justify-center items-center -mt-10 pb-12">
                <div x-data x-init="$el.classList.remove('opacity-0')" class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white shadow-lg rounded-xl opacity-0 transition-opacity duration-700 transform hover:scale-105">
                    {{ $slot }}
                </div>
            </section>
        </main>

        <!-- FOOTER -->
        <footer class="bg-white border-t py-6 mt-10">
            <div class="container mx-auto px-6 text-center text-gray-500 text-sm">
                © {{ date('Y') }} {{ config('app.name', 'Laravel') }} - Système de Gestion Immobilière
            </div>
        </footer>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // email validation
                document.querySelectorAll('input[type="email"]').forEach(function(input) {
                    input.addEventListener('input', function() {
                        if (input.validity.typeMismatch) {
                            input.setCustomValidity('Veuillez saisir une adresse e-mail valide.');
                        } else {
                            input.setCustomValidity('');
                        }
                    });
                });

                // password confirmation match
                var pwd = document.getElementById('password');
                var confirm = document.getElementById('password_confirmation');
                if (pwd && confirm) {
                    confirm.addEventListener('input', function() {
                        if (pwd.value !== confirm.value) {
                            confirm.setCustomValidity('Les mots de passe doivent correspondre.');
                        } else {
                            confirm.setCustomValidity('');
                        }
                    });
                }
            });
        </script>
    </body>
</html>
