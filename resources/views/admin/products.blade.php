@extends('layouts.app')
@section('title','Produits')
@section('content')
<div class="admin-shell">
    @include('admin.sidebar')
    <div class="admin-main">
        <div class="heading"><div><h1>Produits</h1><p class="muted">{{ $products->total() }} produit(s)</p></div><a class="button" href="{{ route('products.create') }}">Ajouter un produit</a></div>
        <div class="panel table-wrap">
            <table>
                <thead><tr><th>Produit</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Promo</th><th></th></tr></thead>
                <tbody>
                @foreach($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category?->name }}</td>
                        <td>{{ number_format($product->price, 2, ',', ' ') }} DH</td>
                        <td>{{ $product->stock === null ? 'Non suivi' : $product->stock }}</td>
                        <td>{{ $product->promotion ? '-'.$product->promotion->percent.' %' : '—' }}</td>
                        <td class="inline">
                            <a class="button small outline" href="{{ route('products.edit', $product) }}">Modifier</a>
                            <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Supprimer ce produit ?')">
                                @csrf @method('DELETE')
                                <button class="button small danger" type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @include('partials.pagination', ['paginator' => $products])
        </div>
    </div>
</div>
@endsection
