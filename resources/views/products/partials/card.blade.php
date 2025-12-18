<div class="max-w-7xl mx-auto px-4 py-12">

    @foreach($products as $categoryName => $categoryProducts)
        <!-- Titre catégorie -->
        <div class="flex items-center justify-between mb-8 mt-14">
            <h2 class="text-3xl font-extrabold">
                {{ ucfirst($categoryName) }}
            </h2>
            <span class="text-sm text-gray-500">
                {{ count($categoryProducts) }} produits
            </span>
        </div>

        <!-- Grid produits -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach($categoryProducts as $product)
                @php
                    $message = urlencode(
                        "Bonjour, je souhaite commander :\n" .
                        "Produit : {$product['name']}\n" .
                        "Prix : {$product['price']}\n" .
                        "Quantité : 1"
                    );
                @endphp

                <div
                    class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition duration-300 flex flex-col">

                    <!-- IMAGE -->
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('images/' . $product['image']) }}"
                             class="h-52 w-full object-cover group-hover:scale-110 transition duration-500">

                        <!-- Badge prix -->
                        <span
                            class="absolute top-3 left-3 bg-orange-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                            {{ $product['price'] }}
                        </span>
                    </div>

                    <!-- CONTENU -->
                    <div class="p-5 flex flex-col flex-grow">
                        <h4 class="font-bold text-lg mb-2">
                            {{ $product['name'] }}
                        </h4>

                        <p class="text-sm text-gray-600 flex-grow">
                            {{ $product['description'] }}
                        </p>

                        <!-- CTA -->
                        <a href="https://wa.me/{{ config('services.whatsapp.number') }}?text={{ $message }}"
                           target="_blank"
                           class="mt-6 inline-flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-3 rounded-xl font-semibold transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor"
                                 viewBox="0 0 24 24">
                                <path
                                    d="M12 0a12 12 0 0 0-10.3 18.2L0 24l5.9-1.5A12 12 0 1 0 12 0zm6.6 17.3c-.3.9-1.5 1.6-2.4 1.7-.6.1-1.4.2-4.5-1-3.9-1.5-6.4-5.4-6.6-5.7-.2-.3-1.6-2.2-1.6-4.1s1-2.9 1.4-3.3c.3-.3.7-.4 1-.4h.7c.2 0 .5-.1.8.6.3.8 1.1 2.7 1.2 2.9.1.2.1.4 0 .6-.1.2-.2.4-.4.6-.2.2-.4.4-.6.6-.2.2-.4.4-.2.8.1.4.7 1.2 1.4 2 .9.9 1.7 1.2 2.1 1.4.3.1.6.1.8-.1.2-.2.9-1 1.1-1.4.2-.4.5-.3.8-.2.3.1 2 .9 2.3 1 .3.1.5.2.6.3.1.1.1.8-.2 1.7z" />
                            </svg>
                            Commander
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach

</div>
