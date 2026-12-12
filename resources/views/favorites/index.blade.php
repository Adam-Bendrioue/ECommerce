@extends('layouts.app')
@section('title','Favoris')
@section('content')
<div class="heading"><div><span class="eyebrow muted">VOTRE SÉLECTION</span><h1>Mes favoris</h1><p class="muted">{{ $products->total() }} produit(s)</p></div></div>
@if($products->isEmpty())
    <div class="panel empty-state">
        <h2>Aucun favori</h2>
        <p>Ajoutez des produits avec le cœur sur les fiches.</p>
        <a class="button" href="{{ route('products.index') }}">Voir la boutique</a>
    </div>
@else
    <div class="product-grid">
        @foreach($products as $product)
            @include('products._card')
        @endforeach
    </div>
    @include('partials.pagination', ['paginator' => $products])
@endif
@endsection
