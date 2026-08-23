<x-guest-layout>
    <div class="login-brand"><span class="login-brand-mark">+</span><strong>AgriMarket</strong><small>BURUNDI</small></div>
    <div class="auth-intro"><p class="auth-kicker">BIENVENUE !</p><h1>Bienvenue !</h1><p>Connectez-vous à votre compte</p></div>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="login-field">
            <span class="field-icon">▣</span>
            <x-input-label for="email" value="Adresse e-mail" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" placeholder="exemple@email.com" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4 login-field">
            <span class="field-icon">♙</span>
            <x-input-label for="password" value="Mot de passe" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            placeholder="Votre mot de passe"
                            required autocomplete="current-password" />
            <button class="password-toggle" type="button" data-password-toggle="password" aria-label="Afficher le mot de passe">Voir</button>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4 login-options">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">Se souvenir de moi</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">Mot de passe oublié ?</a>
            @endif
        </div>

        <div class="login-actions flex items-center justify-end mt-4">
            <x-primary-button class="ms-3 login-submit">
                Se connecter
            </x-primary-button>
        </div>
    </form>
    <p class="login-register">Pas encore de compte ? <a href="{{ route('register') }}">Créer un compte</a></p>
    <a class="auth-home-link login-home-link" href="{{ url('/') }}">&larr; Retour à l’accueil</a>
</x-guest-layout>
