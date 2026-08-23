<x-guest-layout>
    <div class="register-heading"><p class="auth-kicker">AGRIMARKET BURUNDI</p><h1>Créer un compte</h1><p>Rejoignez le réseau agricole burundais</p></div>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <fieldset class="role-picker"><legend>Je suis</legend><div class="role-options"><label><input type="radio" name="role" value="producer" @checked(old('role') === 'producer') required><span class="role-icon">♣</span><strong>Producteur</strong></label><label><input type="radio" name="role" value="buyer" @checked(old('role', 'buyer') === 'buyer')><span class="role-icon">▣</span><strong>Acheteur</strong></label><label><input type="radio" name="role" value="transporter" @checked(old('role') === 'transporter')><span class="role-icon">▤</span><strong>Transporteur</strong></label></div><x-input-error class="mt-2" :messages="$errors->get('role')" /></fieldset>

        <div class="register-field">
            <x-input-label for="name" value="Nom complet" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="register-field mt-4"><x-input-label for="phone" value="Téléphone" /><x-text-input id="phone" class="block mt-1 w-full" type="tel" name="phone" :value="old('phone')" placeholder="+257 79 123 456" required autocomplete="tel" /><x-input-error :messages="$errors->get('phone')" /></div>

        <!-- Email Address -->
        <div class="mt-4 register-field">
            <x-input-label for="email" value="Adresse e-mail" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4 register-field">
            <x-input-label for="password" value="Mot de passe" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4 register-field">
            <x-input-label for="password_confirmation" value="Confirmer le mot de passe" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <label class="terms-check mt-4"><input type="checkbox" required><span>J'accepte les conditions d'utilisation et la politique de confidentialité.</span></label>
        <div class="register-actions flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                Déjà inscrit ?
            </a>

            <x-primary-button class="ms-4 register-submit">
                Créer mon compte
            </x-primary-button>
        </div>
    </form>
    <a class="auth-home-link register-home-link" href="{{ url('/') }}">&larr; Retour à l’accueil</a>
</x-guest-layout>
