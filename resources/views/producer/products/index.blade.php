<x-app-layout>
    <x-slot name="header">
        <div class="crud-header">
            <div>
                <p class="dashboard-kicker">ESPACE PRODUCTEUR</p>
                <h2>Mes produits</h2>
            </div>
            <a class="crud-button primary" href="{{ route('producer.products.create') }}">+ Ajouter un produit</a>
        </div>
    </x-slot>

    <div class="crud-page" x-data="{ deleteId: null }">
        @if(session('success'))
            <div class="crud-alert">{{ session('success') }}</div>
        @endif

        <div class="crud-toolbar">
            <form method="GET" action="{{ route('producer.products.index') }}">
                <input name="search" value="{{ request('search') }}" placeholder="Rechercher par nom de produit..." aria-label="Rechercher un produit">
                <button class="crud-button secondary" type="submit">Rechercher</button>
            </form>
        </div>

        @if($products->isEmpty())
            <div class="crud-empty">
                <strong>Aucun produit disponible.</strong>
                <p>Ajoutez votre première offre pour la rendre visible sur le marché.</p>
                <a class="crud-button primary" href="{{ route('producer.products.create') }}">+ Ajouter un produit</a>
            </div>
        @else
            <div class="crud-table-wrap">
                <table class="crud-table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Produit</th>
                            <th>Catégorie</th>
                            <th>Stock</th>
                            <th>Prix</th>
                            <th>Province</th>
                            <th>Statut</th>
                            <th>Créé le</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>
                                    <div class="crud-thumb">
                                        @if($product->images->first())
                                            <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}">
                                        @else
                                            {{ strtoupper(substr($product->name, 0, 1)) }}
                                        @endif
                                    </div>
                                </td>
                                <td><strong>{{ $product->name }}</strong></td>
                                <td>{{ $product->category?->name ?? 'Non classé' }}</td>
                                <td>{{ number_format($product->quantity_available, 2, ',', ' ') }} {{ $product->unit }}</td>
                                <td>{{ number_format($product->price_per_unit, 0, ',', ' ') }} {{ $product->currency }}</td>
                                <td>{{ $product->province }}</td>
                                <td>
                                    <span class="crud-status {{ $product->status === 'disponible' ? 'available' : 'unavailable' }}">
                                        {{ ucfirst($product->status) }}
                                    </span>
                                </td>
                                <td>{{ $product->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="crud-actions">
                                        <a class="crud-action-link" href="{{ route('producer.products.show', $product) }}">Voir</a>
                                        <a class="crud-action-link edit" href="{{ route('producer.products.edit', $product) }}">Modifier</a>
                                        <button class="crud-action-btn delete" type="button" @click="deleteId = {{ $product->id }}">Supprimer</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $products->links() }}
            </div>
        @endif

        <div class="crud-modal-backdrop" x-show="deleteId" x-cloak>
            <div class="crud-modal" role="dialog" aria-modal="true">
                <h3>Supprimer le produit ?</h3>
                <p>Cette action est irréversible. Êtes-vous sûr de vouloir supprimer ce produit ?</p>
                <form method="POST" x-bind:action="'/producer/products/' + deleteId">
                    @csrf
                    @method('DELETE')
                    <div class="crud-form-actions">
                        <button class="crud-button secondary" type="button" @click="deleteId = null">Annuler</button>
                        <button class="crud-button danger" type="submit">Supprimer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
