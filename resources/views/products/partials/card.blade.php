<div class="container  ">
    @foreach($products as $categoryName => $categoryProducts)
        {{-- Titre de la catégorie (apparaît une seule fois) --}}
        <h2 class="text-2xl font-bold my-6">{{ ucfirst($categoryName) }}</h2>

        {{-- Grid des produits pour cette catégorie --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 mb-8">
            @foreach($categoryProducts as $product)
                @php
                    $message = urlencode(
                        "Bonjour, je souhaite commander :\n" .
                        "Produit : {$product['name']}\n" .
                        "Prix : {$product['price']}\n" .
                        "Quantité : 1"
                    );
                @endphp

                <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition overflow-hidden flex flex-col h-full">
                    <img src="{{ asset('images/' . $product['image']) }}"
                         class="h-48 w-full object-cover">

                    <div class="p-4 flex flex-col flex-grow">
                        <h4 class="font-bold text-lg">{{ $product['name'] }}</h4>
                        <p class="text-sm text-gray-600 flex-grow mt-2">{{ $product['description'] }}</p>
                        <p class="font-semibold mt-2 text-orange-700">{{ $product['price'] }}</p>

                        <a href="https://wa.me/{{ config('services.whatsapp.number') }}?text={{ $message }}"
                           target="_blank"
                           class="mt-4 inline-block bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg w-full text-center transition">
                            Commander via WhatsApp
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach
</div>
