<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Chaleur & Confort</title>
    <meta name="description" content="Bois de chauffage et vêtements chauds">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="{{ '\images\logo.jpg' }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f5efe6] text-gray-800">

<!-- NAVBAR -->
<header class="bg-[#3a2a1a] text-white sticky top-0 z-50 shadow">
    <div class="max-w-7xl mx-auto flex justify-between items-center p-4">
        <h1 class="text-xl font-bold">🔥 Chaleur & Confort</h1>
        <nav class="space-x-4">
            <a href="{{ route('home') }}" class="hover:text-orange-300">Accueil</a>
            <a href="{{ route('products.index') }}" class="hover:text-orange-300">Produits</a>
        </nav>
    </div>
</header>

<main>
    @yield('content')
</main>

<!-- BOUTON WHATSAPP FLOTTANT -->
<a href="https://wa.me/{{ config('services.whatsapp.number') }}"
   target="_blank"
   class="fixed bottom-6 right-6 bg-green-600 hover:bg-green-700 text-white p-4 rounded-full shadow-lg text-2xl">
    💬
</a>

<footer class="bg-[#3a2a1a] text-white text-center p-6 mt-12">
    © {{ date('Y') }} Chaleur & Confort — Tous droits réservés
</footer>

</body>
</html>
