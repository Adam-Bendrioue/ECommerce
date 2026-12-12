@auth
@php($saved = in_array($product->id,$favoriteIds ?? []))
<form method="POST" action="{{ $saved ? route('favorites.destroy',$product) : route('favorites.store',$product) }}" class="favorite-form">
    @csrf @if($saved) @method('DELETE') @endif
    <button class="icon-button favorite-button {{ $saved ? 'is-saved' : '' }}" type="submit" aria-label="{{ $saved ? 'Retirer des favoris' : 'Ajouter aux favoris' }}" title="{{ $saved ? 'Retirer des favoris' : 'Ajouter aux favoris' }}">@include('partials.icon',['icon'=>'heart'])</button>
</form>
@endauth
