<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - ImmoGestion</title>
    <meta name="description" content="Créez votre compte sur ImmoGestion pour gérer vos biens immobiliers.">
    <meta name="keywords" content="immobilier, inscription, agence, compte">
    <link rel="icon" href="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=100&q=80" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#1e40af",
                        secondary: "#f59e0b",
                        accent: "#10b981"
                    },
                    fontFamily: {
                        sans: ["Inter", "sans-serif"]
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans bg-gray-50">

    <!-- Header minimal -->
    <header class="sticky top-0 z-50 w-full bg-white/80 backdrop-blur-xl border-b border-slate-100 transition-all duration-300">
    <div class="container mx-auto px-6 h-20 flex items-center justify-between">
        
        <a href="/" class="flex items-center group">
            <div class="relative">
                <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-indigo-500 rounded-full blur opacity-25 group-hover:opacity-50 transition duration-300"></div>
                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=100&q=80" 
                     alt="Logo" 
                     class="relative h-10 w-10 object-cover rounded-full border-2 border-white shadow-sm">
            </div>
            <span class="ml-3 text-2xl font-black tracking-tighter text-slate-900 italic uppercase">
                Immo<span class="text-blue-600 not-italic">Gestion</span>
            </span>
        </a>

        <nav class="hidden lg:flex items-center bg-slate-100/50 p-1.5 rounded-2xl border border-slate-200/50">
            <a href="/" class="px-5 py-2 text-sm font-bold text-slate-600 hover:text-blue-600 hover:bg-white rounded-xl transition-all duration-200">Accueil</a>
            <a href="#" class="px-5 py-2 text-sm font-bold text-slate-600 hover:text-blue-600 hover:bg-white rounded-xl transition-all duration-200">Biens</a>
            <a href="#" class="px-5 py-2 text-sm font-bold text-slate-600 hover:text-blue-600 hover:bg-white rounded-xl transition-all duration-200">Contact</a>
        </nav>

        <div class="flex items-center gap-3">
            @guest
                <a href="{{ route('login') }}" class="hidden sm:block px-5 py-2.5 text-sm font-bold text-slate-700 hover:text-blue-600 transition-colors">Connexion</a>
                <a href="{{ route('register') }}" class="px-6 py-2.5 bg-slate-900 text-white text-sm font-black rounded-xl hover:bg-blue-600 hover:shadow-lg hover:shadow-blue-200 transition-all duration-300">
                    S'inscrire
                </a>
            @else
                <div class="hidden md:flex flex-col items-end mr-2">
                    <span class="text-sm font-bold text-slate-900">{{ auth()->user()->name }}</span>
                </div>
                
                <div class="flex items-center gap-2 bg-slate-50 p-1 rounded-2xl border border-slate-100">
                    <a href="{{ route('dashboard') }}" class="p-2.5 text-slate-600 hover:text-blue-600 transition-colors" title="Tableau de bord">
                        <i class="fas fa-th-large"></i>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="flex items-center">
                        @csrf
                        <button type="submit" class="p-2.5 text-slate-400 hover:text-red-500 transition-colors">
                            <i class="fas fa-power-off"></i>
                        </button>
                    </form>
                </div>
            @endguest

            <button class="lg:hidden w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 text-slate-900 border border-slate-100" onclick="toggleMenu()">
                <i class="fas fa-bars-staggered"></i>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-100 bg-white p-6 space-y-4 shadow-xl">
        <a href="" class="block text-lg font-bold text-slate-900">Accueil</a>
        <a href="" class="block text-lg font-bold text-slate-900">Biens</a>
        <a href="" class="block text-lg font-bold text-slate-900">Contact</a>
        <hr class="border-slate-50">
        @guest
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('login') }}" class="py-3 text-center font-bold text-slate-600 bg-slate-50 rounded-xl">Connexion</a>
                <a href="{{ route('register') }}" class="py-3 text-center font-bold text-white bg-blue-600 rounded-xl">Inscription</a>
            </div>
        @endguest
    </div>
</header>

    <!-- Hero Background -->
    <section class="relative h-screen flex items-center justify-center" style="background-image: url('{{ asset('images/hero_immobilier.jpg') }}'); background-size: cover; background-position: center;">
        <div class="absolute inset-0 bg-black bg-opacity-50"></div>

        <!-- Register Form Container -->
        <div class="relative bg-white rounded-xl shadow-lg p-8 max-w-md w-full mx-4">
            <h2 class="text-2xl font-bold text-center text-primary mb-6">Créer un compte ImmoGestion</h2>
            <p class="text-gray-600 text-center mb-6">Créez un compte en renseignant les informations ci-dessous.</p>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="block text-gray-700 font-semibold mb-1">Nom</label>
                    <div class="relative">
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                               class="block w-full pl-10 pr-3 py-2 border rounded-lg shadow-sm focus:ring-primary focus:border-primary">
                        <span class="absolute left-3 top-2.5 text-gray-400"><i class="fas fa-user"></i></span>
                    </div>
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500 text-sm" />
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-gray-700 font-semibold mb-1">Email</label>
                    <div class="relative">
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                               class="block w-full pl-10 pr-3 py-2 border rounded-lg shadow-sm focus:ring-primary focus:border-primary">
                        <span class="absolute left-3 top-2.5 text-gray-400"><i class="fas fa-envelope"></i></span>
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-sm" />
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-gray-700 font-semibold mb-1">Mot de passe</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                               class="block w-full pl-10 pr-3 py-2 border rounded-lg shadow-sm focus:ring-primary focus:border-primary">
                        <span class="absolute left-3 top-2.5 text-gray-400"><i class="fas fa-lock"></i></span>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-gray-700 font-semibold mb-1">Confirmer le mot de passe</label>
                    <div class="relative">
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                               class="block w-full pl-10 pr-3 py-2 border rounded-lg shadow-sm focus:ring-primary focus:border-primary">
                        <span class="absolute left-3 top-2.5 text-gray-400"><i class="fas fa-lock"></i></span>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between mt-4">
                    <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-primary transition duration-300">
                        Déjà inscrit ?
                    </a>
                    <button type="submit" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-300 font-semibold">
                        S'inscrire
                    </button>
                </div>
            </form>
        </div>
    </section>
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h5 class="text-lg font-semibold mb-4">Contact</h5>
                    <p><i class="fas fa-phone mr-2"></i>+221 77 123 45 67</p>
                    <p><i class="fas fa-envelope mr-2"></i>contact@immogestion.sn</p>
                    <p><i class="fas fa-map-marker-alt mr-2"></i>Dakar, Sénégal</p>
                </div>
                <div>
                    <h5 class="text-lg font-semibold mb-4">Liens Rapides</h5>
                    <ul>
                        <li><a href="" class="hover:text-secondary transition duration-300">Accueil</a></li>
                        <li><a href="" class="hover:text-secondary transition duration-300">Biens</a></li>
                        <li><a href="" class="hover:text-secondary transition duration-300">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="text-lg font-semibold mb-4">Suivez-nous</h5>
                    <div class="flex space-x-4">
                        <a href="#" class="text-white hover:text-secondary transition duration-300"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white hover:text-secondary transition duration-300"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white hover:text-secondary transition duration-300"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                <p>&copy; {{ date('Y') }} ImmoGestion. Tous droits réservés.</p>
            </div>
        </div>
    </footer>
</body>
</html>