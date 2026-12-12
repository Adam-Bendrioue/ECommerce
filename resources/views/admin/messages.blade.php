@extends('layouts.app')
@section('title','Messages')
@section('content')
<div class="admin-shell">
    @include('admin.sidebar')
    <div class="admin-main">
        <div class="heading"><div><h1>Messages</h1><p class="muted">{{ $messages->total() }} message(s) reçu(s) via le formulaire de contact.</p></div></div>
        @forelse($messages as $message)
            <article class="panel message-card">
                <strong>{{ $message->name }}</strong>
                <p class="muted">{{ $message->email }} · {{ $message->created_at->format('d/m/Y H:i') }}</p>
                <p>{{ $message->message }}</p>
            </article>
        @empty
            <div class="panel empty-state"><h2>Aucun message</h2><p>Les messages envoyés depuis la page Contact apparaîtront ici.</p></div>
        @endforelse
        @include('partials.pagination', ['paginator' => $messages])
    </div>
</div>
@endsection
