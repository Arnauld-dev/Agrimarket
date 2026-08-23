<x-app-layout>
    <x-slot name="header">
        <div class="crud-header">
            <div>
                <p class="dashboard-kicker">ESPACE TRANSPORTEUR</p>
                <h2>Ajouter un véhicule</h2>
            </div>
        </div>
    </x-slot>

    <div class="crud-page">
        <div class="crud-panel">
            <form method="POST" action="{{ route('transporter.vehicles.store') }}">
                @include('transporter.vehicles._form', ['vehicle' => new \App\Models\TransportVehicule()])
            </form>
        </div>
    </div>
</x-app-layout>
