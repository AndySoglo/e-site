@extends('layouts.app')

@section('content')
<h1 class=" text-center text-5xl font-extrabold mt-8 mb-12">
    Nos Produits
</h1>
 <div class="grid">

    @include('products.partials.card', ['product' => $products])

</div>

@endsection
