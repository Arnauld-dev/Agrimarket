<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-green-950 leading-tight">Mon panier</h2>
    </x-slot>

    <div class="cart-page">
        <div class="cart-wrap">
            <div class="cart-heading">
                <div>
                    <p class="dashboard-kicker">VOTRE SÉLECTION</p>
                    <h1>Mon panier <small>({{ $items->count() }})</small></h1>
                </div>
                <a href="{{ route('marketplace') }}">Continuer mes achats →</a>
            </div>

            <div class="cart-layout">
                <section class="cart-items">
                    <div class="cart-table-head">
                        <span>Produit</span>
                        <span>Prix unitaire</span>
                        <span>Quantité</span>
                        <span>Total</span>
                        <span></span>
                    </div>

                    @forelse($items as $item)
                        <div class="cart-row">
                            <div class="cart-product">
                                <div class="cart-thumb product-color-{{ $loop->index % 6 }}">
                                    @if($item['product']->images->first())
                                        <img src="{{ asset('storage/' . $item['product']->images->first()->image_path) }}" alt="{{ $item['product']->name }}" style="width:100%; height:100%; object-fit:cover;">
                                    @else
                                        {{ strtoupper(substr($item['product']->name, 0, 1)) }}
                                    @endif
                                </div>
                                <div>
                                    <strong>{{ $item['product']->name }}</strong>
                                    <small style="display:block; color:#798f80; font-size:0.65rem;">{{ $item['product']->province ?? 'Burundi' }}</small>
                                </div>
                            </div>

                            <span>{{ number_format($item['product']->price_per_unit, 0, ',', ' ') }} {{ $item['product']->currency }}</span>

                            <form method="POST" action="{{ route('cart.update', $item['product']) }}" class="cart-quantity">
                                @csrf
                                @method('PATCH')
                                <button type="submit" name="quantity" value="{{ max(1, $item['quantity'] - 1) }}" title="Diminuer">−</button>
                                <strong>{{ $item['quantity'] }} {{ $item['product']->unit }}</strong>
                                <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" title="Augmenter">+</button>
                            </form>

                            <b>{{ number_format($item['subtotal'], 0, ',', ' ') }} {{ $item['product']->currency }}</b>

                            <form method="POST" action="{{ route('cart.destroy', $item['product']) }}">
                                @csrf
                                @method('DELETE')
                                <button class="crud-button danger" style="padding:0.3rem 0.55rem; font-size:0.65rem;" type="submit" title="Supprimer du panier">Supprimer</button>
                            </form>
                        </div>
                    @empty
                        <div class="cart-empty">
                            <strong>Votre panier est vide.</strong>
                            <p>Ajoutez des produits agricoles depuis le marché pour démarrer vos achats.</p>
                            <a class="crud-button primary" href="{{ route('marketplace') }}" style="display:inline-block; margin-top:1rem;">Explorer le marché</a>
                        </div>
                    @endforelse
                </section>

                @if($items->isNotEmpty())
                    <aside class="cart-summary">
                        <p class="dashboard-kicker">RÉSUMÉ DE LA COMMANDE</p>
                        <div>
                            <span>Sous-total</span>
                            <strong>{{ number_format($subtotal, 0, ',', ' ') }} FBU</strong>
                        </div>
                        <div>
                            <span>Frais de livraison</span>
                            <strong>{{ number_format($deliveryFee, 0, ',', ' ') }} FBU</strong>
                        </div>
                        <hr>
                        <div class="cart-total">
                            <span>Total</span>
                            <strong>{{ number_format($subtotal + $deliveryFee, 0, ',', ' ') }} FBU</strong>
                        </div>
                        <a class="cart-checkout" href="{{ route('checkout') }}">Passer la commande <span>→</span></a>
                    </aside>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
