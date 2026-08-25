<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-green-950 leading-tight">Commande #{{ $order->order_number }}</h2></x-slot>
    <div class="py-10 detail-page">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <a class="back-link" href="{{ route('orders.index') }}">← Retour aux commandes</a>

            @if(session('status'))
                <div class="transport-success" style="margin-bottom:1.2rem;">{{ session('status') }}</div>
            @endif

            <div class="order-detail">
                <div class="table-heading">
                    <div>
                        <p class="dashboard-kicker">COMMANDE DU {{ $order->ordered_at?->format('d/m/Y') }}</p>
                        <h1>#{{ $order->order_number }}</h1>
                    </div>
                    <span class="status status-{{ $order->status }}">{{ match($order->status) {
                        'pending' => 'En attente',
                        'confirmed' => 'Confirmée',
                        'shipped' => 'Expédiée',
                        'delivered' => 'Livrée',
                        'cancelled' => 'Annulée',
                        default => ucfirst($order->status)
                    } }}</span>
                </div>

                {{-- Items table --}}
                <div class="order-items">
                    <div class="producer-order-head">
                        <span>Produit</span>
                        <span>Quantité</span>
                        <span>Prix unitaire</span>
                        <span>Sous-total</span>
                    </div>
                    @forelse($order->items as $item)
                        <div class="order-item">
                            <span>{{ $item->product?->name ?? 'Produit supprimé' }}</span>
                            <span>{{ $item->quantity }} {{ $item->unit }}</span>
                            <span>{{ number_format($item->unit_price, 0, ',', ' ') }} {{ $order->currency }}</span>
                            <strong>{{ number_format($item->subtotal, 0, ',', ' ') }} {{ $order->currency }}</strong>
                        </div>
                    @empty
                        <p class="empty-orders">Aucun article dans cette commande.</p>
                    @endforelse
                </div>

                <div class="order-total">
                    <span>Total</span>
                    <strong>{{ number_format($order->total_amount, 0, ',', ' ') }} {{ $order->currency }}</strong>
                </div>

                @if($order->delivery_address)
                <div class="delivery-box">
                    <strong>Adresse de livraison</strong>
                    <span>{{ $order->delivery_address }}, {{ $order->delivery_commune }}, {{ $order->delivery_province }}</span>
                </div>
                @endif

                @if($order->payment_method)
                <div class="delivery-box">
                    <strong>Mode de paiement</strong>
                    <span>{{ match($order->payment_method) {
                        'mobile_money' => 'Mobile Money',
                        'cash' => 'Paiement à la livraison',
                        'bank_transfer' => 'Virement bancaire',
                        default => ucfirst($order->payment_method)
                    } }}</span>
                </div>
                @endif

                {{-- Status transition buttons for admin/producer --}}
                @php
                    $user = Auth::user();
                    $isProducer = $order->items->where('producer_id', $user->producerProfile?->id)->isNotEmpty();
                    $isAdmin = $user->role === 'admin';
                    $canManage = $isAdmin || $isProducer;
                @endphp

                @if($canManage && $order->status !== 'delivered' && $order->status !== 'cancelled')
                <div class="order-actions" style="margin-top:1.5rem; display:flex; gap:0.75rem; flex-wrap:wrap;">
                    @if($order->status === 'pending')
                        <form method="POST" action="{{ route('orders.updateStatus', $order) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="confirmed">
                            <button type="submit" class="crud-button primary">✓ Confirmer la commande</button>
                        </form>
                        <form method="POST" action="{{ route('orders.updateStatus', $order) }}" onsubmit="return confirm('Annuler cette commande ?')">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="cancelled">
                            <button type="submit" class="crud-button danger">✕ Annuler</button>
                        </form>
                    @endif
                    @if($order->status === 'confirmed')
                        <form method="POST" action="{{ route('orders.updateStatus', $order) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="shipped">
                            <button type="submit" class="crud-button primary">📦 Marquer comme expédiée</button>
                        </form>
                        <form method="POST" action="{{ route('orders.updateStatus', $order) }}" onsubmit="return confirm('Annuler cette commande ?')">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="cancelled">
                            <button type="submit" class="crud-button danger">✕ Annuler</button>
                        </form>
                    @endif
                    @if($order->status === 'shipped')
                        <form method="POST" action="{{ route('orders.updateStatus', $order) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="delivered">
                            <button type="submit" class="crud-button primary">✔ Marquer comme livrée</button>
                        </form>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
