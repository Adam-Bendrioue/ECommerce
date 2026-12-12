@extends('layouts.app')
@section('title',$product->name)
@section('content')
<nav class="breadcrumbs" aria-label="Fil d’Ariane"><a href="{{ route('home') }}">Accueil</a> / <a href="{{ route('categories.products',$product->category) }}">{{ $product->category->name }}</a> / <span>{{ $product->name }}</span></nav>
<div class="detail panel detail-pro">
    <div class="detail-art">@include('products._picture') @include('products._favorite')</div>
    <div class="detail-copy"><span class="eyebrow">{{ $product->brand }}</span><h1>{{ $product->name }}</h1>@include('products._stock')
    @if($product->reviews_count > 0)<p class="rating">★ {{ number_format($product->reviews_avg_rating,1,',',' ') }}/5 · {{ $product->reviews_count }} avis</p>@endif
    <p class="detail-description muted">{{ $product->description }}</p>
    @if($product->on_sale)<del class="muted">{{ number_format($product->compare_at_price,2,',',' ') }} DH</del>@endif
    <p class="price large">{{ number_format($product->price,2,',',' ') }} DH</p>
    @if($product->stock === 0)<button class="button" disabled>Indisponible</button>
    @elseif(auth()->check())<form class="purchase-form" method="POST" action="{{ route('cart.add') }}">@csrf<input type="hidden" name="product_id" value="{{ $product->id }}"><label>Quantité</label>@include('partials.quantity',['max'=>min(99,$product->stock ?? 99)])<button class="button full">@include('partials.icon',['icon'=>'cart']) Ajouter au panier</button></form>
    @else<a class="button" href="{{ route('login') }}">Se connecter pour acheter</a>@endif
    <p class="photo-note"><a href="{{ asset('images/products/credits.html') }}">Crédits des photos</a></p>
    <div class="inline actions">@can('update',$product)<a class="button outline" href="{{ route('products.edit',$product) }}">Modifier</a>@endcan @can('delete',$product)<form method="POST" action="{{ route('products.destroy',$product) }}" onsubmit="return confirm('Supprimer ce produit ?')">@csrf @method('DELETE')<button class="button danger">Supprimer</button></form>@endcan</div></div>
</div>
<section class="panel section"><h2>Informations produit</h2><dl class="spec-list"><dt>Marque</dt><dd>{{ $product->brand }}</dd><dt>Catégorie</dt><dd>{{ $product->category->name }}</dd><dt>Référence</dt><dd>#{{ $product->id }}</dd><dt>Stock</dt><dd>{{ $product->stock === null ? 'Non renseigné' : $product->stock }}</dd></dl></section>
<section class="panel section"><h2>Avis clients ({{ $product->reviews_count }})</h2>
@forelse($reviews as $review)<article class="review"><strong>{{ $review->user->name }}</strong><span class="rating">{{ $review->rating }}/5 ★</span><p>{{ $review->comment }}</p><small class="muted">Achat vérifié lors de la publication · {{ $review->created_at->format('d/m/Y') }}</small></article>@empty<p class="muted">Aucun avis pour le moment.</p>@endforelse
@include('partials.pagination',['paginator'=>$reviews])
@if($canReview)<form class="review-form" method="POST" action="{{ route('reviews.store',$product) }}">@csrf<h3>{{ $myReview ? 'Modifier mon avis' : 'Donner mon avis' }}</h3><label>Note<select name="rating" required>@for($i=5;$i>=1;$i--)<option value="{{ $i }}" @selected(old('rating',$myReview?->rating ?? 5)==$i)>{{ $i }}/5</option>@endfor</select></label><label>Commentaire<textarea name="comment" rows="3" maxlength="1000">{{ old('comment',$myReview?->comment) }}</textarea></label><button class="button">Enregistrer mon avis</button></form>@else<p class="muted">Les avis sont réservés aux clients ayant une commande confirmée ou expédiée pour ce produit.</p>@endif
</section>
@if($similar->isNotEmpty())<section class="section"><div class="heading"><h2>Vous aimerez aussi</h2></div><div class="product-grid">@foreach($similar as $related)@include('products._card',['product'=>$related])@endforeach</div></section>@endif
@endsection
