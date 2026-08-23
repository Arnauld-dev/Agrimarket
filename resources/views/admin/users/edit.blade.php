<x-app-layout>
    <x-slot name="header">
        <div class="crud-header">
            <div>
                <p class="dashboard-kicker">ADMINISTRATION</p>
                <h2>Modifier {{ $user->name }}</h2>
            </div>
        </div>
    </x-slot>

    <div class="crud-page">
        <div class="crud-panel">
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @include('admin.users._form')
            </form>
        </div>
    </div>
</x-app-layout>
