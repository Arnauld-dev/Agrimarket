<x-app-layout>
    <x-slot name="header">
        <div class="crud-header">
            <div>
                <p class="dashboard-kicker">ESPACE PRODUCTEUR</p>
                <h2>Mes exploitations</h2>
            </div>
            <a class="crud-button primary" href="{{ route('producer.farms.create') }}">+ Ajouter une exploitation</a>
        </div>
    </x-slot>

    <div class="crud-page" x-data="{ deleteId: null }">
        @if(session('success'))
            <div class="crud-alert">{{ session('success') }}</div>
        @endif

        <div class="crud-toolbar">
            <form method="GET" action="{{ route('producer.farms.index') }}">
                <input name="search" value="{{ request('search') }}" placeholder="Rechercher par nom, province, commune..." aria-label="Rechercher une exploitation">
                <button class="crud-button secondary" type="submit">Rechercher</button>
            </form>
        </div>

        @if($farms->isEmpty())
            <div class="crud-empty">
                <strong>Aucune exploitation enregistree.</strong>
                <p>Ajoutez votre premiere exploitation agricole pour gerer vos parcelles.</p>
                <a class="crud-button primary" href="{{ route('producer.farms.create') }}">+ Ajouter une exploitation</a>
            </div>
        @else
            <div class="crud-table-wrap">
                <table class="crud-table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Province</th>
                            <th>Commune</th>
                            <th>Colline</th>
                            <th>Superficie</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($farms as $farm)
                            <tr>
                                <td><strong>{{ $farm->name }}</strong></td>
                                <td>{{ $farm->province ?: '-' }}</td>
                                <td>{{ $farm->commune ?: '-' }}</td>
                                <td>{{ $farm->colline ?: '-' }}</td>
                                <td>{{ $farm->area_hectares ? number_format($farm->area_hectares, 2, ',', ' ') . ' ha' : '-' }}</td>
                                <td>
                                    <div class="crud-actions">
                                        <a class="crud-action-link" href="{{ route('producer.farms.show', $farm) }}">Voir</a>
                                        <a class="crud-action-link edit" href="{{ route('producer.farms.edit', $farm) }}">Modifier</a>
                                        <button class="crud-action-btn delete" type="button" @click="deleteId = {{ $farm->id }}">Supprimer</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $farms->links() }}
            </div>
        @endif

        <div class="crud-modal-backdrop" x-show="deleteId" x-cloak>
            <div class="crud-modal" role="dialog" aria-modal="true">
                <h3>Supprimer l'exploitation ?</h3>
                <p>Cette action est irreversible. Les donnees de cette exploitation seront supprimees.</p>
                <form method="POST" x-bind:action="'/producer/farms/' + deleteId">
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
