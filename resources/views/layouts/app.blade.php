<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Boutique') | ECommerce</title>
    <link rel="stylesheet" href="{{ asset('css/ecommerce.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ecommerce-pro.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ecommerce-dark.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ecommerce-final.css') }}">
    <script>try { if(localStorage.getItem('ecommerce-theme')==='light') document.documentElement.dataset.theme='light'; } catch(e) {}</script>
    <script src="{{ asset('js/ecommerce.js') }}" defer></script>
    <script>
        window.nextStoreImage = function(img) {
            let urls;
            try { urls = JSON.parse(img.dataset.fallbacks || '[]'); } catch (e) { urls = []; }
            if (!urls.length) { img.onerror = null; return; }
            const url = urls.shift();
            img.dataset.fallbacks = JSON.stringify(urls);
            img.src = url;
        };
    </script>
    <link rel="icon" type="image/png" href="{{ asset('images/adam-tech-logo.png') }}?v=adamtech1">
</head>
<body>
<a class="skip-link" href="#main-content">Aller au contenu</a>
<header class="topbar store-header"><div class="shell store-navigation">
    <div class="header-top">
        <a class="brand" href="{{ route('home') }}" aria-label="ECommerce – Accueil">E<span>Commerce.</span></a>
        <form class="header-search" method="GET" action="{{ route('products.index') }}" role="search">
            @include('partials.icon',['icon'=>'search'])<input name="q" type="search" placeholder="Rechercher un produit, une marque…" aria-label="Rechercher un produit" value="{{ request('q') }}" maxlength="100"><button class="icon-button" type="submit" aria-label="Rechercher">@include('partials.icon',['icon'=>'arrow'])</button>
        </form>
        <div class="header-tools">
            <button type="button" class="icon-button" data-theme-toggle aria-label="Changer le thème" title="Changer le thème">@include('partials.icon',['icon'=>'sun'])</button>
            @auth
                <a class="icon-button" href="{{ route('favorites.index') }}" aria-label="Mes favoris" title="Mes favoris">@include('partials.icon',['icon'=>'heart'])</a>
                <a class="icon-button cart-link" href="{{ route('cart.index') }}" aria-label="Mon panier" title="Mon panier">@include('partials.icon',['icon'=>'cart'])<span class="cart-count">{{ (int) (auth()->user()->cart?->items()->sum('quantity') ?? 0) }}</span></a>
                <details class="account-menu"><summary>@include('partials.icon',['icon'=>'user']) <span class="user">{{ auth()->user()->name }}</span></summary><div class="account-dropdown"><a href="{{ route('orders.index') }}">Mes commandes</a><a href="{{ route('favorites.index') }}">Mes favoris</a>@can('access-admin')<a href="{{ route('admin.dashboard') }}">Administration</a>@endcan<form method="POST" action="{{ route('logout') }}">@csrf<button class="button outline small full" type="submit">Déconnexion</button></form></div></details>
            @else
                <a class="button outline small" href="{{ route('login') }}">Connexion</a><a class="button small" href="{{ route('register') }}">Inscription</a>
            @endauth
            <button class="icon-button mobile-toggle" data-menu-toggle type="button" aria-controls="main-navigation" aria-expanded="false" aria-label="Ouvrir le menu">@include('partials.icon',['icon'=>'menu'])</button>
        </div>
    </div>
    <nav id="main-navigation" class="header-links" aria-label="Navigation principale">
        <a href="{{ route('home') }}">Accueil</a>
        @foreach(['Smartphones','Ordinateurs','Montres'] as $family)<a class="{{ request('family')===$family ? 'active' : '' }}" href="{{ route('products.index',['family'=>$family]) }}">{{ $family === 'Montres' ? 'Montres connectées' : $family }}</a>@endforeach
        <a href="{{ route('categories.index') }}">Catégories</a><a href="{{ route('about') }}">À propos</a><a href="{{ route('contact') }}">Contact</a>
        @auth<a href="{{ route('orders.index') }}">Commandes</a>@endauth
        @can('access-admin')<a href="{{ route('admin.dashboard') }}">Administration</a>@endcan
    </nav>
</div></header>
<main id="main-content" class="shell main">
    @if(session('success'))<div class="alert success store-toast" role="status"><span>{{ session('success') }}</span><button type="button" data-dismiss aria-label="Fermer">×</button></div>@endif
    @if($errors->any())<div class="alert error" role="alert"><strong>Vérifiez les informations :</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
<footer class="store-footer"><div class="shell">
    <div class="footer-main">
        <div><a class="brand" href="{{ route('home') }}">E<span>Commerce.</span></a><p>La technologie, à votre portée.</p></div>
        <div><h3>Explorer</h3><a href="{{ route('products.index', ['family'=>'Smartphones']) }}">Smartphones</a><a href="{{ route('products.index', ['family'=>'Ordinateurs']) }}">Ordinateurs</a><a href="{{ route('products.index', ['family'=>'Montres']) }}">Montres connectées</a></div>
        <div><h3>Votre espace</h3>@auth<a href="{{ route('cart.index') }}">Mon panier</a><a href="{{ route('orders.index') }}">Mes commandes</a>@else<a href="{{ route('login') }}">Connexion</a><a href="{{ route('register') }}">Créer un compte</a>@endauth<a href="{{ asset('images/products/credits.html') }}">Crédits photos</a></div>
    </div>
    <div class="footer-info"><a href="{{ route('about') }}">À propos</a><a href="{{ route('contact') }}">Contact</a></div><div class="footer-bottom"><span>© {{ date('Y') }} ECommerce · Mini-projet Laravel</span><span>Prix de démonstration en MAD</span></div>
</div></footer>
<button class="back-top icon-button" type="button" data-back-top aria-label="Retour en haut" hidden>↑</button>
</body>
</html>
