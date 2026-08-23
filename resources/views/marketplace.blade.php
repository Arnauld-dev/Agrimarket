<x-app-layout>
    <x-slot name="header">
        <div class="market-header">
            <h2>Marché agricole</h2>
            <form class="market-top-search" method="GET" action="{{ route('marketplace') }}">
                @if(request('category_id'))
                    <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                @endif
                @if(request('province'))
                    <input type="hidden" name="province" value="{{ request('province') }}">
                @endif
                <span>⌕</span>
                <input name="search" value="{{ request('search') }}" placeholder="Rechercher un produit, producteur...">
                <button type="submit">Rechercher</button>
            </form>
            <div class="market-view-toggle">
                <button type="button" class="selected">▦ Grille</button>
                <a href="{{ route('cart.index') }}" class="crud-button secondary" style="font-size:0.75rem; text-decoration:none;">
                    🛒 Panier ({{ session('cart') ? count(session('cart')) : 0 }})
                </a>
            </div>
        </div>
    </x-slot>

    <div class="marketplace-page">
        <div class="marketplace-inner">
            {{-- Filtres latéraux --}}
            <aside class="catalog-sidebar">
                <h3>Catégories</h3>
                <a class="catalog-filter {{ !request('category_id') ? 'active' : '' }}" href="{{ route('marketplace', array_merge(request()->except('category_id', 'page'))) }}">
                    ◉ Toutes les catégories
                </a>
                @foreach($categories as $category)
                    <a class="catalog-filter {{ request('category_id') == $category->id ? 'active' : '' }}" href="{{ route('marketplace', array_merge(request()->except('page'), ['category_id' => $category->id])) }}">
                        ○ {{ $category->name }}
                    </a>
                @endforeach

                <form method="GET" action="{{ route('marketplace') }}" id="marketFilterForm">
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    @if(request('category_id'))
                        <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                    @endif

                    <h3 class="filter-title">Province</h3>
                    <select class="catalog-select" name="province" onchange="document.getElementById('marketFilterForm').submit()">
                        <option value="">Toutes les provinces</option>
                        @foreach(['Bubanza', 'Bujumbura Mairie', 'Bujumbura Rural', 'Bururi', 'Cankuzo', 'Cibitoke', 'Gitega', 'Karusi', 'Kayanza', 'Kirundo', 'Makamba', 'Muramvya', 'Muyinga', 'Mwaro', 'Ngozi', 'Rumonge', 'Rutana', 'Ruyigi'] as $prov)
                            <option value="{{ $prov }}" {{ request('province') === $prov ? 'selected' : '' }}>{{ $prov }}</option>
                        @endforeach
                    </select>

                    <h3 class="filter-title">Trier par</h3>
                    <select class="catalog-select" name="sort" onchange="document.getElementById('marketFilterForm').submit()">
                        <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Plus récents</option>
                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Prix croissant</option>
                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Prix décroissant</option>
                    </select>
                </form>

                <a class="reset-filter" href="{{ route('marketplace') }}">Réinitialiser</a>
            </aside>

            {{-- Contenu Catalogue --}}
            <section class="catalog-content">
                <div class="catalog-heading">
                    <div>
                        <h1>Tous les produits</h1>
                        <p>{{ $products->total() }} produit(s) trouvé(s)</p>
                    </div>
                    <span class="catalog-count">Disponibles maintenant</span>
                </div>

                <div class="product-grid">
                    @forelse($products as $product)
                        <a class="product-tile" href="{{ route('products.show', $product) }}">
                            <div class="product-image product-color-{{ $loop->index % 6 }}">
                                @if($product->images->first())
                                    <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" style="width:100%; height:100%; object-fit:cover;">
                                @else
                                    <span>{{ strtoupper(substr($product->name, 0, 1)) }}</span>
                                @endif
                                <button class="favorite-dot" type="button" aria-label="Ajouter aux favoris" onclick="event.preventDefault();">♡</button>
                            </div>
                            <div class="product-tile-body">
                                <span class="product-category">{{ $product->category?->name ?? 'Agriculture' }}</span>
                                <h3>{{ $product->name }}</h3>
                                <strong>{{ number_format($product->price_per_unit, 0, ',', ' ') }} {{ $product->currency }} / {{ $product->unit }}</strong>
                                <p>{{ $product->province ?? 'Burundi' }} <span>★ 4.8</span></p>
                            </div>
                        </a>
                    @empty
                        <div class="empty-state" style="grid-column: 1 / -1; padding: 3rem 1rem; text-align: center;">
                            <strong>Aucun produit disponible</strong>
                            <p>Aucun produit ne correspond à vos critères de recherche.</p>
                            <a class="crud-button primary mt-3" href="{{ route('marketplace') }}" style="display:inline-block;">Voir tout le catalogue</a>
                        </div>
                    @endforelse
                </div>

                <div class="mt-6">
                    {{ $products->links() }}
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
