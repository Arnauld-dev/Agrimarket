<x-app-layout>
    <x-slot name="header">
        <div class="crud-header">
            <div>
                <p class="dashboard-kicker">ESPACE TRANSPORTEUR</p>
                <h2>Modifier {{ $vehicle->registration_number }}</h2>
            </div>
        </div>
    </x-slot>

    <div class="crud-page">
        <div class="crud-panel">
            <form method="POST" action="{{ route('transporter.vehicles.update', $vehicle) }}">
                @include('transporter.vehicles._form')
            </form>
        </div>
    </div>
</x-app-layout>
