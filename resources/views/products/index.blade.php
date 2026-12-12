@extends('layouts.app')
@section('title', 'Boutique')
@section('content')
@if(!request()->filled('q') && !request()->filled('category') && !request()->filled('family') && !request()->filled('brand') && !request()->filled('min_price') && !request()->filled('max_price') && !request()->filled('sort') && !request()->filled('sale') && $products->currentPage() === 1)
    <section class="welcome-hero" aria-labelledby="welcome-title">
        <div class="welcome-heading">
            <span class="welcome-kicker"><span></span> VOTRE BOUTIQUE ADAM-TECH</span>
            <div class="welcome-title-group">
                <h1 id="welcome-title">BIENVENUE</h1>
                <h2 class="welcome-subtitle">Chez ECommerce</h2>
            </div>
        </div>
        <div class="welcome-copy">
            @auth
                <p class="welcome-client">Bonjour {{ auth()->user()->name }} !</p>
            @endauth
            <p>La technologie qui vous ressemble. Découvrez une sélection de smartphones, d’ordinateurs et de montres connectées pour simplifier votre quotidien.</p>
            <div class="welcome-actions">
                <a class="button" href="#catalogue">Découvrir nos produits <span aria-hidden="true">↗</span></a>
            </div>
        </div>
        <div class="welcome-meta">{{ $products->total() }} produits à découvrir <span aria-hidden="true">·</span> 3 univers adam-tech</div>
    </section>
    <section class="browse-families" aria-label="Nos univers">
        <div class="section-intro"><span class="eyebrow">EXPLORER PAR UNIVERS</span><h2>Trouvez votre prochain essentiel.</h2></div>
        <div class="family-tiles">
            @foreach([
                ['Smartphones', 'Samsung, Huawei, Oppo et iPhone', 'iphone-15.jpg'],
                ['Ordinateurs', 'Travail, études et créativité', 'macbook-air-m2.jpg'],
                ['Montres', 'Votre quotidien au poignet', 'apple-watch9.jpg']
            ] as [$family, $subtitle, $filename])
                <a class="family-tile" href="{{ route('products.index', ['family' => $family]) }}">
                    <div class="family-image">@include('products._photo', ['filename' => $filename, 'label' => $family])</div>
                    <div class="family-copy"><h3>{{ $family }}</h3><p>{{ $subtitle }}</p><span class="tile-link">Explorer <span aria-hidden="true">→</span></span></div>
                </a>
            @endforeach
        </div>
    </section>
@endif
<section id="catalogue" class="section catalogue-section">
    <div class="heading">
        <div><span class="eyebrow muted">NOTRE CATALOGUE</span><h2>Découvrez nos produits.</h2><p class="muted">{{ $products->total() }} produit(s) disponible(s)</p></div>
        @can('create', App\Models\Product::class)
            <a class="button" href="{{ route('products.create') }}">+ Ajouter un produit</a>
        @endcan
    </div>
    <nav class="family-nav" aria-label="Familles de produits">
        <a class="{{ !request('family') && !request('category') ? 'selected' : '' }}" href="{{ route('products.index') }}">Tout</a>
        @foreach(['Smartphones', 'Ordinateurs', 'Montres'] as $family)
            <a class="{{ request('family') === $family ? 'selected' : '' }}" href="{{ route('products.index', ['family' => $family]) }}">{{ $family }}</a>
        @endforeach
    </nav>
    <form class="filters" method="GET" action="{{ route('products.index') }}">
        @if(request('family'))<input type="hidden" name="family" value="{{ request('family') }}">@endif
        <label>Rechercher un produit<input type="search" name="q" value="{{ request('q') }}" placeholder="iPhone, Samsung, MacBook…" maxlength="100"></label>
        <label>Catégorie<select name="category"><option value="">Toutes les catégories</option>
            @foreach($categories as $category)
                @if(!request('family') || str_starts_with($category->name, request('family').' · '))
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endif
            @endforeach
        </select></label>
        <label>Marque<select name="brand"><option value="">Toutes les marques</option>@foreach($brands as $brand)<option value="{{ $brand }}" @selected(request('brand')===$brand)>{{ $brand }}</option>@endforeach</select></label>
        <label>Prix minimum (DH)<input name="min_price" type="number" min="0" step="0.01" value="{{ request('min_price') }}" placeholder="0"></label>
        <label>Prix maximum (DH)<input name="max_price" type="number" min="0" step="0.01" value="{{ request('max_price') }}" placeholder="Sans limite"></label>
        <label>Trier<select name="sort"><option value="">Par défaut</option><option value="price_asc" @selected(request('sort')==='price_asc')>Prix croissant</option><option value="price_desc" @selected(request('sort')==='price_desc')>Prix décroissant</option><option value="newest" @selected(request('sort')==='newest')>Nouveautés</option></select></label>
        <label class="check-label"><input type="checkbox" name="sale" value="1" @checked(request('sale'))> Promotions uniquement</label>
        <button class="button" type="submit">Filtrer</button>
        <a class="button outline" href="{{ route('products.index') }}">Réinitialiser</a>
    </form>
    @include('products._grid')
</section>
@endsection
