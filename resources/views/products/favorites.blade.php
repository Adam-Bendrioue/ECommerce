@extends('layouts.app')
@section('title','Mes favoris')
@section('content')
<div class="heading"><div><span class="eyebrow">VOTRE SÉLECTION</span><h1>Mes favoris</h1><p class="muted">{{ $products->total() }} produit(s)</p></div><a class="button outline" href="{{ route('products.index') }}">Explorer la boutique</a></div>
@include('products._grid')
@endsection
