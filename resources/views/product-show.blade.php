<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-green-950 leading-tight">Détail du produit</h2>
    </x-slot>

    <div class="product-detail-page">
        <div class="product-detail-wrap">

            {{-- Fil d'Ariane --}}
            <div class="product-breadcrumb">
                <a href="{{ route('marketplace') }}">Accueil</a>
                <span>/</span>
                <a href="{{ route('marketplace', ['category_id' => $product->category_id]) }}">{{ $product->category?->name ?? 'Produits' }}</a>
                <span>/</span>
                <strong>{{ $product->name }}</strong>
            </div>

            {{-- Carte principale --}}
            <div class="product-detail-card">

                {{-- Colonne gauche : Galerie d'images --}}
                <div class="detail-gallery">
                    <div class="detail-main-image" id="mainImageContainer">
                        @if($product->images->first())
                            <img id="mainImage" src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}">
                        @else
                            <span>{{ strtoupper(substr($product->name, 0, 1)) }}</span>
                        @endif
                    </div>

                    {{-- Thumbnails --}}
                    @if($product->images->count() > 0)
                        <p class="detail-thumbs-label">Images</p>
                        <div class="detail-thumbs">
                            @foreach($product->images->take(5) as $idx => $image)
                                <img
                                    src="{{ asset('storage/' . $image->image_path) }}"
                                    alt="Image {{ $idx + 1 }} de {{ $product->name }}"
                                    class="{{ $idx === 0 ? 'active' : '' }}"
                                    onclick="document.getElementById('mainImage').src=this.src; document.querySelectorAll('.detail-thumbs img').forEach(t=>t.classList.remove('active')); this.classList.add('active');"
                                >
                            @endforeach
                        </div>
                    @else
                        <p class="detail-thumbs-label">Images</p>
                        <div class="detail-thumbs">
                            <div class="detail-thumb active">{{ strtoupper(substr($product->name, 0, 1)) }}</div>
                            <div class="detail-thumb">+</div>
                            <div class="detail-thumb">+</div>
                        </div>
                    @endif
                </div>

                {{-- Colonne droite : Informations produit --}}
                <div class="detail-info">

                    {{-- Nom du produit --}}
                    <h1>{{ $product->name }}</h1>

                    {{-- Producteur, Province, Commune --}}
                    <dl class="detail-meta-list">
                        <div>
                            <dt>Producteur :</dt>
                            <dd><strong>{{ $product->producer?->user?->name ?? 'Producteur AgriMarket' }}</strong></dd>
                        </div>
                        <div>
                            <dt>Province :</dt>
                            <dd>{{ $product->province ?? 'Non precisee' }}</dd>
                        </div>
                        <div>
                            <dt>Commune :</dt>
                            <dd>{{ $product->commune ?? 'Non precisee' }}</dd>
                        </div>
                    </dl>

                    {{-- Etoiles et avis --}}
                    <div class="detail-rating">
                        @php
                            $avgRating = $product->reviews->avg('rating') ?? 0;
                            $reviewCount = $product->reviews->count();
                        @endphp
                        @for($i = 1; $i <= 5; $i++)
                            <span class="{{ $i <= round($avgRating) ? 'star-filled' : 'star-empty' }}">&#9733;</span>
                        @endfor
                        <small>{{ number_format($avgRating, 1) }} ({{ $reviewCount }} avis)</small>
                    </div>

                    {{-- Prix --}}
                    <div class="detail-price">
                        {{ number_format($product->price_per_unit, 0, ',', ',') }} {{ $product->currency }}
                        <small>/ {{ $product->unit }}</small>
                    </div>

                    {{-- Quantite disponible et minimale --}}
                    <dl class="detail-facts">
                        <div>
                            <dt>Quantite disponible</dt>
                            <dd>{{ number_format($product->quantity_available, 0, ',', ' ') }} {{ $product->unit }}</dd>
                        </div>
                        <div>
                            <dt>Quantite minimale</dt>
                            <dd>{{ number_format($product->minimum_order_quantity, 0, ',', ' ') }} {{ $product->unit }}</dd>
                        </div>
                    </dl>

                    {{-- Description --}}
                    <div class="detail-description">
                        <h3>Description</h3>
                        <p>{{ $product->description ?? 'Produit agricole de qualite, cultive naturellement par un producteur du reseau AgriMarket.' }}</p>
                    </div>

                    {{-- Quantite + Ajouter au panier --}}
                    <form method="POST" action="{{ route('cart.store', $product) }}">
                        @csrf
                        <div class="quantity-control">
                            <span>Quantite ({{ $product->unit }})</span>
                            <div>
                                <button type="button" onclick="let v=document.getElementById('qtyInput');v.value=Math.max({{ $product->minimum_order_quantity ?? 1 }},parseInt(v.value)-1)">-</button>
                                <input type="number" id="qtyInput" name="quantity" value="{{ $product->minimum_order_quantity ?? 1 }}" min="{{ $product->minimum_order_quantity ?? 1 }}" max="{{ $product->quantity_available }}" class="qty-input">
                                <button type="button" onclick="let v=document.getElementById('qtyInput');v.value=Math.min({{ $product->quantity_available }},parseInt(v.value)+1)">+</button>
                            </div>
                        </div>
                        <button class="detail-cart-button" type="submit">Ajouter au panier</button>
                    </form>

                    {{-- Actions secondaires --}}
                    <div class="detail-secondary-actions">
                        <button type="button">Contacter le producteur</button>
                        <button type="button">Ajouter aux favoris</button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
