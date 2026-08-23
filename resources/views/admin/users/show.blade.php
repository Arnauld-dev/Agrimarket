<x-app-layout>
    <x-slot name="header">
        <div class="crud-header">
            <div>
                <p class="dashboard-kicker">ADMINISTRATION</p>
                <h2>{{ $user->name }}</h2>
            </div>
            <div class="crud-header-actions">
                <a class="crud-button secondary" href="{{ route('admin.users.edit', $user) }}">Modifier</a>
                @if($user->id !== auth()->id())
                    <button class="crud-button danger" type="button" x-data @click="$dispatch('open-delete-modal')">Supprimer</button>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="crud-page" x-data="{ deleteOpen: false }" @open-delete-modal.window="deleteOpen = true">
        @if(session('success'))
            <div class="crud-alert">{{ session('success') }}</div>
        @endif

        <div class="crud-panel">
            <div class="flex items-center gap-3 mb-4">
                <span class="crud-status {{ $user->status === 'active' ? 'available' : 'unavailable' }}">
                    {{ $user->status === 'active' ? 'Actif' : 'Inactif' }}
                </span>
                <span class="inline-block px-2.5 py-0.5 text-xs font-semibold rounded bg-gray-100 text-gray-800">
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
            </div>

            <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $user->name }}</h1>
            <p class="text-sm text-gray-600 mb-6">{{ $user->email }}</p>

            <dl class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-200">
                <div>
                    <dt class="text-xs uppercase text-gray-500 font-semibold">Téléphone</dt>
                    <dd class="text-sm font-medium text-gray-900 mt-1">{{ $user->phone ?: 'Non renseigné' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-gray-500 font-semibold">Date d'inscription</dt>
                    <dd class="text-sm font-medium text-gray-900 mt-1">{{ $user->created_at->format('d/m/Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-gray-500 font-semibold">Localisation</dt>
                    <dd class="text-sm font-medium text-gray-900 mt-1">
                        @if($user->province || $user->commune || $user->colline)
                            {{ implode(', ', array_filter([$user->colline, $user->commune, $user->province])) }}
                        @else
                            Non renseignée
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-gray-500 font-semibold">Profil métier associé</dt>
                    <dd class="text-sm font-medium text-gray-900 mt-1">
                        @if($user->producerProfile)
                            Profil Producteur (ID: #{{ $user->producerProfile->id }})
                        @elseif($user->buyerProfile)
                            Profil Acheteur (ID: #{{ $user->buyerProfile->id }})
                        @elseif($user->transporterProfile)
                            Profil Transporteur (ID: #{{ $user->transporterProfile->id }})
                        @else
                            Compte standard
                        @endif
                    </dd>
                </div>
            </dl>
        </div>

        <a class="crud-back" href="{{ route('admin.users.index') }}">Retour aux utilisateurs</a>

        @if($user->id !== auth()->id())
            <div class="crud-modal-backdrop" x-show="deleteOpen" x-cloak>
                <div class="crud-modal" role="dialog" aria-modal="true">
                    <h3>Supprimer l'utilisateur ?</h3>
                    <p>Cette action est irréversible. Toutes les données associées à cet utilisateur seront supprimées.</p>
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
                        @csrf
                        @method('DELETE')
                        <div class="crud-form-actions">
                            <button class="crud-button secondary" type="button" @click="deleteOpen = false">Annuler</button>
                            <button class="crud-button danger" type="submit">Supprimer</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
