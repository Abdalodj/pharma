@extends('layouts.sneat')

@section('title', 'Tableau de bord - PharmaStock')

@push('styles')
<style>
.stats-card {
    transition: transform 0.2s ease;
}

.stats-card:hover {
    transform: translateY(-2px);
}

.alert-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    min-width: 20px;
    height: 20px;
    border-radius: 50%;
    font-size: 0.75rem;
}

.chart-container {
    position: relative;
    height: 300px;
}

.recent-activity {
    max-height: 400px;
    overflow-y: auto;
}

.activity-item {
    border-left: 3px solid var(--bs-primary);
    padding-left: 1rem;
    margin-bottom: 1rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--bs-border-color);
}

.activity-item:last-child {
    border-bottom: none;
}
</style>
@endpush

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="card-title text-white mb-2">
                                <i class="bx bx-home-circle me-2"></i>
                                Bonjour, {{ Auth::user()->name }} !
                            </h2>
                            <p class="mb-0 opacity-75">
                                Voici un aperçu de l'activité de votre pharmacie aujourd'hui.
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="text-white">
                                <i class="bx bx-time me-1"></i>
                                {{ now()->format('d F Y, H:i') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alertes importantes -->
    @if(($produitsEnAlerteDeStock && $produitsEnAlerteDeStock->isNotEmpty()) || ($lotsEnAlerteDePeremption && $lotsEnAlerteDePeremption->isNotEmpty()))
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <h5 class="alert-heading">
                    <i class="bx bx-bell me-2"></i>
                    Alertes importantes
                </h5>
                @if($produitsEnAlerteDeStock && $produitsEnAlerteDeStock->isNotEmpty())
                    <p class="mb-2">
                        <i class="bx bx-package me-1"></i>
                        <strong>{{ $produitsEnAlerteDeStock->count() }}</strong> produit(s) en stock faible
                    </p>
                @endif
                @if($lotsEnAlerteDePeremption && $lotsEnAlerteDePeremption->isNotEmpty())
                    <p class="mb-2">
                        <i class="bx bx-time me-1"></i>
                        <strong>{{ $lotsEnAlerteDePeremption->count() }}</strong> lot(s) proche(s) de l'expiration
                    </p>
                @endif
                <hr>
                <div class="mb-0">
                    <a href="{{ route('alertes.index') }}" class="btn btn-warning btn-sm">
                        <i class="bx bx-bell me-1"></i>
                        Voir toutes les alertes
                    </a>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    </div>
    @endif

    <!-- Statistiques principales -->
    <div class="row g-4 mb-4">
        <!-- Total produits -->
        <div class="col-lg-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-primary">
                                <i class="bx bx-capsule"></i>
                            </span>
                        </div>
                        <div class="ms-3">
                            <div class="small text-muted">Total Produits</div>
                            <div class="fw-bold fs-4">{{ $totalProduits ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ventes du jour -->
        <div class="col-lg-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-success">
                                <i class="bx bx-cart"></i>
                            </span>
                        </div>
                        <div class="ms-3">
                            <div class="small text-muted">Ventes Aujourd'hui</div>
                            <div class="fw-bold fs-4">{{ $ventesAujourdhui ?? '0' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock faible -->
        <div class="col-lg-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-warning">
                                <i class="bx bx-error"></i>
                            </span>
                        </div>
                        <div class="ms-3">
                            <div class="small text-muted">Stock Faible</div>
                            <div class="fw-bold fs-4">
                                {{ $produitsEnAlerteDeStock ? $produitsEnAlerteDeStock->count() : '0' }}
                                @if($produitsEnAlerteDeStock && $produitsEnAlerteDeStock->count() > 0)
                                    <span class="alert-badge badge bg-danger">!</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Expirations proches -->
        <div class="col-lg-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-danger">
                                <i class="bx bx-time"></i>
                            </span>
                        </div>
                        <div class="ms-3">
                            <div class="small text-muted">Expirations</div>
                            <div class="fw-bold fs-4">
                                {{ $lotsEnAlerteDePeremption ? $lotsEnAlerteDePeremption->count() : '0' }}
                                @if($lotsEnAlerteDePeremption && $lotsEnAlerteDePeremption->count() > 0)
                                    <span class="alert-badge badge bg-danger">!</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Activité récente -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-time-five me-2 text-primary"></i>
                        Activité Récente
                    </h5>
                    <small class="text-muted">Dernières 24h</small>
                </div>
                <div class="card-body">
                    <div class="recent-activity">
                        @if(isset($dernieresActivites) && $dernieresActivites->isNotEmpty())
                            @foreach($dernieresActivites as $activite)
                            <div class="activity-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">{{ $activite->description ?? 'Activité' }}</h6>
                                        <small class="text-muted">
                                            <i class="bx bx-user me-1"></i>
                                            {{ $activite->user->name ?? 'Utilisateur' }}
                                        </small>
                                    </div>
                                    <small class="text-muted">
                                        {{ $activite->created_at ? $activite->created_at->diffForHumans() : 'Récemment' }}
                                    </small>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="text-center py-4">
                                <i class="bx bx-time" style="font-size: 3rem; color: var(--bs-text-muted);"></i>
                                <p class="text-muted mt-2">Aucune activité récente</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions rapides -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-zap me-2 text-warning"></i>
                        Actions Rapides
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('ventes.create') }}" class="btn btn-primary">
                            <i class="bx bx-cart me-2"></i>
                            Nouvelle Vente
                        </a>
                        <a href="{{ route('produits.create') }}" class="btn btn-outline-primary">
                            <i class="bx bx-plus me-2"></i>
                            Ajouter Produit
                        </a>
                        <a href="{{ route('receptions.create') }}" class="btn btn-outline-success">
                            <i class="bx bx-package me-2"></i>
                            Nouvelle Réception
                        </a>
                        <a href="{{ route('reports.index') }}" class="btn btn-outline-info">
                            <i class="bx bx-bar-chart-alt-2 me-2"></i>
                            Voir Rapports
                        </a>
                    </div>
                </div>
            </div>

            <!-- Résumé financier -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-money me-2 text-success"></i>
                        Résumé Financier
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>CA Aujourd'hui</span>
                            <strong>{{ number_format($chiffreAffairesAujourdhui ?? 0, 0, ',', ' ') }} FCFA</strong>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>CA Ce Mois</span>
                            <strong>{{ number_format($chiffreAffairesMois ?? 0, 0, ',', ' ') }} FCFA</strong>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between">
                            <span>Valeur Stock</span>
                            <strong>{{ number_format($valeurStock ?? 0, 0, ',', ' ') }} FCFA</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animation des cartes statistiques
    const statsCards = document.querySelectorAll('.stats-card');
    
    statsCards.forEach((card, index) => {
        setTimeout(() => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.5s ease';
            
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 50);
        }, index * 100);
    });

    // Auto-refresh des données (toutes les 5 minutes)
    setInterval(function() {
        // Ici on pourrait ajouter un refresh automatique des stats
        console.log('Refresh des données du dashboard...');
    }, 300000); // 5 minutes
});
</script>
@endpush
