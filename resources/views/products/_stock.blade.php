@if($product->stock === null)
<span class="stock-pill unknown">Stock non renseigné</span>
@elseif($product->stock > 0)
<span class="stock-pill available">● En stock</span>
@else
<span class="stock-pill unavailable">Rupture de stock</span>
@endif
