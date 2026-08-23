<x-app-layout>
    <x-slot name="header">
        <div class="crud-header">
            <div>
                <p class="dashboard-kicker">ADMINISTRATION</p>
                <h2>Ajouter un utilisateur</h2>
            </div>
        </div>
    </x-slot>

    <div class="crud-page">
        <div class="crud-panel">
            <form method="POST" action="{{ route('admin.users.store') }}">
                @include('admin.users._form', ['user' => new \App\Models\User()])
            </form>
        </div>
    </div>
</x-app-layout>
