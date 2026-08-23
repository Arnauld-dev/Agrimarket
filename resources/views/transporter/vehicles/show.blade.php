<x-app-layout>
    <x-slot name="header">
        <div class="crud-header">
            <div>
                <p class="dashboard-kicker">ESPACE TRANSPORTEUR</p>
                <h2>{{ $vehicle->registration_number }}</h2>
            </div>
            <div class="crud-header-actions">
                <a class="crud-button secondary" href="{{ route('transporter.vehicles.edit', $vehicle) }}">Modifier</a>
                <button class="crud-button danger" type="button" x-data @click="$dispatch('open-delete-modal')">Supprimer</button>
            </div>
        </div>
    </x-slot>

    <div class="crud-page" x-data="{ deleteOpen: false }" @open-delete-modal.window="deleteOpen = true">
        @if(session('success'))
            <div class="crud-alert">{{ session('success') }}</div>
        @endif

        <div class="crud-panel">
            <span class="crud-status {{ $vehicle->status === 'active' ? 'available' : 'unavailable' }}">
                {{ $vehicle->status === 'active' ? 'Actif' : 'Inactif' }}
            </span>

            <h1 class="text-2xl font-bold text-gray-900 mt-3 mb-1">{{ $vehicle->vehicle_type }}</h1>
            <p class="font-mono text-base font-semibold text-gray-700 mb-6">{{ $vehicle->registration_number }}</p>

            <dl class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-200">
                <div>
                    <dt class="text-xs uppercase text-gray-500 font-semibold">Capacité de chargement</dt>
                    <dd class="text-base font-bold text-gray-800 mt-1">{{ number_format($vehicle->capacity, 2, ',', ' ') }} {{ $vehicle->capacity_unit }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-gray-500 font-semibold">Marque & Modèle</dt>
                    <dd class="text-base font-medium text-gray-800 mt-1">{{ implode(' ', array_filter([$vehicle->brand, $vehicle->model])) ?: 'Non précisé' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-gray-500 font-semibold">Année de fabrication</dt>
                    <dd class="text-base font-medium text-gray-800 mt-1">{{ $vehicle->year ?: 'Non précisée' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-gray-500 font-semibold">Date d'enregistrement</dt>
                    <dd class="text-base font-medium text-gray-800 mt-1">{{ $vehicle->created_at->format('d/m/Y H:i') }}</dd>
                </div>
            </dl>
        </div>

        <a class="crud-back" href="{{ route('transporter.vehicles.index') }}">Retour aux véhicules</a>

        <div class="crud-modal-backdrop" x-show="deleteOpen" x-cloak>
            <div class="crud-modal" role="dialog" aria-modal="true">
                <h3>Supprimer le véhicule ?</h3>
                <p>Cette action est irréversible. Êtes-vous sûr de vouloir supprimer ce véhicule ?</p>
                <form method="POST" action="{{ route('transporter.vehicles.destroy', $vehicle) }}">
                    @csrf
                    @method('DELETE')
                    <div class="crud-form-actions">
                        <button class="crud-button secondary" type="button" @click="deleteOpen = false">Annuler</button>
                        <button class="crud-button danger" type="submit">Supprimer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
