@extends('layouts.sneat')

@section('title', 'Historique des Mouvements de Stock')

@section('content')
    <!-- Content Header -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-12 mb-4 order-0">
                <div class="card">
                    <div class="d-flex align-items-end row">
                        <div class="col-sm-7">
                            <div class="card-body">
                                <h5 class="card-title text-primary">📋 Historique des Mouvements</h5>
                                <p class="mb-4">Traçabilité complète de tous les mouvements de stock avec analyse détaillée des opérations.</p>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('stock.vue-ensemble') }}" class="btn btn-outline-primary">
                                        <i class="bx bx-chart me-2"></i>Vue d'ensemble
                                    </a>
                                    <a href="{{ route('mouvements.export', request()->query()) }}" class="btn btn-success">
                                        <i class="bx bx-download me-2"></i>Exporter CSV
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-5 text-center text-sm-left">
                            <div class="card-body pb-0 px-0 px-md-4">
                                <img src="{{ asset('assets/sneat/img/illustrations/man-with-laptop-light.png') }}" height="140" alt="Mouvements stock" data-app-dark-img="illustrations/man-with-laptop-dark.png" data-app-light-img="illustrations/man-with-laptop-light.png">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Messages Flash -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                <i class="bx bx-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Statistiques rapides -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <i class="bx bx-receipt rounded bg-primary text-white p-2"></i>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Total Mouvements</span>
                        <h3 class="card-title mb-2">{{ number_format($stats['total_mouvements']) }}</h3>
                        <small class="text-success fw-semibold">
                            <i class="bx bx-trending-up"></i> Période complète
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <i class="bx bx-trending-up rounded bg-success text-white p-2"></i>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Entrées</span>
                        <h3 class="card-title mb-2 text-success">{{ number_format($stats['entrees']) }}</h3>
                        <small class="text-success fw-semibold">
                            <i class="bx bx-up-arrow-alt"></i> {{ number_format($stats['valeur_entrees'], 2, ',', ' ') }} €
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <i class="bx bx-trending-down rounded bg-warning text-white p-2"></i>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Sorties</span>
                        <h3 class="card-title mb-2 text-warning">{{ number_format($stats['sorties']) }}</h3>
                        <small class="text-warning fw-semibold">
                            <i class="bx bx-down-arrow-alt"></i> {{ number_format($stats['valeur_sorties'], 2, ',', ' ') }} €
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <i class="bx bx-calendar rounded bg-info text-white p-2"></i>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Aujourd'hui</span>
                        <h3 class="card-title mb-2 text-info">{{ number_format($stats['mouvements_aujourd_hui']) }}</h3>
                        <small class="text-info fw-semibold">
                            <i class="bx bx-time"></i> {{ number_format($stats['produits_distinct']) }} produits
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtres et recherche -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bx bx-filter me-2"></i>Filtres et Recherche
                </h5>
                <button class="btn btn-outline-secondary btn-sm" onclick="resetFilters()">
                    <i class="bx bx-reset me-1"></i>Réinitialiser
                </button>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('mouvements.index') }}" id="filterForm">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Recherche</label>
                            <input type="text" name="search" class="form-control" placeholder="Produit, lot, référence..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Type Mouvement</label>
                            <select name="type_mouvement" class="form-select">
                                <option value="">Tous les types</option>
                                @foreach($typesMovement as $type)
                                    <option value="{{ $type }}" {{ request('type_mouvement') == $type ? 'selected' : '' }}>
                                        {{ ucfirst($type) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Produit</label>
                            <select name="produit_id" class="form-select">
                                <option value="">Tous les produits</option>
                                @foreach($produits as $produit)
                                    <option value="{{ $produit->id }}" {{ request('produit_id') == $produit->id ? 'selected' : '' }}>
                                        {{ $produit->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Date début</label>
                            <input type="date" name="date_debut" class="form-control" value="{{ request('date_debut') }}">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Date fin</label>
                            <input type="date" name="date_fin" class="form-control" value="{{ request('date_fin') }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-search me-1"></i>Filtrer
                            </button>
                            <a href="{{ route('mouvements.export', request()->query()) }}" class="btn btn-success ms-2">
                                <i class="bx bx-download me-1"></i>Export CSV
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Timeline des mouvements -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bx bx-time me-2"></i>Timeline des Mouvements
                </h5>
                <div class="d-flex gap-2">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bx bx-sort me-1"></i>Trier par
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'date_desc']) }}">Date ↓</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'date_asc']) }}">Date ↑</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'type']) }}">Type</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'valeur']) }}">Valeur</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="card-body">
                @forelse($mouvements as $mouvement)
                    <div class="timeline-item mb-4 position-relative">
                        <div class="d-flex">
                            <!-- Icône timeline -->
                            <div class="timeline-icon me-3">
                                @if($mouvement->type_mouvement === 'entree')
                                    <div class="avatar avatar-sm bg-success">
                                        <i class="bx bx-trending-up text-white"></i>
                                    </div>
                                @elseif($mouvement->type_mouvement === 'sortie')
                                    <div class="avatar avatar-sm bg-warning">
                                        <i class="bx bx-trending-down text-white"></i>
                                    </div>
                                @elseif($mouvement->type_mouvement === 'ajustement')
                                    <div class="avatar avatar-sm bg-info">
                                        <i class="bx bx-edit text-white"></i>
                                    </div>
                                @elseif($mouvement->type_mouvement === 'peremption')
                                    <div class="avatar avatar-sm bg-danger">
                                        <i class="bx bx-time text-white"></i>
                                    </div>
                                @else
                                    <div class="avatar avatar-sm bg-secondary">
                                        <i class="bx bx-package text-white"></i>
                                    </div>
                                @endif
                            </div>

                            <!-- Contenu mouvement -->
                            <div class="timeline-content flex-grow-1">
                                <div class="card shadow-sm">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h6 class="mb-1">
                                                    <span class="badge bg-label-{{ $mouvement->type_mouvement === 'entree' ? 'success' : ($mouvement->type_mouvement === 'sortie' ? 'warning' : ($mouvement->type_mouvement === 'peremption' ? 'danger' : 'info')) }} me-2">
                                                        {{ ucfirst($mouvement->type_mouvement) }}
                                                    </span>
                                                    {{ $mouvement->lot->produit->nom ?? 'Produit inconnu' }}
                                                </h6>
                                                <p class="text-muted mb-1">
                                                    <strong>Lot:</strong> {{ $mouvement->lot->numero_lot ?? 'N/A' }} |
                                                    <strong>Quantité:</strong> {{ number_format($mouvement->quantite) }} |
                                                    <strong>Valeur:</strong> {{ number_format($mouvement->valeur_totale, 2, ',', ' ') }} €
                                                </p>
                                                @if($mouvement->reference_document)
                                                    <p class="text-muted mb-1">
                                                        <strong>Référence:</strong> {{ $mouvement->reference_document }}
                                                    </p>
                                                @endif
                                                @if($mouvement->notes)
                                                    <p class="text-muted mb-1">
                                                        <strong>Notes:</strong> {{ $mouvement->notes }}
                                                    </p>
                                                @endif
                                            </div>
                                            <div class="text-end">
                                                <small class="text-muted d-block">{{ $mouvement->date_mouvement->format('d/m/Y H:i') }}</small>
                                                @if($mouvement->user)
                                                    <small class="text-muted d-block">{{ $mouvement->user->name }}</small>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                @if($mouvement->lot->fournisseur)
                                                    <small class="text-muted">
                                                        <i class="bx bx-building me-1"></i>{{ $mouvement->lot->fournisseur->nom }}
                                                    </small>
                                                @endif
                                            </div>
                                            <div class="col-md-6 text-md-end">
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('mouvements.show', $mouvement) }}" class="btn btn-sm btn-outline-info">
                                                        <i class="bx bx-show me-1"></i>Détails
                                                    </a>
                                                    <a href="{{ route('mouvements.par-lot', $mouvement->lot) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="bx bx-history me-1"></i>Historique lot
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Ligne de connexion timeline -->
                        @if(!$loop->last)
                            <div class="timeline-line position-absolute" style="left: 21px; top: 50px; width: 2px; height: 50px; background-color: #d9dee3;"></div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-5">
                        <div class="d-flex flex-column align-items-center">
                            <i class="bx bx-time text-muted" style="font-size: 3rem;"></i>
                            <h5 class="text-muted mt-2">Aucun mouvement trouvé</h5>
                            <p class="text-muted">Aucun mouvement ne correspond aux critères de recherche.</p>
                        </div>
                    </div>
                @endforelse

                <!-- Pagination -->
                <div class="row mx-2">
                    <div class="col-sm-12 col-md-6">
                        <div class="dataTables_info">
                            Affichage de {{ $mouvements->firstItem() ?? 0 }} à {{ $mouvements->lastItem() ?? 0 }}
                            sur {{ $mouvements->total() }} mouvements
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6">
                        <div class="dataTables_paginate paging_simple_numbers">
                            {{ $mouvements->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function resetFilters() {
            window.location.href = '{{ route("mouvements.index") }}';
        }

        // Auto-submit du formulaire lors des changements de sélection
        document.querySelectorAll('#filterForm select').forEach(select => {
            select.addEventListener('change', function() {
                document.getElementById('filterForm').submit();
            });
        });

        // Animation des cartes de statistiques
        document.addEventListener('DOMContentLoaded', function() {
            const timelineItems = document.querySelectorAll('.timeline-item');
            timelineItems.forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateX(-20px)';
                setTimeout(() => {
                    item.style.transition = 'all 0.5s ease';
                    item.style.opacity = '1';
                    item.style.transform = 'translateX(0)';
                }, index * 100);
            });
        });
    </script>
    @endpush

    @push('styles')
    <style>
        .timeline-item {
            position: relative;
        }

        .timeline-icon {
            position: relative;
            z-index: 2;
        }

        .timeline-content {
            position: relative;
            z-index: 1;
        }

        .timeline-line {
            z-index: 0;
        }

        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .btn-sm:hover {
            transform: translateY(-1px);
        }

        .avatar-sm {
            width: 2.5rem;
            height: 2.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .badge {
            font-size: 0.75rem;
        }

        .timeline-item:last-child .timeline-line {
            display: none;
        }

        /* Animation timeline */
        .timeline-item {
            opacity: 0;
            transform: translateX(-20px);
            transition: all 0.5s ease;
        }

        .timeline-item.visible {
            opacity: 1;
            transform: translateX(0);
        }
    </style>
    @endpush
@endsection
