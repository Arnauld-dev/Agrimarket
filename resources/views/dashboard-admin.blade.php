<x-app-layout>
    <x-slot name="header">
        <div class="producer-header">
            <div>
                <p class="dashboard-kicker">PANNEAU D'ADMINISTRATION</p>
                <h2>Tableau de bord Administrateur</h2>
            </div>
            <div class="header-date">{{ now()->translatedFormat('l d F Y') }}</div>
        </div>
    </x-slot>

    <div class="py-8 producer-dashboard">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Statistiques Globales --}}
            <div class="producer-stat-grid">
                <div class="producer-stat">
                    <span>UTILISATEURS</span>
                    <strong>{{ $usersCount }}</strong>
                    <small class="positive">{{ $producersCount }} producteurs enregistrés</small>
                </div>
                <div class="producer-stat">
                    <span>PRODUITS AU TOTAL</span>
                    <strong>{{ $productsCount }}</strong>
                    <small class="positive">{{ $activeProductsCount }} disponibles</small>
                </div>
                <div class="producer-stat">
                    <span>COMMANDES GLOBALES</span>
                    <strong>{{ $ordersCount }}</strong>
                    <small class="positive">{{ $pendingOrdersCount }} en attente</small>
                </div>
                <div class="producer-stat">
                    <span>VOLUME DES VENTES</span>
                    <strong>{{ number_format($revenueTotal, 0, ',', ' ') }} FBU</strong>
                    <small class="positive">Chiffre d'affaires cumulé</small>
                </div>
            </div>

            {{-- Graphiques & Raccourcis --}}
            <div class="producer-chart-grid mt-6">
                <section class="producer-panel">
                    <div class="producer-panel-heading">
                        <h2>Derniers utilisateurs inscrits</h2>
                        <a href="{{ route('admin.users.index') }}">Gérer les utilisateurs →</a>
                    </div>
                    <div class="producer-order-head">
                        <span>Nom</span>
                        <span>Email</span>
                        <span>Rôle</span>
                        <span>Statut</span>
                        <span>Inscrit le</span>
                    </div>
                    @forelse($recentUsers as $user)
                        <div class="producer-order-row">
                            <span><strong>{{ $user->name }}</strong></span>
                            <span>{{ $user->email }}</span>
                            <span class="status status-{{ $user->status }}">{{ ucfirst($user->role) }}</span>
                            <span class="status status-{{ $user->status }}">{{ ucfirst($user->status) }}</span>
                            <span>{{ $user->created_at->format('d/m/Y') }}</span>
                        </div>
                    @empty
                        <div class="producer-empty">Aucun utilisateur enregistré.</div>
                    @endforelse
                </section>

                <section class="producer-panel">
                    <div class="producer-panel-heading">
                        <h2>Accès rapide Admin</h2>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:0.75rem; margin-top:0.75rem;">
                        <a class="crud-button primary" href="{{ route('admin.categories.index') }}">
                            <span>◫</span> Gérer les Catégories ({{ $categoriesCount }})
                        </a>
                        <a class="crud-button secondary" href="{{ route('admin.users.index') }}">
                            <span>👥</span> Gérer les Utilisateurs ({{ $usersCount }})
                        </a>
                        <a class="crud-button secondary" href="{{ route('marketplace') }}">
                            <span>◈</span> Consulter la Marketplace
                        </a>
                    </div>
                </section>
            </div>

            {{-- Dernières Commandes Globales --}}
            <section class="producer-panel recent-orders mt-6">
                <div class="producer-panel-heading">
                    <h2>Dernières commandes sur la plateforme</h2>
                    <a href="{{ route('orders.index') }}">Voir toutes les commandes →</a>
                </div>
                <div class="producer-order-head">
                    <span>Commande</span>
                    <span>Client</span>
                    <span>Statut</span>
                    <span>Total</span>
                    <span>Date</span>
                </div>
                @forelse($recentOrders as $order)
                    <div class="producer-order-row">
                        <span>#{{ $order->order_number }}</span>
                        <strong>{{ $order->buyer?->user?->name ?? 'Acheteur' }}</strong>
                        <span class="status status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                        <b>{{ number_format($order->total_amount, 0, ',', ' ') }} {{ $order->currency }}</b>
                        <span>{{ $order->ordered_at?->format('d/m/Y H:i') }}</span>
                    </div>
                @empty
                    <div class="producer-empty">Aucune commande enregistrée pour le moment.</div>
                @endforelse
            </section>
        </div>
    </div>
</x-app-layout>
