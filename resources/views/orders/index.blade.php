@extends('layouts.app')
@section('title','Mes commandes')
@section('content')
<div class="heading"><div><span class="eyebrow muted">HISTORIQUE</span><h1>Mes commandes</h1></div></div>
<div class="panel table-wrap"><table><thead><tr><th>Commande</th><th>Date</th><th>Montant</th><th>Statut</th><th>Détails</th></tr></thead><tbody>@forelse($orders as $order)<tr><td>#{{ $order->id }}</td><td>{{ $order->created_at->format('d/m/Y H:i') }}</td><td>{{ number_format($order->total,2,',',' ') }} DH</td><td>@include('partials.status')</td><td><a class="button small outline" href="{{ route('orders.show',$order) }}">Consulter</a></td></tr>@empty<tr><td colspan="5">Vous n'avez pas encore passé de commande. <a class="back" href="{{ route('products.index') }}">Découvrir la boutique →</a></td></tr>@endforelse</tbody></table>@include('partials.pagination',['paginator'=>$orders])</div>
@endsection
