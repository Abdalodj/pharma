@extends('layouts.sneat')

@section('title', 'Vue d\'ensemble du Stock')

@section('content')
    <!-- Content Header -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-12 mb-4 order-0">
                <div class="card">
                    <div class="d-flex align-items-end row">
                        <div class="col-sm-7">
                            <div class="card-body">
                                <h5 class="card-title text-primary">📊 Vue d'ensemble du Stock</h5>
                                <p class="mb-4">Surveillez l'état actuel de votre stock avec des indicateurs visuels avancés et des alertes intelligentes.</p>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('mouvements.index') }}" class="btn btn-outline-primary">
                                        <i class="bx bx-history me-2"></i>Historique
                                    </a>
                                    <button class="btn btn-success" onclick="exportStockCsv()">
                                        <i class="bx bx-download me-2"></i>Exporter CSV
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-5 text-center text-sm-left">
                            <div class="card-body pb-0 px-0 px-md-4">
                                <img src="{{ asset('assets/sneat/img/illustrations/man-with-laptop-light.png') }}" height="140" alt="Stock management" data-app-dark-img="illustrations/man-with-laptop-dark.png" data-app-light-img="illustrations/man-with-laptop-light.png">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques globales -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <i class="bx bx-package rounded bg-primary text-white p-2"></i>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Total Lots en Stock</span>
                        <h3 class="card-title mb-2">{{ number_format($statistiques['total_lots']) }}</h3>
                        <small class="text-success fw-semibold">
                            <i class="bx bx-up-arrow-alt"></i> {{ number_format($statistiques['total_produits']) }} produits
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <i class="bx bx-euro rounded bg-success text-white p-2"></i>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Valeur du Stock</span>
                        <h3 class="card-title mb-2">{{ number_format($statistiques['valeur_totale'], 2, ',', ' ') }} €</h3>
                        <small class="text-success fw-semibold">
                            <i class="bx bx-trending-up"></i> Inventaire total
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <i class="bx bx-error-circle rounded bg-warning text-white p-2"></i>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Stock Critique</span>
                        <h3 class="card-title mb-2 text-warning">{{ number_format($statistiques['stock_critique']) }}</h3>
                        <small class="text-warning fw-semibold">
                            <i class="bx bx-error-alt"></i> Lots sous seuil
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <i class="bx bx-time-five rounded bg-danger text-white p-2"></i>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Expiration Proche</span>
                        <h3 class="card-title mb-2 text-danger">{{ number_format($statistiques['expiration_proche']) }}</h3>
                        <small class="text-danger fw-semibold">
                            <i class="bx bx-calendar-exclamation"></i> < 30 jours
                        </small>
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

        <!-- Filtres et Actions -->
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
                <form method="GET" action="{{ route('stock.vue-ensemble') }}" id="filterForm">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Recherche</label>
                            <input type="text" name="search" class="form-control" placeholder="Produit, code, lot..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Catégorie</label>
                            <select name="category_id" class="form-select">
                                <option value="">Toutes</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Fournisseur</label>
                            <select name="fournisseur_id" class="form-select">
                                <option value="">Tous</option>
                                @foreach($fournisseurs as $fournisseur)
                                    <option value="{{ $fournisseur->id }}" {{ request('fournisseur_id') == $fournisseur->id ? 'selected' : '' }}>
                                        {{ $fournisseur->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Statut Stock</label>
                            <select name="statut_stock" class="form-select">
                                <option value="">Tous</option>
                                <option value="critique" {{ request('statut_stock') == 'critique' ? 'selected' : '' }}>Critique</option>
                                <option value="normal" {{ request('statut_stock') == 'normal' ? 'selected' : '' }}>Normal</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Expiration</label>
                            <select name="expiration" class="form-select">
                                <option value="">Toutes dates</option>
                                <option value="expire_tres_bientot" {{ request('expiration') == 'expire_tres_bientot' ? 'selected' : '' }}>< 7 jours</option>
                                <option value="expire_bientot" {{ request('expiration') == 'expire_bientot' ? 'selected' : '' }}>< 30 jours</option>
                                <option value="expire" {{ request('expiration') == 'expire' ? 'selected' : '' }}>Expirés</option>
                            </select>
                        </div>
                        <div class="col-md-1 mb-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bx bx-search me-1"></i>Filtrer
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tableau des lots en stock -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bx bx-table me-2"></i>État du Stock par Lot
                </h5>
                <div class="d-flex gap-2">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bx bx-sort me-1"></i>Trier par
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['order_by' => 'date_peremption', 'order_direction' => 'asc']) }}">Date expiration ↑</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['order_by' => 'produit', 'order_direction' => 'asc']) }}">Produit A-Z</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['order_by' => 'stock', 'order_direction' => 'desc']) }}">Stock ↓</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['order_by' => 'valeur', 'order_direction' => 'desc']) }}">Valeur ↓</a></li>
                        </ul>
                    </div>
                    <button class="btn btn-outline-success btn-sm" onclick="exportStockCsv()">
                        <i class="bx bx-download me-1"></i>CSV
                    </button>
                </div>
            </div>

            <div class="card-datatable table-responsive">
                <table class="table border-top">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Lot</th>
                            <th>Fournisseur</th>
                            <th>Stock</th>
                            <th>Prix Unitaire</th>
                            <th>Valeur</th>
                            <th>Date Expiration</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lots as $lot)
                        <tr class="{{ $lot->date_peremption < now() ? 'table-danger' : ($lot->date_peremption <= now()->addDays(30) ? 'table-warning' : '') }}">
                            <td>
                                <div class="d-flex flex-column">
                                    <h6 class="mb-0">{{ $lot->produit->nom }}</h6>
                                    <small class="text-muted">{{ $lot->produit->code_produit }}</small>
                                    @if($lot->produit->category)
                                        <span class="badge bg-label-primary badge-sm">{{ $lot->produit->category->nom }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="fw-medium">{{ $lot->numero_lot }}</span>
                            </td>
                            <td>
                                @if($lot->fournisseur)
                                    <span class="text-muted">{{ $lot->fournisseur->nom }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="fw-semibold {{ $lot->quantite_actuelle <= $lot->produit->seuil_minimum ? 'text-danger' : 'text-success' }}">
                                        {{ number_format($lot->quantite_actuelle) }}
                                    </span>
                                    @if($lot->produit->unite_mesure)
                                        <small class="text-muted ms-1">{{ $lot->produit->unite_mesure }}</small>
                                    @endif
                                </div>
                                @if($lot->quantite_actuelle <= $lot->produit->seuil_minimum)
                                    <small class="text-danger">⚠️ Sous seuil ({{ $lot->produit->seuil_minimum }})</small>
                                @endif
                            </td>
                            <td>
                                @if($lot->prix_achat_unitaire)
                                    <span class="fw-medium">{{ number_format($lot->prix_achat_unitaire, 2, ',', ' ') }} €</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($lot->prix_achat_unitaire)
                                    <span class="fw-medium text-success">{{ number_format($lot->quantite_actuelle * $lot->prix_achat_unitaire, 2, ',', ' ') }} €</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($lot->date_peremption)
                                    <div class="d-flex flex-column">
                                        <span class="{{ $lot->date_peremption < now() ? 'text-danger fw-bold' : ($lot->date_peremption <= now()->addDays(30) ? 'text-warning fw-medium' : 'text-muted') }}">
                                            {{ $lot->date_peremption->format('d/m/Y') }}
                                        </span>
                                        <small class="text-muted">
                                            @if($lot->date_peremption < now())
                                                Expiré depuis {{ $lot->date_peremption->diffForHumans() }}
                                            @else
                                                {{ $lot->date_peremption->diffForHumans() }}
                                            @endif
                                        </small>
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($lot->date_peremption < now())
                                    <span class="badge bg-danger">Expiré</span>
                                @elseif($lot->date_peremption <= now()->addDays(7))
                                    <span class="badge bg-danger">Expire bientôt</span>
                                @elseif($lot->date_peremption <= now()->addDays(30))
                                    <span class="badge bg-warning">À surveiller</span>
                                @elseif($lot->quantite_actuelle <= $lot->produit->seuil_minimum)
                                    <span class="badge bg-warning">Stock faible</span>
                                @else
                                    <span class="badge bg-success">Normal</span>
                                @endif
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('lots.show', $lot) }}">
                                            <i class="bx bx-show me-2 text-info"></i> Voir détails
                                        </a>
                                        <a class="dropdown-item" href="{{ route('mouvements.par-lot', $lot) }}">
                                            <i class="bx bx-history me-2 text-primary"></i> Historique
                                        </a>
                                        @if(Auth::user()->isGerante())
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="{{ route('lots.edit', $lot) }}">
                                            <i class="bx bx-edit me-2 text-warning"></i> Modifier
                                        </a>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="bx bx-package text-muted" style="font-size: 3rem;"></i>
                                    <h5 class="text-muted mt-2">Aucun lot en stock</h5>
                                    <p class="text-muted">Aucun lot ne correspond aux critères de recherche.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="row mx-2">
                    <div class="col-sm-12 col-md-6">
                        <div class="dataTables_info">
                            Affichage de {{ $lots->firstItem() ?? 0 }} à {{ $lots->lastItem() ?? 0 }}
                            sur {{ $lots->total() }} lots
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6">
                        <div class="dataTables_paginate paging_simple_numbers">
                            {{ $lots->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function resetFilters() {
            window.location.href = '{{ route("stock.vue-ensemble") }}';
        }

        function exportStockCsv() {
            // Récupérer les paramètres de filtre actuels
            const params = new URLSearchParams(window.location.search);
            const exportUrl = '{{ route("stock.export.csv") }}?' + params.toString();
            window.location.href = exportUrl;
        }

        // Auto-submit du formulaire lors des changements de sélection
        document.querySelectorAll('#filterForm select').forEach(select => {
            select.addEventListener('change', function() {
                document.getElementById('filterForm').submit();
            });
        });

        // Animation des cartes de statistiques
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
    @endpush

    @push('styles')
    <style>
        .table-warning td {
            background-color: rgba(255, 193, 7, 0.1) !important;
        }

        .table-danger td {
            background-color: rgba(220, 53, 69, 0.1) !important;
        }

        .badge-sm {
            font-size: 0.7rem;
            padding: 0.25rem 0.5rem;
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

        .dropdown-menu {
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            transform: translateX(2px);
            transition: all 0.2s ease;
        }
    </style>
    @endpush
@endsection
