@extends('layouts.app')
@section('title','Contact')
@section('content')
<section class="panel page-copy form-panel">
    <span class="eyebrow muted">ÉCRIRE</span>
    <h1>Contact</h1>
    <p class="muted">Ce mini-projet ne publie pas d'adresse commerciale, de téléphone ni de comptes de réseaux sociaux. Le message est enregistré dans la base et consultable par l'administrateur.</p>
    <form method="POST" action="{{ route('contact.store') }}">
        @csrf
        <label>Nom
            <span class="input-shell">
                <input name="name" required maxlength="255" value="{{ old('name', auth()->user()->name ?? '') }}" autocomplete="name">
            </span>
            @error('name')<small class="field-error">{{ $message }}</small>@enderror
        </label>
        <label>Email
            <span class="input-shell">
                <input type="email" name="email" required maxlength="255" value="{{ old('email', auth()->user()->email ?? '') }}" autocomplete="email">
            </span>
            @error('email')<small class="field-error">{{ $message }}</small>@enderror
        </label>
        <label>Message
            <textarea name="message" rows="5" required minlength="10" maxlength="2000">{{ old('message') }}</textarea>
            @error('message')<small class="field-error">{{ $message }}</small>@enderror
        </label>
        <button class="button" type="submit">Envoyer</button>
    </form>
</section>
@endsection
