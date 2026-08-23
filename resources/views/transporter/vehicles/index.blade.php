<x-app-layout>
    <x-slot name="header">
        <div class="crud-header">
            <div>
                <p class="dashboard-kicker">ESPACE TRANSPORTEUR</p>
                <h2>Mes véhicules</h2>
            </div>
            <a class="crud-button primary" href="{{ route('transporter.vehicles.create') }}">+ Ajouter un véhicule</a>
        </div>
    </x-slot>

    <div class="crud-page" x-data="{ deleteId: null }">
        @if(session('success'))
            <div class="crud-alert">{{ session('success') }}</div>
        @endif

        <div class="crud-toolbar">
            <form method="GET" action="{{ route('transporter.vehicles.index') }}">
                <input name="search" value="{{ request('search') }}" placeholder="Rechercher par immatriculation, marque, modèle..." aria-label="Rechercher un véhicule">
                <button class="crud-button secondary" type="submit">Rechercher</button>
            </form>
        </div>

        @if($vehicles->isEmpty())
            <div class="crud-empty">
                <strong>Aucun véhicule enregistré.</strong>
                <p>Ajoutez votre premier moyen de transport pour recevoir des demandes de livraison.</p>
                <a class="crud-button primary" href="{{ route('transporter.vehicles.create') }}">+ Ajouter un véhicule</a>
            </div>
        @else
            <div class="crud-table-wrap">
                <table class="crud-table">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Immatriculation</th>
                            <th>Capacité</th>
                            <th>Marque & Modèle</th>
                            <th>Année</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vehicles as $vehicle)
                            <tr>
                                <td><strong>{{ $vehicle->vehicle_type }}</strong></td>
                                <td><span class="font-mono bg-gray-100 px-2 py-0.5 rounded text-gray-800 font-semibold">{{ $vehicle->registration_number }}</span></td>
                                <td>{{ number_format($vehicle->capacity, 2, ',', ' ') }} {{ $vehicle->capacity_unit }}</td>
                                <td>{{ implode(' ', array_filter([$vehicle->brand, $vehicle->model])) ?: 'Non précisé' }}</td>
                                <td>{{ $vehicle->year ?: '-' }}</td>
                                <td>
                                    <span class="crud-status {{ $vehicle->status === 'active' ? 'available' : 'unavailable' }}">
                                        {{ $vehicle->status === 'active' ? 'Actif' : 'Inactif' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="crud-actions">
                                        <a class="crud-action-link" href="{{ route('transporter.vehicles.show', $vehicle) }}">Voir</a>
                                        <a class="crud-action-link edit" href="{{ route('transporter.vehicles.edit', $vehicle) }}">Modifier</a>
                                        <button class="crud-action-btn delete" type="button" @click="deleteId = {{ $vehicle->id }}">Supprimer</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $vehicles->links() }}
            </div>
        @endif

        <div class="crud-modal-backdrop" x-show="deleteId" x-cloak>
            <div class="crud-modal" role="dialog" aria-modal="true">
                <h3>Supprimer le véhicule ?</h3>
                <p>Cette action est irréversible. Êtes-vous sûr de vouloir supprimer ce véhicule ?</p>
                <form method="POST" x-bind:action="'/transporter/vehicles/' + deleteId">
                    @csrf
                    @method('DELETE')
                    <div class="crud-form-actions">
                        <button class="crud-button secondary" type="button" @click="deleteId = null">Annuler</button>
                        <button class="crud-button danger" type="submit">Supprimer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
