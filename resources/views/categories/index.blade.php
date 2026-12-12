@extends('layouts.app')
@section('title','Catégories')
@section('content')
<div class="heading"><div><span class="eyebrow muted">EXPLORER</span><h1>Nos catégories</h1></div>@can('access-admin')<a class="button" href="{{ route('categories.create') }}">+ Nouvelle catégorie</a>@endcan</div>
<div class="category-grid">@forelse($categories as $category)<article class="panel category-card"><span class="tag">#{{ $category->id }} · {{ $category->products_count }} produit(s)</span><h2>{{ $category->name }}</h2><p class="muted">{{ $category->description }}</p><a class="button" href="{{ route('categories.products',$category) }}">Voir les produits →</a>@can('access-admin')<div class="inline actions"><a class="button small outline" href="{{ route('categories.edit',$category) }}">Modifier</a><form action="{{ route('categories.destroy',$category) }}" method="POST" onsubmit="return confirm('Supprimer la catégorie ?')">@csrf @method('DELETE')<button class="button small danger">Supprimer</button></form></div>@endcan</article>@empty<p>Aucune catégorie disponible.</p>@endforelse</div>
@endsection
