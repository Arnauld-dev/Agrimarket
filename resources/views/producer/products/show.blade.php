<x-app-layout>
    <x-slot name="header">
        <div class="crud-header">
            <div>
                <p class="dashboard-kicker">DÉTAIL DU PRODUIT</p>
                <h2>{{ $product->name }}</h2>
            </div>
            <div class="crud-header-actions">
                <a class="crud-button secondary" href="{{ route('producer.products.edit', $product) }}">Modifier</a>
                <button class="crud-button danger" type="button" x-data @click="$dispatch('open-delete-modal')">Supprimer</button>
            </div>
        </div>
    </x-slot>

    <div class="crud-page" x-data="{ deleteOpen: false }" @open-delete-modal.window="deleteOpen = true">
        @if(session('success'))
            <div class="crud-alert">{{ session('success') }}</div>
        @endif

        <div class="crud-detail">
            <div class="crud-detail-visual">
                @if($product->images->first())
                    <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}">
                @else
                    {{ strtoupper(substr($product->name, 0, 1)) }}
                @endif
            </div>
            <div class="crud-detail-content">
                <span class="crud-status {{ $product->status === 'disponible' ? 'available' : 'unavailable' }}">
                    {{ ucfirst($product->status) }}
                </span>
                <p class="product-category">{{ $product->category?->name ?? 'Non classé' }}</p>
                <h1>{{ $product->name }}</h1>
                <p>{{ $product->description ?: 'Aucune description renseignée.' }}</p>
                <dl>
                    <div>
                        <dt>Quantité disponible</dt>
                        <dd>{{ number_format($product->quantity_available, 2, ',', ' ') }} {{ $product->unit }}</dd>
                    </div>
                    <div>
                        <dt>Prix unitaire</dt>
                        <dd>{{ number_format($product->price_per_unit, 0, ',', ' ') }} {{ $product->currency }}</dd>
                    </div>
                    <div>
                        <dt>Commande minimale</dt>
                        <dd>{{ number_format($product->minimum_order_quantity, 2, ',', ' ') }} {{ $product->unit }}</dd>
                    </div>
                    <div>
                        <dt>Qualité</dt>
                        <dd>{{ $product->quality_grade ?: 'Non précisée' }}</dd>
                    </div>
                    <div>
                        <dt>Province</dt>
                        <dd>{{ $product->province }}</dd>
                    </div>
                    <div>
                        <dt>Commune</dt>
                        <dd>{{ $product->commune }}</dd>
                    </div>
                    <div>
                        <dt>Date de récolte</dt>
                        <dd>{{ $product->harvest_date ? \Carbon\Carbon::parse($product->harvest_date)->format('d/m/Y') : 'Non précisée' }}</dd>
                    </div>
                    <div>
                        <dt>Date de création</dt>
                        <dd>{{ $product->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <a class="crud-back" href="{{ route('producer.products.index') }}">Retour aux produits</a>

        <div class="crud-modal-backdrop" x-show="deleteOpen" x-cloak>
            <div class="crud-modal" role="dialog" aria-modal="true">
                <h3>Supprimer le produit ?</h3>
                <p>Cette action est irréversible. Êtes-vous sûr de vouloir supprimer ce produit ?</p>
                <form method="POST" action="{{ route('producer.products.destroy', $product) }}">
                    @csrf
                    @method('DELETE')
                    <div class="crud-form-actions">
                        <button class="crud-button secondary" type="button" @click="deleteOpen = false">Annuler</button>
                        <button class="crud-button danger" type="submit">Supprimer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
