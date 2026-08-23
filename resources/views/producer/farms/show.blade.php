<x-app-layout>
    <x-slot name="header">
        <div class="crud-header">
            <div>
                <p class="dashboard-kicker">ESPACE PRODUCTEUR</p>
                <h2>{{ $farm->name }}</h2>
            </div>
            <div class="crud-actions">
                <a class="crud-button secondary" href="{{ route('producer.farms.index') }}">← Retour à la liste</a>
                <a class="crud-button primary" href="{{ route('producer.farms.edit', $farm) }}">Modifier</a>
            </div>
        </div>
    </x-slot>

    <div class="crud-page" x-data="{ deleteModal: false }">
        @if(session('success'))
            <div class="crud-alert">{{ session('success') }}</div>
        @endif

        <div class="crud-card">
            <div class="crud-detail-grid">
                <div class="crud-detail-item">
                    <span class="crud-detail-label">Nom de l'exploitation</span>
                    <strong class="crud-detail-value">{{ $farm->name }}</strong>
                </div>

                <div class="crud-detail-item">
                    <span class="crud-detail-label">Superficie (hectares)</span>
                    <strong class="crud-detail-value">{{ $farm->area_hectares ? number_format($farm->area_hectares, 2, ',', ' ') . ' ha' : 'Non précisée' }}</strong>
                </div>

                <div class="crud-detail-item">
                    <span class="crud-detail-label">Province</span>
                    <span class="crud-detail-value">{{ $farm->province ?: 'Non précisée' }}</span>
                </div>

                <div class="crud-detail-item">
                    <span class="crud-detail-label">Commune</span>
                    <span class="crud-detail-value">{{ $farm->commune ?: 'Non précisée' }}</span>
                </div>

                <div class="crud-detail-item">
                    <span class="crud-detail-label">Zone</span>
                    <span class="crud-detail-value">{{ $farm->zone ?: 'Non précisée' }}</span>
                </div>

                <div class="crud-detail-item">
                    <span class="crud-detail-label">Colline</span>
                    <span class="crud-detail-value">{{ $farm->colline ?: 'Non précisée' }}</span>
                </div>

                <div class="crud-detail-item">
                    <span class="crud-detail-label">Coordonnées GPS</span>
                    <span class="crud-detail-value">
                        @if($farm->latitude && $farm->longitude)
                            {{ $farm->latitude }}, {{ $farm->longitude }}
                        @else
                            Non renseignées
                        @endif
                    </span>
                </div>

                <div class="crud-detail-item">
                    <span class="crud-detail-label">Date d'enregistrement</span>
                    <span class="crud-detail-value">{{ $farm->created_at ? $farm->created_at->format('d/m/Y H:i') : '-' }}</span>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-200 flex justify-between items-center">
                <a class="crud-button secondary" href="{{ route('producer.farms.index') }}">← Retour</a>
                <button class="crud-button danger" type="button" @click="deleteModal = true">Supprimer cette exploitation</button>
            </div>
        </div>

        <div class="crud-modal-backdrop" x-show="deleteModal" x-cloak>
            <div class="crud-modal" role="dialog" aria-modal="true">
                <h3>Supprimer l'exploitation ?</h3>
                <p>Êtes-vous sûr de vouloir supprimer définitivement <strong>{{ $farm->name }}</strong> ? Cette action est irréversible.</p>
                <form method="POST" action="{{ route('producer.farms.destroy', $farm) }}">
                    @csrf
                    @method('DELETE')
                    <div class="crud-form-actions">
                        <button class="crud-button secondary" type="button" @click="deleteModal = false">Annuler</button>
                        <button class="crud-button danger" type="submit">Confirmer la suppression</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
