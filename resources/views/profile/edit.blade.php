<x-app-layout>
    <x-slot name="header">
            <h2 class="font-semibold text-xl text-green-950 leading-tight">
            Mon profil
        </h2>
    </x-slot>

    <div class="py-12 profile-page">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="profile-hero">
                <div class="profile-avatar-large">@if ($user->profile_photo_path)<img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="Photo de profil">@else{{ strtoupper(substr($user->name, 0, 1)) }}@endif</div>
                <div><p class="dashboard-kicker">ESPACE AGRIMARKET</p><h1>{{ $user->name }}</h1><p>{{ $user->email }}</p></div>
            </div>
            <div class="profile-panel p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="profile-panel p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="profile-panel p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
