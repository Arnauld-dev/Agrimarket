<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-green-950 leading-tight">
            Tableau de bord
        </h2>
    </x-slot>

    <div class="py-12 dashboard-wrap">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="dashboard-welcome">
                <p class="dashboard-kicker">ESPACE AGRIMARKET</p>
                <h1>Bienvenue, {{ Auth::user()->name }}</h1>
                <p>Retrouvez vos produits, vos commandes et vos échanges au même endroit.</p>
            </div>
            <div class="dashboard-stats">
                <div class="stat-card"><span>PRODUITS ACTIFS</span><strong>{{ $productsCount }}</strong><small>Dans le catalogue</small></div>
                <div class="stat-card"><span>COMMANDES</span><strong>{{ $ordersCount }}</strong><small>Total enregistré</small></div>
                <div class="stat-card"><span>EN ATTENTE</span><strong>{{ $pendingOrdersCount }}</strong><small>À traiter</small></div>
                <div class="stat-card"><span>TRANSPORTS</span><strong>{{ $transportRequestsCount }}</strong><small>Demandes créées</small></div>
            </div>
            <div class="dashboard-lower">
                <section class="dashboard-table"><div class="table-heading"><h2>Commandes récentes</h2><a href="{{ route('orders.index') }}">Voir tout →</a></div><div class="order-list">@forelse ($recentOrders as $order)<div class="order-row"><span>#{{ $order->order_number }}</span><strong>{{ $order->buyer?->user?->name ?? 'Acheteur' }}</strong><span class="status status-{{ $order->status }}">{{ ucfirst($order->status) }}</span><b>{{ number_format($order->total_amount, 0, ',', ' ') }} {{ $order->currency }}</b></div>@empty<div class="empty-orders">Aucune commande enregistrée pour le moment.</div>@endforelse</div></section>
                <section class="dashboard-quick"><p class="dashboard-kicker">ACTION RAPIDE</p><h2>Faire avancer le marché.</h2><p>Ajoutez une offre ou consultez les demandes des acheteurs.</p><a class="quick-action" href="{{ route('marketplace') }}">Explorer le catalogue <span>↗</span></a></section>
                </div>
        </div>
    </div>
</x-app-layout>
