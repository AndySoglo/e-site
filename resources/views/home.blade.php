@extends('layouts.app')

@section('content')
<!-- HERO PREMIUM -->
<section class="relative min-h-screen flex items-center bg-fixed bg-center bg-cover"
    style="background-image: url('{{ asset('images/hero.jpg') }}')">

    <div class="absolute inset-0 bg-black/70"></div>

    <div class="relative z-10 max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-10 items-center">
        <div class="text-white">
            <span class="inline-block mb-6 px-5 py-2 rounded-full bg-green-600/20 text-green-400 text-sm">
                🔥 Spécialiste de la chaleur & du confort
            </span>
            <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mb-6">
                Vivez l’hiver
                <span class="text-green-500">au chaud</span>
            </h1>
            <p class="text-lg text-gray-200 mb-10">
                Bois de chauffage haut de gamme et vêtements chauds sélectionnés pour votre confort quotidien.
            </p>
            <div class="flex gap-4">
                <a href="{{ route('products.index') }}"
                    class="bg-green-600 hover:bg-green-700 px-8 py-4 rounded-2xl font-bold shadow-xl transition">
                    Acheter maintenant
                </a>
                <a href="#featured"
                    class="border border-white/30 hover:bg-white/10 px-8 py-4 rounded-2xl font-semibold transition">
                    Nos meilleures ventes
                </a>
            </div>
        </div>

        <!-- CARTE STATS -->
        <div class="hidden md:grid grid-cols-2 gap-6">
            <div class="bg-white/10 backdrop-blur rounded-3xl p-6 text-white">
                <p class="text-4xl font-extrabold">+500</p>
                <p class="text-sm text-gray-200">Clients satisfaits</p>
            </div>
            <div class="bg-white/10 backdrop-blur rounded-3xl p-6 text-white">
                <p class="text-4xl font-extrabold">24h</p>
                <p class="text-sm text-gray-200">Livraison rapide</p>
            </div>
            <div class="bg-white/10 backdrop-blur rounded-3xl p-6 text-white">
                <p class="text-4xl font-extrabold">100%</p>
                <p class="text-sm text-gray-200">Produits testés</p>
            </div>
            <div class="bg-white/10 backdrop-blur rounded-3xl p-6 text-white">
                <p class="text-4xl font-extrabold">🔥</p>
                <p class="text-sm text-gray-200">Chaleur garantie</p>
            </div>
        </div>
    </div>
</section>

<!-- PRODUITS PHARES -->
<section id="featured" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-extrabold text-center mb-14">
            Produits les plus demandés
        </h2>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white rounded-3xl shadow-lg overflow-hidden group">
                <img src="{{ asset('images/bois1.jpg') }}"
                    class="h-64 w-full object-cover group-hover:scale-110 transition duration-500">
                <div class="p-6">
                    <h3 class="font-bold text-lg">Bois sec premium</h3>
                    <p class="text-sm text-gray-500 mt-2">Combustion longue durée</p>
                    <p class="mt-4 font-extrabold text-green-600">18 000 FCFA</p>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-lg overflow-hidden group">
                <img src="{{ asset('images/charbon.jpg') }}"
                    class="h-64 w-full object-cover group-hover:scale-110 transition duration-500">
                <div class="p-6">
                    <h3 class="font-bold text-lg">Charbon naturel</h3>
                    <p class="text-sm text-gray-500 mt-2">Idéal pour foyers & grillades</p>
                    <p class="mt-4 font-extrabold text-green-600">12 000 FCFA</p>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-lg overflow-hidden group">
                <img src="{{ asset('images/veste.jpg') }}"
                    class="h-64 w-full object-cover group-hover:scale-110 transition duration-500">
                <div class="p-6">
                    <h3 class="font-bold text-lg">Veste thermique</h3>
                    <p class="text-sm text-gray-500 mt-2">Protection maximale contre le froid</p>
                    <p class="mt-4 font-extrabold text-green-600">25 000 FCFA</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CATEGORIES IMMERSIVES -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-10">
        <div class="relative rounded-[2.5rem] overflow-hidden shadow-xl group">
            <img src="{{ asset('images/bois-cat.jpg') }}"
                class="h-96 w-full object-cover group-hover:scale-110 transition duration-700">
            <div class="absolute inset-0 bg-black/60"></div>
            <div class="absolute bottom-10 left-10 text-white">
                <h3 class="text-3xl font-extrabold mb-2">🪵 Bois de chauffage</h3>
                <p class="mb-4">Puissance, durée et qualité</p>
                <a href="{{ route('products.index') }}" class="bg-green-600 px-6 py-3 rounded-xl">Explorer</a>
            </div>
        </div>

        <div class="relative rounded-[2.5rem] overflow-hidden shadow-xl group">
            <img src="{{ asset('images/vetements-cat.jpg') }}"
                class="h-96 w-full object-cover group-hover:scale-110 transition duration-700">
            <div class="absolute inset-0 bg-black/60"></div>
            <div class="absolute bottom-10 left-10 text-white">
                <h3 class="text-3xl font-extrabold mb-2">🧥 Vêtements chauds</h3>
                <p class="mb-4">Style & protection contre le froid</p>
                <a href="{{ route('products.index') }}" class="bg-green-600 px-6 py-3 rounded-xl">Découvrir</a>
            </div>
        </div>
    </div>
</section>

<!-- CTA FINAL -->
<section class="py-24 bg-gradient-to-r from-green-600 to-green-700 text-white text-center">
    <h2 class="text-4xl font-extrabold mb-6">Passez l’hiver en toute sérénité</h2>
    <p class="text-lg mb-10">Commandez aujourd’hui et ressentez la différence</p>
    <a href="{{ route('products.index') }}"
        class="bg-white text-green-700 px-10 py-4 rounded-2xl font-bold shadow-xl hover:bg-gray-100 transition">
        Accéder à la boutique
    </a>
</section>
@endsection
