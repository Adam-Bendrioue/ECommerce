<article class="product-card">
    <div class="product-image-zone">
        <a class="image-wrap" href="{{ route('products.show',$product) }}" aria-label="Voir {{ $product->name }}">@include('products._picture',['product'=>$product])</a>
        <div class="card-top">@include('products._stock') @include('products._favorite')</div>
        @if($product->on_sale)<span class="sale-label">Promotion</span>@endif
    </div>
    <div class="card-content">
        <span class="tag">{{ $product->brand }}</span>
        <h3><a href="{{ route('products.show',$product) }}">{{ $product->name }}</a></h3>
        <p class="muted description">{{ $product->description }}</p>
        @if($product->reviews_count > 0)<p class="rating">★ {{ number_format($product->reviews_avg_rating,1,',',' ') }}/5 · {{ $product->reviews_count }} avis</p>@endif
        <div class="card-price">@if($product->on_sale)<del>{{ number_format($product->compare_at_price,2,',',' ') }} DH</del>@endif<div class="price">{{ number_format($product->price,2,',',' ') }} <small>DH</small></div></div>
        <div class="card-actions">
            @if($product->stock === 0)<button class="button" disabled>Indisponible</button>
            @elseif(auth()->check())<form method="POST" action="{{ route('cart.add') }}">@csrf<input type="hidden" name="product_id" value="{{ $product->id }}"><input type="hidden" name="quantity" value="1"><button class="button" type="submit">@include('partials.icon',['icon'=>'cart']) Ajouter au panier</button></form>
            @else<a class="button" href="{{ route('login') }}">@include('partials.icon',['icon'=>'cart']) Ajouter au panier</a>@endif
            <a class="button outline" href="{{ route('products.show',$product) }}">Voir les détails</a>
        </div>
    </div>
</article>
