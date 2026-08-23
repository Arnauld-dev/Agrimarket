<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgriMarket Burundi - De la production au marché, simplement</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="landing-body">

    {{-- NAVBAR HEADER --}}
    <header class="landing-header">
        <div class="landing-container">
            <div class="landing-header-inner">
                {{-- Logo --}}
                <a class="landing-brand" href="{{ url('/') }}">
                    <div class="landing-brand-logo">
                        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                        </svg>
                    </div>
                    <div class="landing-brand-text">
                        <strong>AgriMarket</strong>
                        <small>BURUNDI</small>
                    </div>
                </a>

                {{-- Navigation Links --}}
                <nav class="landing-nav">
                    <a href="{{ url('/') }}" class="active">Accueil</a>
                    <a href="{{ route('marketplace') }}">Marché</a>
                    <a href="#comment-ca-marche">Comment ça marche ?</a>
                    <a href="#a-propos">À propos</a>
                    <a href="#contact">Contact</a>
                </nav>

                {{-- Actions --}}
                <div class="landing-actions">
                    <a class="landing-cart-btn" href="{{ auth()->check() ? route('cart.index') : route('login') }}" title="Panier">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="8" cy="21" r="1"/>
                            <circle cx="19" cy="21" r="1"/>
                            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                        </svg>
                        <span class="landing-cart-badge">{{ $cartCount ?? 0 }}</span>
                    </a>

                    @auth
                        <a class="landing-btn-login" href="{{ route('dashboard') }}">Mon compte</a>
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="landing-btn-register" style="cursor:pointer;">Déconnexion</button>
                        </form>
                    @else
                        <a class="landing-btn-login" href="{{ route('login') }}">Se connecter</a>
                        <a class="landing-btn-register" href="{{ route('register') }}">Créer un compte</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    {{-- HERO SECTION --}}
    <section class="landing-hero">
        <div class="landing-container" style="width:100%;">
            <div class="landing-hero-content">
                <h1 class="landing-hero-title">
                    De la production au marché,<br>
                    <span class="landing-hero-highlight">simplement.</span>
                </h1>
                <p class="landing-hero-desc">
                    AgriMarket Burundi connecte les producteurs agricoles aux acheteurs et facilite la commercialisation, le transport et la livraison des produits agricoles.
                </p>

                <div class="landing-hero-buttons">
                    <a class="landing-hero-btn-primary" href="{{ route('marketplace') }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/>
                            <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/>
                            <path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/>
                            <path d="M2 7h20"/>
                        </svg>
                        Explorer le marché
                    </a>
                    <a class="landing-hero-btn-secondary" href="{{ route('register') }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                        </svg>
                        Vendre mes produits
                    </a>
                </div>

                <div class="landing-hero-badges">
                    <div class="landing-hero-badge-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                        <span>Produits locaux</span>
                    </div>
                    <div class="landing-hero-badge-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                        <span>Prix transparents</span>
                    </div>
                    <div class="landing-hero-badge-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                        <span>Livraison fiable</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FLOATING SEARCH BAR --}}
    <div class="landing-container">
        <div class="landing-search-wrap">
            <form class="landing-search-card" method="GET" action="{{ route('marketplace') }}">
                <div class="landing-search-select-wrap">
                    <select class="landing-search-select" name="category_id">
                        <option value="">Toutes les catégories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="landing-search-input-wrap">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.3-4.3"/>
                    </svg>
                    <input class="landing-search-input" name="search" placeholder="Rechercher un produit (Maïs, Haricots, Pommes de terre...)">
                </div>
                <button class="landing-search-btn" type="submit">Rechercher</button>
            </form>
        </div>
    </div>

    {{-- EXPLORER PAR CATÉGORIES --}}
    <section class="landing-categories-section">
        <div class="landing-container">
            <h2 class="landing-section-title">Explorer par catégories</h2>

            <div class="landing-categories-grid">
                @php
                    $staticCategories = [
                        ['name' => 'Céréales', 'count' => '120+ produits', 'img' => 'https://images.unsplash.com/photo-1551754655-cd27e38d2076?auto=format&fit=crop&w=150&q=80'],
                        ['name' => 'Légumineuses', 'count' => '85+ produits', 'img' => 'https://images.unsplash.com/photo-1588615419957-bf66d53c6b49?auto=format&fit=crop&w=150&q=80'],
                        ['name' => 'Fruits', 'count' => '64+ produits', 'img' => 'https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?auto=format&fit=crop&w=150&q=80'],
                        ['name' => 'Légumes', 'count' => '90+ produits', 'img' => 'https://images.unsplash.com/photo-1592924357228-91a4daadcfea?auto=format&fit=crop&w=150&q=80'],
                        ['name' => 'Tubercules', 'count' => '70+ produits', 'img' => 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?auto=format&fit=crop&w=150&q=80'],
                        ['name' => 'Café', 'count' => '40+ produits', 'img' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=150&q=80'],
                        ['name' => 'Thé', 'count' => '25+ produits', 'img' => 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=150&q=80'],
                    ];
                @endphp

                @foreach($staticCategories as $cat)
                    <a class="landing-category-card" href="{{ route('marketplace') }}">
                        <img class="landing-category-img" src="{{ $cat['img'] }}" alt="{{ $cat['name'] }}">
                        <div class="landing-category-info">
                            <strong>{{ $cat['name'] }}</strong>
                            <small>{{ $cat['count'] }}</small>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- PRODUITS POPULAIRES --}}
    <section class="landing-products-section">
        <div class="landing-container">
            <div class="landing-section-header-row">
                <h2>Produits populaires</h2>
                <a class="landing-see-all" href="{{ route('marketplace') }}">
                    Voir tous les produits
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"/>
                        <path d="m12 5 7 7-7 7"/>
                    </svg>
                </a>
            </div>

            <div class="landing-products-grid">
                @php
                    $mockProducts = [
                        [
                            'name' => 'Maïs',
                            'origin' => 'Gitega',
                            'price' => '1,200',
                            'unit' => 'kg',
                            'rating' => '4.8',
                            'reviews' => '120',
                            'img' => 'https://images.unsplash.com/photo-1551754655-cd27e38d2076?auto=format&fit=crop&w=400&q=80'
                        ],
                        [
                            'name' => 'Haricots rouges',
                            'origin' => 'Ngozi',
                            'price' => '3,500',
                            'unit' => 'kg',
                            'rating' => '4.9',
                            'reviews' => '98',
                            'img' => 'https://images.unsplash.com/photo-1588615419957-bf66d53c6b49?auto=format&fit=crop&w=400&q=80'
                        ],
                        [
                            'name' => 'Pommes de terre',
                            'origin' => 'Kayanza',
                            'price' => '1,000',
                            'unit' => 'kg',
                            'rating' => '4.7',
                            'reviews' => '76',
                            'img' => 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?auto=format&fit=crop&w=400&q=80'
                        ],
                        [
                            'name' => 'Bananes',
                            'origin' => 'Bubanza',
                            'price' => '2,000',
                            'unit' => 'kg',
                            'rating' => '4.6',
                            'reviews' => '64',
                            'img' => 'https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?auto=format&fit=crop&w=400&q=80'
                        ],
                        [
                            'name' => 'Tomates',
                            'origin' => 'Mwaro',
                            'price' => '2,500',
                            'unit' => 'kg',
                            'rating' => '4.8',
                            'reviews' => '82',
                            'img' => 'https://images.unsplash.com/photo-1592924357228-91a4daadcfea?auto=format&fit=crop&w=400&q=80'
                        ],
                        [
                            'name' => 'Avocats',
                            'origin' => 'Bujumbura',
                            'price' => '2,000',
                            'unit' => 'kg',
                            'rating' => '4.9',
                            'reviews' => '55',
                            'img' => 'https://images.unsplash.com/photo-1523049673857-eb18f1d7b578?auto=format&fit=crop&w=400&q=80'
                        ],
                    ];
                @endphp

                @if($popularProducts->count() >= 4)
                    @foreach($popularProducts as $prod)
                        <div class="landing-product-card">
                            <div class="landing-product-img-wrap">
                                @if($prod->images->first())
                                    <img class="landing-product-img" src="{{ asset('storage/' . $prod->images->first()->image_path) }}" alt="{{ $prod->name }}">
                                @else
                                    <img class="landing-product-img" src="https://images.unsplash.com/photo-1551754655-cd27e38d2076?auto=format&fit=crop&w=400&q=80" alt="{{ $prod->name }}">
                                @endif
                            </div>
                            <div class="landing-product-body">
                                <a class="landing-product-title" href="{{ route('products.show', $prod) }}">{{ $prod->name }}</a>
                                <div class="landing-product-origin">{{ $prod->province ?: 'Burundi' }}</div>
                                <div class="landing-product-price">
                                    {{ number_format($prod->price_per_unit, 0, ',', ' ') }} {{ $prod->currency }} <small>/ {{ $prod->unit }}</small>
                                </div>
                                <div class="landing-product-footer">
                                    <div class="landing-product-rating">
                                        ★ <span>4.8</span> <small>(12)</small>
                                    </div>
                                    <a class="landing-add-cart-btn" href="{{ route('products.show', $prod) }}" title="Ajouter au panier">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="8" cy="21" r="1"/>
                                            <circle cx="19" cy="21" r="1"/>
                                            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    @foreach($mockProducts as $p)
                        <div class="landing-product-card">
                            <div class="landing-product-img-wrap">
                                <img class="landing-product-img" src="{{ $p['img'] }}" alt="{{ $p['name'] }}">
                            </div>
                            <div class="landing-product-body">
                                <a class="landing-product-title" href="{{ route('marketplace') }}">{{ $p['name'] }}</a>
                                <div class="landing-product-origin">{{ $p['origin'] }}</div>
                                <div class="landing-product-price">
                                    {{ $p['price'] }} FBU <small>/ {{ $p['unit'] }}</small>
                                </div>
                                <div class="landing-product-footer">
                                    <div class="landing-product-rating">
                                        ★ <span>{{ $p['rating'] }}</span> <small>({{ $p['reviews'] }})</small>
                                    </div>
                                    <a class="landing-add-cart-btn" href="{{ route('marketplace') }}" title="Ajouter au panier">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="8" cy="21" r="1"/>
                                            <circle cx="19" cy="21" r="1"/>
                                            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    {{-- COMMENT ÇA MARCHE ? --}}
    <section class="landing-how-section" id="comment-ca-marche">
        <div class="landing-container">
            <h2 class="landing-section-title">Comment ça marche ?</h2>

            <div class="landing-how-steps">
                {{-- Step 1 : Producteur --}}
                <div class="landing-step-card">
                    <div class="landing-step-badge">1</div>
                    <img class="landing-step-icon" src="https://cdn-icons-png.flaticon.com/512/3063/3063823.png" alt="Producteur">
                    <div class="landing-step-content">
                        <strong>Producteur</strong>
                        <p>Le producteur publie ses produits avec prix et disponibilité.</p>
                    </div>
                </div>

                <div class="landing-step-arrow">→</div>

                {{-- Step 2 : Acheteur --}}
                <div class="landing-step-card">
                    <div class="landing-step-badge">2</div>
                    <img class="landing-step-icon" src="https://cdn-icons-png.flaticon.com/512/3081/3081840.png" alt="Acheteur">
                    <div class="landing-step-content">
                        <strong>Acheteur</strong>
                        <p>L'acheteur parcourt les produits, commande et paie en ligne.</p>
                    </div>
                </div>

                <div class="landing-step-arrow">→</div>

                {{-- Step 3 : Transporteur --}}
                <div class="landing-step-card">
                    <div class="landing-step-badge">3</div>
                    <img class="landing-step-icon" src="https://cdn-icons-png.flaticon.com/512/2830/2830305.png" alt="Transporteur">
                    <div class="landing-step-content">
                        <strong>Transporteur</strong>
                        <p>Le transporteur livre les produits au lieu convenu.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- STATS BAR --}}
    <section class="landing-stats-bar">
        <div class="landing-container">
            <div class="landing-stats-grid">
                <div class="landing-stat-item">
                    <div class="landing-stat-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <div class="landing-stat-info">
                        <strong>1,250+</strong>
                        <small>Utilisateurs</small>
                    </div>
                </div>

                <div class="landing-stat-item">
                    <div class="landing-stat-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </div>
                    <div class="landing-stat-info">
                        <strong>480+</strong>
                        <small>Producteurs</small>
                    </div>
                </div>

                <div class="landing-stat-item">
                    <div class="landing-stat-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                            <path d="M3 6h18"/>
                            <path d="M16 10a4 4 0 0 1-8 0"/>
                        </svg>
                    </div>
                    <div class="landing-stat-info">
                        <strong>850+</strong>
                        <small>Produits</small>
                    </div>
                </div>

                <div class="landing-stat-item">
                    <div class="landing-stat-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                            <rect x="8" y="2" width="8" height="4" rx="1" ry="1"/>
                        </svg>
                    </div>
                    <div class="landing-stat-info">
                        <strong>2,400+</strong>
                        <small>Commandes</small>
                    </div>
                </div>

                <div class="landing-stat-item">
                    <div class="landing-stat-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3v18h18"/>
                            <path d="m19 9-5 5-4-4-3 3"/>
                        </svg>
                    </div>
                    <div class="landing-stat-info">
                        <strong>185M+ FBU</strong>
                        <small>Volume des ventes</small>
                    </div>
                </div>

                <div class="landing-stat-item">
                    <div class="landing-stat-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/>
                            <path d="M15 18H9"/>
                            <path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.62l-3.23-4.04A1 1 0 0 0 18 8.35V18Z"/>
                            <circle cx="7" cy="18" r="2"/>
                            <circle cx="17" cy="18" r="2"/>
                        </svg>
                    </div>
                    <div class="landing-stat-info">
                        <strong>1,980+</strong>
                        <small>Livraisons effectuées</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA BANNER --}}
    <div class="landing-container">
        <div class="landing-cta-banner">
            <div class="landing-cta-text">
                <h3>Rejoignez la plus grande communauté agricole du Burundi</h3>
                <p>Vendez, achetez et développez votre activité agricole dès aujourd'hui.</p>
            </div>
            <div class="landing-cta-actions">
                <a class="landing-cta-btn-white" href="{{ route('register') }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                    Créer un compte
                </a>
                <a class="landing-cta-btn-dark" href="{{ route('marketplace') }}">
                    Explorer le marché
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"/>
                        <path d="m12 5 7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    {{-- FOOTER --}}
    <footer class="landing-footer" id="contact">
        <div class="landing-container">
            <div class="landing-footer-grid">
                {{-- Col 1 : Brand & Socials --}}
                <div class="landing-footer-brand">
                    <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.4rem;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#84cc16" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                        </svg>
                        <strong>AgriMarket</strong>
                    </div>
                    <small>BURUNDI</small>
                    <p>La plateforme qui connecte les producteurs agricoles aux marchés du Burundi.</p>
                    <div class="landing-footer-socials">
                        <a class="landing-footer-social-link" href="#" aria-label="Facebook">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                        </a>
                        <a class="landing-footer-social-link" href="#" aria-label="WhatsApp">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        </a>
                        <a class="landing-footer-social-link" href="#" aria-label="YouTube">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/></svg>
                        </a>
                        <a class="landing-footer-social-link" href="#" aria-label="LinkedIn">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
                        </a>
                    </div>
                </div>

                {{-- Col 2 : Plateforme --}}
                <div class="landing-footer-col">
                    <h4>Plateforme</h4>
                    <ul>
                        <li><a href="{{ url('/') }}">Accueil</a></li>
                        <li><a href="{{ route('marketplace') }}">Marché</a></li>
                        <li><a href="#comment-ca-marche">Comment ça marche ?</a></li>
                        <li><a href="{{ route('register') }}">Devenir vendeur</a></li>
                    </ul>
                </div>

                {{-- Col 3 : Entreprise --}}
                <div class="landing-footer-col" id="a-propos">
                    <h4>Entreprise</h4>
                    <ul>
                        <li><a href="#">À propos</a></li>
                        <li><a href="#">Partenaires</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Carrières</a></li>
                    </ul>
                </div>

                {{-- Col 4 : Support --}}
                <div class="landing-footer-col">
                    <h4>Support</h4>
                    <ul>
                        <li><a href="#">Centre d'aide</a></li>
                        <li><a href="#contact">Contact</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Conditions d'utilisation</a></li>
                    </ul>
                </div>

                {{-- Col 5 : Suivez-nous --}}
                <div class="landing-footer-col">
                    <h4>Suivez-nous</h4>
                    <ul>
                        <li><a href="#">Facebook</a></li>
                        <li><a href="#">WhatsApp</a></li>
                        <li><a href="#">YouTube</a></li>
                        <li><a href="#">Instagram</a></li>
                    </ul>
                </div>

                {{-- Col 6 : Contact --}}
                <div class="landing-footer-col">
                    <h4>Contact</h4>
                    <div class="landing-footer-contact-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                        </svg>
                        <span>+257 79 123 456</span>
                    </div>
                    <div class="landing-footer-contact-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="20" height="16" x="2" y="4" rx="2"/>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                        </svg>
                        <span>contact@agrimarket.bi</span>
                    </div>
                    <div class="landing-footer-contact-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <span>Bujumbura, Burundi</span>
                    </div>
                </div>
            </div>

            {{-- Footer Bottom --}}
            <div class="landing-footer-bottom">
                <div>© 2026 AgriMarket Burundi. Tous droits réservés.</div>
                <div>
                    <a href="#">Mentions légales</a>
                    <a href="#">Politique de confidentialité</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
