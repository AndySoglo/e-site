@extends('layouts.app')

@section('content')
<h1 class=" text-center text-5xl font-extrabold mt-8 mb-12">
    Nos Produits
</h1>
 <div class="grid">
{{-- @foreach($products as $category => $items) --}}


        {{-- @foreach($items as $product) --}}
            @include('products.partials.card', ['product' => $products])
        {{-- @endforeach --}}
{{-- @endforeach --}}
    </div>

@endsection
