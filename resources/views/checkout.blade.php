<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-green-950 leading-tight">Passer la commande</h2>
    </x-slot>

    <div class="checkout-page">
        <div class="checkout-wrap">
            <div class="checkout-heading">
                <div>
                    <p class="dashboard-kicker">FINALISER VOTRE ACHAT</p>
                    <h1>Passer la commande</h1>
                </div>
                <a href="{{ route('cart.index') }}">← Modifier le panier</a>
            </div>

            <form method="POST" action="{{ route('checkout.confirm') }}" class="checkout-grid">
                @csrf
                <section class="checkout-panel">
                    <h2>Informations de livraison</h2>
                    <div class="checkout-fields">
                        <div>
                            <label for="delivery_address">Adresse de livraison détaillée *</label>
                            <input id="delivery_address" name="delivery_address" value="{{ old('delivery_address', Auth::user()->address ?? '') }}" placeholder="Quartier, avenue, numéro de maison ou point de repère" required>
                        </div>
                        <div>
                            <label for="delivery_province">Province *</label>
                            <select id="delivery_province" name="delivery_province" required>
                                <option value="">Choisir une province</option>
                                @foreach(['Bubanza', 'Bujumbura Mairie', 'Bujumbura Rural', 'Bururi', 'Cankuzo', 'Cibitoke', 'Gitega', 'Karusi', 'Kayanza', 'Kirundo', 'Makamba', 'Muramvya', 'Muyinga', 'Mwaro', 'Ngozi', 'Rumonge', 'Rutana', 'Ruyigi'] as $prov)
                                    <option value="{{ $prov }}" {{ old('delivery_province', Auth::user()->province ?? '') === $prov ? 'selected' : '' }}>{{ $prov }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="delivery_commune">Commune *</label>
                            <input id="delivery_commune" name="delivery_commune" value="{{ old('delivery_commune', Auth::user()->commune ?? '') }}" placeholder="Ex: Mukaza, Ntahangwa, Muha..." required>
                        </div>
                        <div>
                            <label for="notes">Instructions particulières / Notes</label>
                            <input id="notes" name="notes" value="{{ old('notes') }}" placeholder="Ex: Livraison en matinée, appeler avant d'arriver...">
                        </div>
                    </div>

                    <h2 class="payment-title">Méthode de paiement</h2>
                    <div class="payment-options">
                        <label>
                            <input type="radio" name="payment_method" value="delivery" checked>
                            <span>
                                <strong>Paiement à la livraison</strong>
                                <small>Payez en espèces ou mobile à la réception</small>
                            </span>
                        </label>
                        <label>
                            <input type="radio" name="payment_method" value="mobile_money">
                            <span>
                                <strong>Lumicash / Ecocash</strong>
                                <small>Paiement mobile instantané</small>
                            </span>
                        </label>
                        <label>
                            <input type="radio" name="payment_method" value="bank_transfer">
                            <span>
                                <strong>Virement bancaire</strong>
                                <small>Recommandé pour les commandes grossistes</small>
                            </span>
                        </label>
                    </div>

                    <x-input-error :messages="$errors->all()" class="mt-3" />
                </section>

                <aside class="checkout-panel checkout-summary">
                    <h2>Récapitulatif de la commande</h2>
                    @foreach($items as $item)
                        <div class="checkout-item">
                            <span>
                                <b>{{ $item['product']->name }}</b>
                                <small>{{ $item['quantity'] }} {{ $item['product']->unit }} × {{ number_format($item['product']->price_per_unit, 0, ',', ' ') }} FBU</small>
                            </span>
                            <strong>{{ number_format($item['subtotal'], 0, ',', ' ') }} FBU</strong>
                        </div>
                    @endforeach

                    <div class="summary-line">
                        <span>Sous-total</span>
                        <strong>{{ number_format($subtotal, 0, ',', ' ') }} FBU</strong>
                    </div>
                    <div class="summary-line">
                        <span>Frais de livraison</span>
                        <strong>{{ number_format($deliveryFee, 0, ',', ' ') }} FBU</strong>
                    </div>
                    <div class="summary-total">
                        <span>Total à payer</span>
                        <strong>{{ number_format($subtotal + $deliveryFee, 0, ',', ' ') }} FBU</strong>
                    </div>

                    <button class="confirm-order" type="submit">Confirmer la commande <span>→</span></button>
                </aside>
            </form>
        </div>
    </div>
</x-app-layout>
