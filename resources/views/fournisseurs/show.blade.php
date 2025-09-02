@extends('layouts.app')

@section('title', 'Détails du Fournisseur')

@section('content')
<div class="container-fluid">
    <!-- En-tête avec actions -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">{{ $fournisseur->nom }}</h1>
            <div class="d-flex align-items-center gap-2">
                <span class="text-muted">{{ $fournisseur->code_fournisseur }}</span>
                <span class="badge {{ $fournisseur->statut === 'actif' ? 'bg-success' : 'bg-secondary' }}">
                    {{ ucfirst($fournisseur->statut) }}
                </span>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('fournisseurs.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
            <a href="{{ route('fournisseurs.edit', $fournisseur) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Modifier
            </a>
            @if(auth()->user()->role === 'gerante')
                <form action="{{ route('fournisseurs.destroy', $fournisseur) }}" method="POST" 
                      class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce fournisseur ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" 
                            {{ $fournisseur->lots()->count() > 0 ? 'disabled title=Fournisseur avec lots associés' : '' }}>
                        <i class="bi bi-trash"></i> Supprimer
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="row">
        <!-- Informations principales -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-info-circle text-primary"></i>
                        Informations du Fournisseur
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted small">Code Fournisseur</label>
                                <div class="fw-bold">{{ $fournisseur->code_fournisseur }}</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small">Nom</label>
                                <div class="fw-bold">{{ $fournisseur->nom }}</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small">Statut</label>
                                <div>
                                    <span class="badge {{ $fournisseur->statut === 'actif' ? 'bg-success' : 'bg-secondary' }} fs-6">
                                        {{ ucfirst($fournisseur->statut) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted small">Contact Principal</label>
                                <div class="fw-bold">{{ $fournisseur->contact_principal ?: 'Non renseigné' }}</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small">Téléphone</label>
                                <div class="fw-bold">
                                    @if($fournisseur->telephone)
                                        <a href="tel:{{ $fournisseur->telephone }}" class="text-decoration-none">
                                            <i class="bi bi-telephone"></i> {{ $fournisseur->telephone }}
                                        </a>
                                    @else
                                        Non renseigné
                                    @endif
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small">Email</label>
                                <div class="fw-bold">
                                    @if($fournisseur->email)
                                        <a href="mailto:{{ $fournisseur->email }}" class="text-decoration-none">
                                            <i class="bi bi-envelope"></i> {{ $fournisseur->email }}
                                        </a>
                                    @else
                                        Non renseigné
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($fournisseur->adresse)
                        <div class="mb-3">
                            <label class="form-label text-muted small">Adresse</label>
                            <div class="fw-bold">{{ $fournisseur->adresse }}</div>
                        </div>
                    @endif

                    @if($fournisseur->notes)
                        <div class="mb-3">
                            <label class="form-label text-muted small">Notes</label>
                            <div class="bg-light p-3 rounded">{{ $fournisseur->notes }}</div>
                        </div>
                    @endif

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted small">Date de création</label>
                                <div>{{ $fournisseur->created_at->format('d/m/Y à H:i') }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted small">Dernière modification</label>
                                <div>{{ $fournisseur->updated_at->format('d/m/Y à H:i') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-graph-up text-success"></i>
                        Statistiques
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $totalLots = $fournisseur->lots->count();
                        $lotsActifs = $fournisseur->lots->where('statut', 'valide')->count();
                        $lotsPerimes = $fournisseur->lots->where('date_peremption', '<', now())->count();
                        $lotsQuarantaine = $fournisseur->lots->where('statut', 'quarantaine')->count();
                        $produitsUniques = $fournisseur->lots->pluck('produit.id')->unique()->count();
                    @endphp

                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <div class="h4 mb-1 text-primary">{{ $totalLots }}</div>
                                <div class="small text-muted">Total Lots</div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <div class="h4 mb-1 text-success">{{ $lotsActifs }}</div>
                                <div class="small text-muted">Lots Valides</div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="bg-warning bg-opacity-10 p-3 rounded">
                                <div class="h4 mb-1 text-warning">{{ $lotsQuarantaine }}</div>
                                <div class="small text-muted">Quarantaine</div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="bg-info bg-opacity-10 p-3 rounded">
                                <div class="h4 mb-1 text-info">{{ $produitsUniques }}</div>
                                <div class="small text-muted">Produits</div>
                            </div>
                        </div>
                    </div>

                    @if($lotsPerimes > 0)
                        <div class="alert alert-danger alert-sm mt-3">
                            <i class="bi bi-exclamation-triangle"></i>
                            {{ $lotsPerimes }} lot(s) périmé(s)
                        </div>
                    @endif
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-lightning-charge text-warning"></i>
                        Actions Rapides
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('lots.index', ['fournisseur' => $fournisseur->id]) }}" 
                           class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-boxes"></i> Voir tous les lots
                        </a>
                        <a href="{{ route('lots.create', ['fournisseur_id' => $fournisseur->id]) }}" 
                           class="btn btn-outline-success btn-sm">
                            <i class="bi bi-plus-circle"></i> Ajouter un lot
                        </a>
                        <a href="{{ route('fournisseurs.edit', $fournisseur) }}" 
                           class="btn btn-outline-warning btn-sm">
                            <i class="bi bi-pencil"></i> Modifier infos
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lots associés -->
    @if($fournisseur->lots->count() > 0)
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-boxes text-primary"></i>
                    Lots Associés ({{ $fournisseur->lots->count() }})
                </h5>
                <a href="{{ route('lots.create', ['fournisseur_id' => $fournisseur->id]) }}" 
                   class="btn btn-success btn-sm">
                    <i class="bi bi-plus"></i> Nouveau Lot
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Numéro Lot</th>
                                <th>Produit</th>
                                <th>Date Péremption</th>
                                <th>Quantité</th>
                                <th>Statut</th>
                                <th>Date Réception</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($fournisseur->lots->sortByDesc('created_at') as $lot)
                                <tr>
                                    <td>
                                        <a href="{{ route('lots.show', $lot) }}" class="text-decoration-none fw-bold">
                                            {{ $lot->numero_lot }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <div class="fw-bold">{{ $lot->produit->nom }}</div>
                                                <small class="text-muted">{{ $lot->produit->code_produit }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $joursRestants = now()->diffInDays($lot->date_peremption, false);
                                            $classeUrgence = $joursRestants < 30 ? 'text-danger' : ($joursRestants < 90 ? 'text-warning' : 'text-success');
                                        @endphp
                                        <div class="{{ $classeUrgence }}">
                                            {{ $lot->date_peremption->format('d/m/Y') }}
                                            @if($joursRestants >= 0)
                                                <small class="d-block">({{ $joursRestants }} jours)</small>
                                            @else
                                                <small class="d-block text-danger">(Périmé)</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <span class="fw-bold">{{ number_format($lot->quantite_actuelle, 0, ',', ' ') }}</span>
                                            <small class="text-muted">/ {{ number_format($lot->quantite_initiale, 0, ',', ' ') }}</small>
                                        </div>
                                        @if($lot->quantite_actuelle != $lot->quantite_initiale)
                                            @php
                                                $pourcentage = ($lot->quantite_actuelle / $lot->quantite_initiale) * 100;
                                            @endphp
                                            <div class="progress" style="height: 4px;">
                                                <div class="progress-bar bg-info" style="width: {{ $pourcentage }}%"></div>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $badges = [
                                                'valide' => 'bg-success',
                                                'quarantaine' => 'bg-warning',
                                                'retourne' => 'bg-danger',
                                                'detruit' => 'bg-dark',
                                                'perime' => 'bg-danger'
                                            ];
                                        @endphp
                                        <span class="badge {{ $badges[$lot->statut] ?? 'bg-secondary' }}">
                                            {{ ucfirst($lot->statut) }}
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $lot->date_reception ? $lot->date_reception->format('d/m/Y') : $lot->created_at->format('d/m/Y') }}
                                        </small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('lots.show', $lot) }}" 
                                               class="btn btn-outline-primary btn-sm" title="Voir">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('lots.edit', $lot) }}" 
                                               class="btn btn-outline-warning btn-sm" title="Modifier">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($fournisseur->lots->count() > 10)
                    <div class="text-center mt-3">
                        <a href="{{ route('lots.index', ['fournisseur' => $fournisseur->id]) }}" 
                           class="btn btn-outline-primary">
                            Voir tous les lots de ce fournisseur
                        </a>
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox display-1 text-muted mb-3"></i>
                <h5 class="text-muted">Aucun lot associé</h5>
                <p class="text-muted">Ce fournisseur n'a pas encore de lots enregistrés dans le système.</p>
                <a href="{{ route('lots.create', ['fournisseur_id' => $fournisseur->id]) }}" 
                   class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Créer le premier lot
                </a>
            </div>
        </div>
    @endif
</div>

<style>
.alert-sm {
    padding: 0.5rem 0.75rem;
    font-size: 0.875rem;
}

.table th {
    font-weight: 600;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.card-title i {
    margin-right: 0.5rem;
}

.progress {
    margin-top: 2px;
}

.btn-group-sm .btn {
    padding: 0.25rem 0.5rem;
}
</style>
@endsection
