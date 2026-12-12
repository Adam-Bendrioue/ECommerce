@extends('layouts.app')
@section('title','À propos')
@section('content')
<section class="panel page-copy">
    <span class="eyebrow muted">LA BOUTIQUE</span>
    <h1>À propos d'ECommerce</h1>
    <p>ECommerce est une boutique en ligne spécialisée dans les smartphones, les ordinateurs portables et les montres connectées.</p>
    <p>Le catalogue présente 10 catégories et 30 produits de démonstration, avec leurs photos, leurs prix en DH et leurs descriptions. Aucune caractéristique technique n'est affichée si elle n'est pas enregistrée dans la base.</p>
    <p>Ce site est un mini-projet universitaire Laravel : Blade, MySQL, sessions, Sanctum, Gates et Policies. Les commandes se règlent en paiement à la livraison, clairement indiqué comme mode de démonstration. Il n'y a pas de paiement bancaire.</p>
    <p><a class="button" href="{{ route('products.index') }}">Découvrir nos produits</a></p>
</section>
@endsection
