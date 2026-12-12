@extends('layouts.app')
@section('title','Contact')
@section('content')
<div class="panel info-page"><span class="eyebrow">INFORMATIONS</span><h1>Contact</h1><p>Ce site est un projet universitaire de démonstration. Aucun service client commercial ni adresse de contact publique n’a été configuré.</p><p>Vous pouvez retrouver vos commandes dans votre espace personnel.</p>@auth<a class="button" href="{{ route('orders.index') }}">Mes commandes</a>@else<a class="button" href="{{ route('login') }}">Se connecter</a>@endauth</div>
@endsection
