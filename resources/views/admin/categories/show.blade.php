<x-app-layout>
    <x-slot name="header">
        <div class="crud-header">
            <div>
                <p class="dashboard-kicker">ADMINISTRATION</p>
                <h2>{{ $category->name }}</h2>
            </div>
            <div class="crud-header-actions">
                <a class="crud-button secondary" href="{{ route('admin.categories.edit', $category) }}">Modifier</a>
                <button class="crud-button danger" type="button" x-data @click="$dispatch('open-delete-modal')">Supprimer</button>
            </div>
        </div>
    </x-slot>

    <div class="crud-page" x-data="{ deleteOpen: false }" @open-delete-modal.window="deleteOpen = true">
        @if(session('success'))
            <div class="crud-alert">{{ session('success') }}</div>
        @endif

        <div class="crud-panel">
            <span class="crud-status {{ $category->status === 'active' ? 'available' : 'unavailable' }}">
                {{ $category->status === 'active' ? 'Active' : 'Inactive' }}
            </span>
            <h1 class="text-2xl font-bold mt-3 mb-2">{{ $category->name }}</h1>
            <p class="text-gray-600 mb-4">{{ $category->description ?: 'Aucune description renseignée.' }}</p>
            
            <dl class="grid grid-cols-2 gap-4 mt-6 pt-4 border-t border-gray-200">
                <div>
                    <dt class="text-xs uppercase text-gray-500">Nombre de produits</dt>
                    <dd class="text-lg font-bold text-gray-800">{{ $category->products_count }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-gray-500">Date de création</dt>
                    <dd class="text-sm font-semibold text-gray-800">{{ $category->created_at->format('d/m/Y H:i') }}</dd>
                </div>
            </dl>
        </div>

        <a class="crud-back" href="{{ route('admin.categories.index') }}">Retour aux catégories</a>

        <div class="crud-modal-backdrop" x-show="deleteOpen" x-cloak>
            <div class="crud-modal" role="dialog" aria-modal="true">
                <h3>Supprimer la catégorie ?</h3>
                <p>Cette action est irréversible. Une catégorie contenant des produits ne peut pas être supprimée.</p>
                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}">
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
