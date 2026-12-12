@extends('layouts.app')
@section('title','Clients')
@section('content')
<div class="admin-shell">
    @include('admin.sidebar')
    <div class="admin-main">
        <div class="heading"><div><h1>Clients</h1><p class="muted">{{ $customers->total() }} client(s)</p></div></div>
        <div class="panel table-wrap">
            <table>
                <thead><tr><th>Nom</th><th>Email</th><th>Commandes</th><th>Inscrit le</th></tr></thead>
                <tbody>
                @forelse($customers as $customer)
                    <tr>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->orders_count }}</td>
                        <td>{{ $customer->created_at?->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">Aucun client.</td></tr>
                @endforelse
                </tbody>
            </table>
            @include('partials.pagination', ['paginator' => $customers])
        </div>
    </div>
</div>
@endsection
