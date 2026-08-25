<x-app-layout>
    <x-slot name="header">
        <div class="transport-header">
            <div>
                <p class="dashboard-kicker">LOGISTIQUE AGRIMARKET</p>
                <h2>Demandes de transport</h2>
            </div>
            @if(Auth::user()->role !== 'transporter')
            <a class="transport-new" href="{{ route('transport-requests.create') }}">Nouvelle demande <span>＋</span></a>
            @endif
        </div>
    </x-slot>

    <div class="transport-page">
        <div class="transport-wrap">
            @if(session('status'))
                <div class="transport-success">{{ session('status') }}</div>
            @endif

            <section class="transport-panel">
                <div class="transport-table-head">
                    <span>Référence</span>
                    <span>Commande</span>
                    <span>Trajet</span>
                    <span>Date</span>
                    <span>Statut</span>
                    <span>Prix estimé</span>
                    <span>Actions</span>
                </div>
                @forelse($transportRequests as $transport)
                    <div class="transport-row">
                        <strong>TR-{{ str_pad($transport->id, 6, '0', STR_PAD_LEFT) }}</strong>
                        <span>#{{ $transport->order?->order_number ?? 'N/A' }}</span>
                        <span>{{ $transport->pickup_province }} → {{ $transport->delivery_province }}</span>
                        <span>{{ $transport->requested_date?->format('d/m/Y') }}</span>
                        <span class="transport-status transport-{{ $transport->status }}">{{ match($transport->status) {
                            'accepted' => 'Acceptée',
                            'rejected' => 'Refusée',
                            default => 'En attente'
                        } }}</span>
                        <b>{{ number_format($transport->estimated_cost, 0, ',', ' ') }} FBU</b>
                        <div class="transport-actions" style="display:flex;gap:0.5rem;">
                            @if(Auth::user()->role === 'transporter' && $transport->status === 'pending')
                                <form method="POST" action="{{ route('transport-requests.accept', $transport) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="crud-button primary" style="padding:0.3rem 0.6rem;font-size:0.75rem;">Accepter</button>
                                </form>
                                <form method="POST" action="{{ route('transport-requests.reject', $transport) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="crud-button danger" style="padding:0.3rem 0.6rem;font-size:0.75rem;">Refuser</button>
                                </form>
                            @elseif(Auth::user()->role === 'transporter' && $transport->status === 'accepted')
                                <span style="font-size:0.75rem;color:var(--green-600);">✓ Assignée</span>
                            @else
                                <span style="font-size:0.75rem;color:var(--text-muted);">—</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <strong>Aucune demande de transport</strong>
                        @if(Auth::user()->role === 'transporter')
                            <p>Les nouvelles demandes de transport apparaîtront ici pour que vous puissiez les accepter.</p>
                        @else
                            <p>Créez une demande pour organiser l'acheminement de vos produits.</p>
                            <a href="{{ route('transport-requests.create') }}">Nouvelle demande</a>
                        @endif
                    </div>
                @endforelse
            </section>
            {{ $transportRequests->links() }}
        </div>
    </div>
</x-app-layout>
