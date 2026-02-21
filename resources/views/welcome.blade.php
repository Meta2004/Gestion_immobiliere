<!DOCTYPE html>
<html lang="fr">
<head>
    <base target="_self">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ImmoGestion - Accueil</title>
    <meta name="description" content="Découvrez nos biens immobiliers en vedette et trouvez votre propriété idéale.">
    <meta name="keywords" content="immobilier, biens, location, vente, appartement, maison">
    <link rel="icon" href="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=100&q=80" type="image/x-icon">
    @vite('resources/css/app.css')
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
<body class="font-sans text-gray-900 bg-gray-50">

    <!-- Header -->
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

    <!-- Hero Section -->
    <section class="relative bg-cover bg-center h-96 flex items-center justify-center" style="background-image: url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');">
    <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    <div class="relative text-center text-white px-4">
        <h2 class="text-4xl md:text-6xl font-bold mb-4">Trouvez le bien immobilier idéal</h2>
        <p class="text-lg md:text-xl mb-8">Achetez, louez ou investissez en toute sécurité grâce à notre plateforme professionnelle.</p>
        @auth
            <a href="{{ route('dashboard') }}" class="bg-secondary text-black px-8 py-3 rounded-lg text-lg font-semibold hover:bg-yellow-400 transition duration-300">Accéder à mon espace</a>
        @else
            <a href="{{ route('register') }}" class="bg-secondary text-black px-8 py-3 rounded-lg text-lg font-semibold hover:bg-yellow-400 transition duration-300">Commencer maintenant</a>
        @endauth
    </div>
</section>

    <!-- Biens en Vedette -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <h3 class="text-3xl font-bold text-center mb-12 text-primary">Biens récents</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($biens as $bien)
                    <div class="bg-gray-100 rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                        <img src="{{ asset('storage/'.$bien->image) }}" alt="Image du bien {{ $bien->titre }}" class="w-full h-48 object-cover" loading="lazy">
                        <div class="p-6">
                            <h4 class="text-xl font-semibold mb-2">{{ $bien->titre }}</h4>
                            <p class="text-gray-600 mb-2">{{ Str::limit($bien->description, 80) }}</p>
                            <p class="text-2xl font-bold text-primary mb-4">{{ number_format($bien->prix, 0, ',', ' ') }} FCFA</p>
                            <a href="{{ route('biens.show', $bien->id) }}" class="bg-accent text-white px-4 py-2 rounded-lg hover:bg-green-600 transition duration-300 inline-block">Voir Détails</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Comment ça Marche -->
    <section class="py-16 bg-gray-100">
        <div class="container mx-auto px-6">
            <h3 class="text-3xl font-bold text-center mb-12 text-primary">Comment ça fonctionne ?</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="bg-primary text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-search text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-semibold mb-2">1. Explorez</h4>
                    <p class="text-gray-600">Parcourez nos biens et trouvez celui qui vous correspond.</p>
                </div>
                <div class="text-center">
                    <div class="bg-secondary text-black w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-calendar-check text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-semibold mb-2">2. Contactez</h4>
                    <p class="text-gray-600">Faites une demande pour organiser une visite ou réserver le bien.</p>
                </div>
                <div class="text-center">
                    <div class="bg-accent text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-home text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-semibold mb-2">3. Finalisez</h4>
                    <p class="text-gray-600">Concluez la transaction et installez-vous dans votre nouveau logement.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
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

    <script>
        function toggleMenu() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        }
    </script>

</body>
</html>