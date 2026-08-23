<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="auth-page {{ request()->routeIs('login') ? 'login-page' : 'register-page' }}">
        <div class="auth-shell">
            <a class="auth-brand" href="/" aria-label="Retour à l'accueil">
                <span class="auth-brand-mark">+</span>
                <span><strong>AgriMarket</strong><small>BURUNDI</small></span>
            </a>
            <div class="auth-panel">
                {{ $slot }}
            </div>
            <p class="auth-footnote">De la production au marché, du marché à la prospérité.</p>
        </div>
    </body>
</html>
