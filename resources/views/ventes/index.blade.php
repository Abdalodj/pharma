@extends('layouts.app')

@section('title', 'Historique des Ventes')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Historique des Ventes</h1>
            <p class="text-muted">Suivi de toutes les transactions de vente</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ventes.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nouvelle Vente
            </a>
        </div>
    </div>

    <!-- Messages de session -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Statistiques rapides -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-primary">{{ $ventes->total() }}</h5>
                    <p class="card-text">Total Ventes</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-success">
                        {{ $ventes->where('created_at', '>=', now()->startOfMonth())->count() }}
                    </h5>
                    <p class="card-text">Ce Mois</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-info">
                        {{ $ventes->where('created_at', '>=', now()->startOfDay())->count() }}
                    </h5>
                    <p class="card-text">Aujourd'hui</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-warning">
                        {{ number_format($ventes->sum(function($vente) { return abs($vente->quantite); }), 0, ',', ' ') }}
                    </h5>
                    <p class="card-text">Unités Vendues</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des ventes -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="bi bi-receipt text-primary"></i>
                Transactions de Vente ({{ $ventes->total() }})
            </h5>
        </div>
        <div class="card-body">
            @if($ventes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Référence</th>
                                <th>Produit</th>
                                <th>Lot</th>
                                <th>Quantité</th>
                                <th>Prix Unit.</th>
                                <th>Total</th>
                                <th>Vendeur</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ventes as $vente)
                                <tr>
                                    <td>
                                        <div>{{ $vente->created_at->format('d/m/Y') }}</div>
                                        <small class="text-muted">{{ $vente->created_at->format('H:i') }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $vente->reference_document ?? 'VENTE-' . str_pad($vente->id, 6, '0', STR_PAD_LEFT) }}</span>
                                    </td>
                                    <td>
                                        <div class="fw-bold">{{ $vente->lot->produit->nom }}</div>
                                        <small class="text-muted">{{ $vente->lot->produit->code_produit }}</small>
                                    </td>
                                    <td>
                                        <a href="{{ route('lots.show', $vente->lot) }}" class="text-decoration-none">
                                            {{ $vente->lot->numero_lot }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-danger">-{{ number_format($vente->quantite, 0, ',', ' ') }}</span>
                                        <small class="text-muted d-block">{{ $vente->lot->produit->unite_mesure ?? 'unité' }}</small>
                                    </td>
                                    <td>
                                        {{ number_format($vente->prix_unitaire ?? 0, 2, ',', ' ') }} €
                                    </td>
                                    <td>
                                        <span class="fw-bold text-success">
                                            {{ number_format(abs($vente->quantite) * ($vente->prix_unitaire ?? 0), 2, ',', ' ') }} €
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2"
                                                 style="width: 32px; height: 32px; font-size: 12px;">
                                                {{ substr($vente->user->name, 0, 2) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold small">{{ $vente->user->name }}</div>
                                                <small class="text-muted">{{ ucfirst($vente->user->role) }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-info btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#detailModal{{ $vente->id }}"
                                                    title="Voir détails">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <a href="{{ route('lots.show', $vente->lot) }}"
                                               class="btn btn-outline-primary btn-sm" title="Voir le lot">
                                                <i class="bi bi-box"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Modal détails vente -->
                                <div class="modal fade" id="detailModal{{ $vente->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Détails de la Vente</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <strong>Référence:</strong><br>
                                                        {{ $vente->reference_document ?? 'VENTE-' . str_pad($vente->id, 6, '0', STR_PAD_LEFT) }}
                                                    </div>
                                                    <div class="col-md-6">
                                                        <strong>Date:</strong><br>
                                                        {{ $vente->created_at->format('d/m/Y à H:i') }}
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <strong>Produit:</strong><br>
                                                        {{ $vente->lot->produit->nom }}
                                                    </div>
                                                    <div class="col-md-6">
                                                        <strong>Lot:</strong><br>
                                                        {{ $vente->lot->numero_lot }}
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <strong>Quantité:</strong><br>
                                                        {{ number_format(abs($vente->quantite), 0, ',', ' ') }}
                                                    </div>
                                                    <div class="col-md-4">
                                                        <strong>Prix unitaire:</strong><br>
                                                        {{ number_format($vente->prix_unitaire ?? 0, 2, ',', ' ') }} €
                                                    </div>
                                                    <div class="col-md-4">
                                                        <strong>Total:</strong><br>
                                                        <span class="fw-bold text-success">
                                                            {{ number_format(abs($vente->quantite) * ($vente->prix_unitaire ?? 0), 2, ',', ' ') }} €
                                                        </span>
                                                    </div>
                                                </div>
                                                @if($vente->notes)
                                                    <hr>
                                                    <strong>Notes:</strong><br>
                                                    {{ $vente->notes }}
                                                @endif
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $ventes->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-receipt display-1 text-muted mb-3"></i>
                    <h5 class="text-muted">Aucune vente enregistrée</h5>
                    <p class="text-muted">Les transactions de vente apparaîtront ici une fois effectuées.</p>
                    <a href="{{ route('ventes.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Effectuer une vente
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.table th {
    font-weight: 600;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.card-title i {
    margin-right: 0.5rem;
}

.btn-group-sm .btn {
    padding: 0.25rem 0.5rem;
}

.modal-body strong {
    color: #495057;
}
</style>
@endsection
