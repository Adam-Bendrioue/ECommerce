@extends('layouts.app')
@section('title',$category->name)
@section('content')
<a class="back" href="{{ route('categories.index') }}">← Toutes les catégories</a>
<section class="section"><div class="heading"><div><span class="eyebrow muted">CATÉGORIE</span><h1>{{ $category->name }}</h1><p class="muted">{{ $category->description }} · {{ $products->total() }} produit(s)</p></div></div>
@include('products._grid')
</section>
@endsection
