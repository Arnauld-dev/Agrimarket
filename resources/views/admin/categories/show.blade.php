<x-app-layout>
    <x-slot name="header"><div class="crud-header"><div><p class="dashboard-kicker">ADMINISTRATION</p><h2>{{ $category->name }}</h2></div><div class="crud-header-actions"><a class="crud-button secondary" href="{{ route('admin.categories.edit', $category) }}">Modifier</a><button class="crud-button danger" type="button" x-data @click="$dispatch('open-delete-modal')">Supprimer</button></div></div></x-slot>
    <div class="crud-page" x-data="{ deleteOpen: false }" @open-delete-modal.window="deleteOpen = true">
        @if(session('success'))<div class="crud-alert">{{ session('success') }}</div>@endif
        <div class="crud-panel"><span class="crud-status {{ $category->status === 'active' ? 'available' : 'unavailable' }}">{{ $category->status === 'active' ? 'Active' : 'Inactive' }}</span><h1>{{ $category->name }}</h1><p>{{ $category->description ?: 'Aucune description renseignée.' }}</p><p><strong>{{ $category->products_count }}</strong> produit(s) associé(s)</p></div>
        <a class="crud-back" href="{{ route('admin.categories.index') }}">← Retour aux catégories</a>
        <div class="crud-modal-backdrop" x-show="deleteOpen" x-cloak><div class="crud-modal" role="dialog" aria-modal="true"><h3>Supprimer la catégorie ?</h3><p>Cette action est irréversible et impossible si des produits y sont associés.</p><form method="POST" action="{{ route('admin.categories.destroy', $category) }}">@csrf @method('DELETE')<div class="crud-form-actions"><button class="crud-button secondary" type="button" @click="deleteOpen = false">Annuler</button><button class="crud-button danger" type="submit">Supprimer</button></div></form></div></div>
    </div>
</x-app-layout>
