@extends('layouts.app')
@section('title','À propos')
@section('content')
<div class="panel info-page"><span class="eyebrow">NOTRE PROJET</span><h1>À propos d’ECommerce</h1><p>ECommerce est une boutique adam-tech de démonstration réalisée dans le cadre d’un mini-projet universitaire Laravel.</p><p>Découvrez les smartphones, ordinateurs et montres connectées de notre catalogue. Les commandes sont simulées et aucun paiement réel n’est effectué.</p><a class="button" href="{{ route('products.index') }}">Découvrir le catalogue</a></div>
@endsection
