<nav x-data="{ open: false }" class="app-navigation">
    <div class="navigation-inner">
        <div class="navigation-top">
            <a class="nav-brand" href="{{ route('dashboard') }}">
                <span class="nav-brand-mark">+</span>
                <span><strong>AgriMarket</strong><small>BURUNDI</small></span>
            </a>
            <button @click="open = ! open" class="nav-mobile-toggle" type="button" aria-label="Ouvrir le menu">
                <span></span><span></span><span></span>
            </button>
        </div>
        <div class="nav-links">
            <a class="side-link {{ request()->routeIs('dashboard') ? 'current' : '' }}" href="{{ route('dashboard') }}"><span>⌂</span> Tableau de bord</a>
            @if(Auth::user()->role === 'admin')
                <a class="side-link {{ request()->routeIs('admin.categories.*') ? 'current' : '' }}" href="{{ route('admin.categories.index') }}"><span>◫</span> Catégories</a>
                <a class="side-link {{ request()->routeIs('admin.users.*') ? 'current' : '' }}" href="{{ route('admin.users.index') }}"><span>👥</span> Utilisateurs</a>
            @endif
            @if(Auth::user()->role === 'producer')
                <a class="side-link {{ request()->routeIs('producer.products.*') ? 'current' : '' }}" href="{{ route('producer.products.index') }}"><span>▤</span> Mes produits</a>
                <a class="side-link {{ request()->routeIs('producer.farms.*') ? 'current' : '' }}" href="{{ route('producer.farms.index') }}"><span>🌱</span> Exploitations</a>
            @endif
            @if(Auth::user()->role === 'transporter')
                <a class="side-link {{ request()->routeIs('transporter.vehicles.*') ? 'current' : '' }}" href="{{ route('transporter.vehicles.index') }}"><span>🚛</span> Mes véhicules</a>
            @endif
            <a class="side-link {{ request()->routeIs('marketplace') ? 'current' : '' }}" href="{{ route('marketplace') }}"><span>◈</span> Marché</a>
            <a class="side-link {{ request()->routeIs('orders.*') ? 'current' : '' }}" href="{{ route('orders.index') }}"><span>▣</span> Commandes</a>
            <a class="side-link {{ request()->routeIs('cart.*') ? 'current' : '' }}" href="{{ route('cart.index') }}"><span>◇</span> Panier</a>
            <a class="side-link {{ request()->routeIs('transport-requests.*') ? 'current' : '' }}" href="{{ route('transport-requests.index') }}"><span>⌁</span> Transport</a>
            <a class="side-link {{ request()->routeIs('messages.*') ? 'current' : '' }}" href="{{ route('messages.index') }}"><span>✉</span> Messages</a>
            <a class="side-link {{ request()->routeIs('profile.*') ? 'current' : '' }}" href="{{ route('profile.edit') }}"><span>◎</span> Mon profil</a>
        </div>
        <div class="nav-account">
            <div class="account-user"><span class="account-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span><span><strong>{{ Auth::user()->name }}</strong><small>{{ Auth::user()->email }}</small></span></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-link" type="submit">Se déconnecter <span>↗</span></button></form>
        </div>
    </div>
    <div x-show="open" class="mobile-links"><a href="{{ route('dashboard') }}">Tableau de bord</a><a href="{{ route('marketplace') }}">Marché</a><a href="{{ route('orders.index') }}">Commandes</a><a href="{{ route('cart.index') }}">Panier</a><a href="{{ route('transport-requests.index') }}">Transport</a><a href="{{ route('messages.index') }}">Messages</a><a href="{{ route('profile.edit') }}">Mon profil</a></div>
</nav>
