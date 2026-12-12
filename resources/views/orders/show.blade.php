@extends('layouts.app')
@section('title','Commande #'.$order->id)
@section('content')
<a class="back" href="{{ route('orders.index') }}">← Mes commandes</a><div class="heading"><div><h1>Commande #{{ $order->id }}</h1><p class="muted">{{ $order->created_at->format('d/m/Y H:i') }}</p></div>@include('partials.status')</div>
<div class="panel order-notice"><strong>Commande enregistrée</strong><p class="muted">Cette commande de démonstration ne donne lieu à aucun paiement bancaire.</p></div><div class="panel table-wrap section"><table><thead><tr><th>Produit</th><th>Quantité</th><th>Prix à la commande</th><th>Sous-total</th></tr></thead><tbody>@foreach($order->items as $item)<tr><td>{{ $item->product_name }}</td><td>{{ $item->quantity }}</td><td>{{ number_format($item->price,2,',',' ') }} DH</td><td>{{ number_format($item->quantity*$item->price,2,',',' ') }} DH</td></tr>@endforeach</tbody></table><div class="total"><span>Total de la commande</span><strong>{{ number_format($order->total,2,',',' ') }} DH</strong></div></div>
@endsection
