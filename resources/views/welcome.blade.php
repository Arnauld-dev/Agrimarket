<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgriMarket Burundi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="market-home">
    <header class="home-header">
        <a class="nav-brand" href="/"><span class="nav-brand-mark">+</span><span><strong>AgriMarket</strong><small>BURUNDI</small></span></a>
        <nav><a href="#marche">Le marché</a><a href="#comment">Comment ça marche</a><a href="#reseau">Notre réseau</a></nav>
        <div class="home-auth">@auth<a href="{{ route('dashboard') }}">Tableau de bord</a>@else<a href="{{ route('login') }}">Se connecter</a><a class="home-button" href="{{ route('register') }}">Créer un compte</a>@endauth</div>
    </header>
    <main>
        <section class="home-hero" id="marche"><div><p class="home-kicker">LA PLACE DE MARCHÉ DU BURUNDI</p><h1>Chaque récolte<br><em>trouve sa voie.</em></h1><p>Connectez producteurs, acheteurs et transporteurs pour donner plus de valeur à chaque production agricole.</p><a class="home-button dark" href="{{ route('register') }}">Rejoindre AgriMarket <span>↗</span></a></div><div class="home-landscape"><div class="home-sun"></div><div class="home-hill"></div><div class="home-hill second"></div><div class="home-note"><strong>2 480</strong><span>acteurs connectés</span></div></div></section>
        <section class="home-market" id="reseau"><p class="home-kicker">UN RÉSEAU QUI AVANCE</p><h2>Du champ au marché,<br>du marché à la prospérité.</h2><div class="home-cards"><article><span>01</span><h3>Publier</h3><p>Présentez vos produits, vos besoins ou vos capacités de transport.</p></article><article><span>02</span><h3>Connecter</h3><p>Trouvez des partenaires fiables dans les 18 provinces.</p></article><article><span>03</span><h3>Grandir</h3><p>Créez des échanges durables et ouvrez de nouveaux marchés.</p></article></div></section>
        <section class="home-cta" id="comment"><div><p class="home-kicker">PRÊT À COMMENCER ?</p><h2>Votre prochaine opportunité est peut-être déjà ici.</h2></div><a class="home-button" href="{{ route('register') }}">Créer mon compte <span>→</span></a></section>
    </main>
    <footer><span>© 2026 AgriMarket Burundi</span><span>Une production locale, une ambition régionale.</span></footer>
</body>
</html>
