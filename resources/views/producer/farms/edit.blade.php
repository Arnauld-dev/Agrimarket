<x-app-layout>
    <x-slot name="header">
        <div class="crud-header">
            <div>
                <p class="dashboard-kicker">ESPACE PRODUCTEUR</p>
                <h2>Modifier {{ $farm->name }}</h2>
            </div>
        </div>
    </x-slot>

    <div class="crud-page">
        <div class="crud-form-card">
            <form method="POST" action="{{ route('producer.farms.update', $farm) }}">
                @include('producer.farms._form')
            </form>
        </div>
    </div>
</x-app-layout>
