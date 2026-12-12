<aside class="admin-side">
    <p class="eyebrow">Administration</p>
    <nav class="side-nav" aria-label="Administration">
        <a class="{{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" href="{{ route('admin.dashboard') }}">Tableau de bord</a>
        <a class="{{ request()->routeIs('admin.products') || request()->routeIs('products.create') || request()->routeIs('products.edit') ? 'is-active' : '' }}" href="{{ route('admin.products') }}">Produits</a>
        <a class="{{ request()->routeIs('categories.*') ? 'is-active' : '' }}" href="{{ route('categories.index') }}">Catégories</a>
        <a class="{{ request()->routeIs('admin.orders') ? 'is-active' : '' }}" href="{{ route('admin.orders') }}">Commandes</a>
        <a class="{{ request()->routeIs('admin.customers') ? 'is-active' : '' }}" href="{{ route('admin.customers') }}">Clients</a>
        <a class="{{ request()->routeIs('admin.messages') ? 'is-active' : '' }}" href="{{ route('admin.messages') }}">Messages</a>
        <a href="{{ route('products.index') }}">Voir la boutique</a>
    </nav>
</aside>
