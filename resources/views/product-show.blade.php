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
                        @if($product->producer?->user)
                        <a href="{{ route('messages.index', ['with' => $product->producer->user->id]) }}" style="text-decoration:none;">
                            <button type="button">Contacter le producteur</button>
                        </a>
                        @else
                        <button type="button" disabled>Contacter le producteur</button>
                        @endif
                    </div>
                </div>

            </div>

            {{-- Section avis --}}
            <section class="reviews-section" style="margin-top:2rem;">
                <h2 style="font-size:1.25rem;font-weight:700;margin-bottom:1rem;">Avis des acheteurs ({{ $product->reviews->count() }})</h2>

                @if(session('status'))
                    <div class="transport-success" style="margin-bottom:1rem;">{{ session('status') }}</div>
                @endif

                @forelse($product->reviews->sortByDesc('created_at') as $review)
                    <div class="review-card" style="background:var(--surface-card,#f8faf8);border-radius:0.75rem;padding:1rem 1.25rem;margin-bottom:0.75rem;border:1px solid var(--border,#e5e7eb);">
                        <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:0.5rem;">
                            <span class="avatar" style="width:2rem;height:2rem;border-radius:50%;background:var(--green-600,#059669);color:white;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:0.75rem;">{{ strtoupper(substr($review->reviewer?->name ?? 'A', 0, 1)) }}</span>
                            <strong style="font-size:0.9rem;">{{ $review->reviewer?->name ?? 'Acheteur' }}</strong>
                            <span style="margin-left:auto;font-size:0.75rem;color:var(--text-muted,#6b7280);">{{ $review->created_at?->diffForHumans() }}</span>
                        </div>
                        <div style="margin-bottom:0.4rem;">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="{{ $i <= $review->rating ? 'star-filled' : 'star-empty' }}">&#9733;</span>
                            @endfor
                        </div>
                        @if($review->comment)
                            <p style="margin:0;font-size:0.9rem;color:var(--text-secondary,#374151);">{{ $review->comment }}</p>
                        @endif
                    </div>
                @empty
                    <p style="color:var(--text-muted,#6b7280);font-size:0.9rem;">Aucun avis pour ce produit. Soyez le premier à donner votre avis !</p>
                @endforelse

                {{-- Formulaire d'avis pour les acheteurs --}}
                @if($buyerCanReview)
                <div class="review-form" style="margin-top:1.5rem;background:var(--surface-card,#f8faf8);border-radius:0.75rem;padding:1.25rem;border:1px solid var(--border,#e5e7eb);">
                    <h3 style="font-size:1rem;font-weight:600;margin-bottom:0.75rem;">Laisser un avis</h3>
                    <form method="POST" action="{{ route('products.reviews.store', $product) }}">
                        @csrf
                        <div style="margin-bottom:1rem;">
                            <label style="font-size:0.85rem;font-weight:500;display:block;margin-bottom:0.4rem;">Note</label>
                            <div class="star-selector" style="display:flex;gap:0.25rem;">
                                @for($i = 1; $i <= 5; $i++)
                                <label style="cursor:pointer;font-size:1.5rem;">
                                    <input type="radio" name="rating" value="{{ $i }}" required style="display:none;">
                                    <span class="star-selectable star-empty" data-star="{{ $i }}" onclick="document.querySelectorAll('.star-selectable').forEach((s,idx)=>{s.className=idx<{{ $i }}?'star-selectable star-filled':'star-selectable star-empty'})">&#9733;</span>
                                </label>
                                @endfor
                            </div>
                        </div>
                        <div style="margin-bottom:1rem;">
                            <label for="review_comment" style="font-size:0.85rem;font-weight:500;display:block;margin-bottom:0.4rem;">Commentaire (optionnel)</label>
                            <textarea id="review_comment" name="comment" rows="3" placeholder="Partagez votre expérience avec ce produit..." style="width:100%;border-radius:0.5rem;padding:0.6rem;border:1px solid var(--border,#d1d5db);font-size:0.85rem;resize:vertical;"></textarea>
                        </div>
                        <button type="submit" class="crud-button primary">Publier mon avis</button>
                    </form>
                </div>
                @endif
            </section>

        </div>
    </div>
</x-app-layout>
