@extends('layouts.app')
@section('title','Commandes')
@section('content')
<div class="admin-shell">
    @include('admin.sidebar')
    <div class="admin-main">
        <div class="heading"><div><h1>Commandes</h1><p class="muted">{{ $orders->total() }} commande(s)</p></div></div>
        <div class="panel table-wrap">
            <table>
                <thead><tr><th>Commande</th><th>Client</th><th>Date</th><th>Montant</th><th>Statut</th><th>Modifier</th></tr></thead>
                <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><a href="{{ route('orders.show', $order) }}">CMD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</a></td>
                        <td>{{ $order->user->name }}</td>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ number_format($order->total, 2, ',', ' ') }} DH</td>
                        <td>@include('partials.status')</td>
                        <td>
                            <form class="inline" method="POST" action="{{ route('admin.orders.update', $order) }}">
                                @csrf @method('PATCH')
                                <select name="status" aria-label="Statut de la commande {{ $order->id }}">
                                    @foreach(['pending'=>'En attente','confirmed'=>'Confirmée','shipped'=>'Expédiée','cancelled'=>'Annulée'] as $value=>$label)
                                        <option value="{{ $value }}" @selected($order->status===$value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <button class="button small" type="submit">OK</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Aucune commande.</td></tr>
                @endforelse
                </tbody>
            </table>
            @include('partials.pagination', ['paginator' => $orders])
        </div>
    </div>
</div>
@endsection
