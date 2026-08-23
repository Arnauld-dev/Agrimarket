<x-app-layout>
    <x-slot name="header">
        <div class="crud-header">
            <div>
                <p class="dashboard-kicker">ADMINISTRATION</p>
                <h2>Utilisateurs</h2>
            </div>
            <a class="crud-button primary" href="{{ route('admin.users.create') }}">+ Ajouter un utilisateur</a>
        </div>
    </x-slot>

    <div class="crud-page" x-data="{ deleteId: null }">
        @if(session('success'))
            <div class="crud-alert">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="crud-alert" style="border-left-color: #a84935; background: #fdf2f0; color: #a84935;">
                {{ session('error') }}
            </div>
        @endif

        <div class="crud-toolbar">
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap gap-2 w-full">
                <input name="search" value="{{ request('search') }}" placeholder="Rechercher par nom, email, téléphone..." aria-label="Recherche utilisateur" class="flex-1 min-w-[200px]">
                
                <select name="role" aria-label="Filtrer par rôle" class="w-auto">
                    <option value="">Tous les rôles</option>
                    <option value="producer" @selected(request('role') === 'producer')>Producteur</option>
                    <option value="buyer" @selected(request('role') === 'buyer')>Acheteur</option>
                    <option value="transporter" @selected(request('role') === 'transporter')>Transporteur</option>
                    <option value="admin" @selected(request('role') === 'admin')>Administrateur</option>
                </select>

                <select name="status" aria-label="Filtrer par statut" class="w-auto">
                    <option value="">Tous les statuts</option>
                    <option value="active" @selected(request('status') === 'active')>Actif</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactif</option>
                </select>

                <button class="crud-button secondary" type="submit">Filtrer</button>
            </form>
        </div>

        @if($users->isEmpty())
            <div class="crud-empty">
                <strong>Aucun utilisateur trouvé.</strong>
                <p>Aucun compte ne correspond à vos critères de recherche ou de filtrage.</p>
                <a class="crud-button primary" href="{{ route('admin.users.create') }}">+ Ajouter un utilisateur</a>
            </div>
        @else
            <div class="crud-table-wrap">
                <table class="crud-table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Rôle</th>
                            <th>Statut</th>
                            <th>Date d'inscription</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td><strong>{{ $user->name }}</strong></td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone ?: 'Non renseigné' }}</td>
                                <td>
                                    <span class="inline-block px-2 py-0.5 text-xs font-semibold rounded bg-gray-100 text-gray-800">
                                        @if($user->role === 'producer')
                                            Producteur
                                        @elseif($user->role === 'buyer')
                                            Acheteur
                                        @elseif($user->role === 'transporter')
                                            Transporteur
                                        @elseif($user->role === 'admin')
                                            Administrateur
                                        @else
                                            {{ ucfirst($user->role) }}
                                        @endif
                                    </span>
                                </td>
                                <td>
                                    <span class="crud-status {{ $user->status === 'active' ? 'available' : 'unavailable' }}">
                                        {{ $user->status === 'active' ? 'Actif' : 'Inactif' }}
                                    </span>
                                </td>
                                <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="crud-actions">
                                        <a class="crud-action-link" href="{{ route('admin.users.show', $user) }}">Voir</a>
                                        <a class="crud-action-link edit" href="{{ route('admin.users.edit', $user) }}">Modifier</a>
                                        @if($user->id !== auth()->id())
                                            <button class="crud-action-btn delete" type="button" @click="deleteId = {{ $user->id }}">Supprimer</button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $users->links() }}
            </div>
        @endif

        <div class="crud-modal-backdrop" x-show="deleteId" x-cloak>
            <div class="crud-modal" role="dialog" aria-modal="true">
                <h3>Supprimer l'utilisateur ?</h3>
                <p>Cette action est irréversible. Toutes les données associées à cet utilisateur seront supprimées.</p>
                <form method="POST" x-bind:action="'/admin/users/' + deleteId">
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
