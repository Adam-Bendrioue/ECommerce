@extends('layouts.app')
@section('title','Clients')
@section('content')
<a class="back" href="{{ route('admin.dashboard') }}">← Administration</a><div class="heading"><h1>Clients</h1><p class="muted">{{ $clients->total() }} compte(s)</p></div><div class="panel table-wrap"><table><thead><tr><th>Nom</th><th>Email</th><th>Inscription</th><th>Commandes</th></tr></thead><tbody>@forelse($clients as $client)<tr><td>{{ $client->name }}</td><td>{{ $client->email }}</td><td>{{ $client->created_at->format('d/m/Y') }}</td><td>{{ $client->orders_count }}</td></tr>@empty<tr><td colspan="4">Aucun client.</td></tr>@endforelse</tbody></table>@include('partials.pagination',['paginator'=>$clients])</div>
@endsection
