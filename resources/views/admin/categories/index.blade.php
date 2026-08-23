<x-app-layout>
    <x-slot name="header">
        <div class="crud-header">
            <div>
                <p class="dashboard-kicker">ADMINISTRATION</p>
                <h2>Catégories</h2>
            </div>
            <a class="crud-button primary" href="{{ route('admin.categories.create') }}">+ Ajouter une catégorie</a>
        </div>
    </x-slot>

    <div class="crud-page" x-data="{ deleteId: null }">
        @if(session('success'))
            <div class="crud-alert">{{ session('success') }}</div>
        @endif

        <div class="crud-toolbar">
            <form method="GET" action="{{ route('admin.categories.index') }}">
                <input name="search" value="{{ request('search') }}" placeholder="Rechercher une catégorie..." aria-label="Rechercher une catégorie">
                <button class="crud-button secondary" type="submit">Rechercher</button>
            </form>
        </div>

        @if($categories->isEmpty())
            <div class="crud-empty">
                <strong>Aucune catégorie disponible.</strong>
                <p>Créez une catégorie pour organiser les produits du marché.</p>
                <a class="crud-button primary" href="{{ route('admin.categories.create') }}">+ Ajouter une catégorie</a>
            </div>
        @else
            <div class="crud-table-wrap">
                <table class="crud-table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Description</th>
                            <th>Produits</th>
                            <th>Statut</th>
                            <th>Créée le</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr>
                                <td><strong>{{ $category->name }}</strong></td>
                                <td>{{ \Illuminate\Support\Str::limit($category->description ?: 'Aucune description', 55) }}</td>
                                <td>{{ $category->products_count }}</td>
                                <td>
                                    <span class="crud-status {{ $category->status === 'active' ? 'available' : 'unavailable' }}">
                                        {{ $category->status === 'active' ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>{{ $category->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="crud-actions">
                                        <a class="crud-action-link" href="{{ route('admin.categories.show', $category) }}">Voir</a>
                                        <a class="crud-action-link edit" href="{{ route('admin.categories.edit', $category) }}">Modifier</a>
                                        <button class="crud-action-btn delete" type="button" @click="deleteId = {{ $category->id }}">Supprimer</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $categories->links() }}
            </div>
        @endif

        <div class="crud-modal-backdrop" x-show="deleteId" x-cloak>
            <div class="crud-modal" role="dialog" aria-modal="true">
                <h3>Supprimer la catégorie ?</h3>
                <p>Cette action est irréversible. Une catégorie contenant des produits ne peut pas être supprimée.</p>
                <form method="POST" x-bind:action="'/admin/categories/' + deleteId">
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
