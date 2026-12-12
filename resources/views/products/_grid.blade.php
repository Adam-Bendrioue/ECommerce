<div class="product-grid">
@forelse($products as $product)
    @include('products._card',['product'=>$product])
@empty
    <div class="empty"><h3>Aucun produit trouvé.</h3><p>Essayez une autre recherche ou découvrez tout le catalogue.</p><a class="button outline" href="{{ route('products.index') }}">Tous les produits</a></div>
@endforelse
</div>
@include('partials.pagination',['paginator'=>$products])
