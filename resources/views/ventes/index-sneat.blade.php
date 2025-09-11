@extends('layouts.sneat')

@section('title', 'Historique des Ventes')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Header -->
        <div class="row">
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="d-flex align-items-end row">
                        <div class="col-sm-7">
                            <div class="card-body">
                                <h5 class="card-title text-primary">📈 Historique des Ventes</h5>
                                <p class="mb-4">Suivi complet de toutes les transactions et analyses des performances commerciales.</p>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('ventes.caisse') }}" class="btn btn-primary">
                                        <i class="bx bx-cash me-2"></i>Interface Caisse
                                    </a>
                                    <a href="{{ route('ventes.create') }}" class="btn btn-outline-primary">
                                        <i class="bx bx-plus me-2"></i>Nouvelle Vente
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-5 text-center text-sm-left">
                            <div class="card-body pb-0 px-0 px-md-4">
                                <img src="{{ asset('assets/sneat/img/illustrations/man-with-laptop-light.png') }}" height="140" alt="Ventes" data-app-dark-img="illustrations/man-with-laptop-dark.png" data-app-light-img="illustrations/man-with-laptop-light.png">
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

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible" role="alert">
                <i class="bx bx-error-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Statistiques -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <i class="bx bx-receipt rounded bg-primary text-white p-2"></i>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Total Ventes</span>
                        <h3 class="card-title mb-2">{{ number_format($ventes->total()) }}</h3>
                        <small class="text-success fw-semibold">
                            <i class="bx bx-trending-up"></i> Toutes périodes
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <i class="bx bx-calendar rounded bg-success text-white p-2"></i>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Ce Mois</span>
                        <h3 class="card-title mb-2 text-success">{{ $ventes->where('created_at', '>=', now()->startOfMonth())->count() }}</h3>
                        <small class="text-success fw-semibold">
                            <i class="bx bx-up-arrow-alt"></i> {{ number_format($ventes->where('created_at', '>=', now()->startOfMonth())->sum('valeur_totale'), 2) }} €
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <i class="bx bx-time rounded bg-info text-white p-2"></i>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Aujourd'hui</span>
                        <h3 class="card-title mb-2 text-info">{{ $ventes->where('created_at', '>=', now()->startOfDay())->count() }}</h3>
                        <small class="text-info fw-semibold">
                            <i class="bx bx-money"></i> {{ number_format($ventes->where('created_at', '>=', now()->startOfDay())->sum('valeur_totale'), 2) }} €
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <i class="bx bx-trending-up rounded bg-warning text-white p-2"></i>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Moyenne/Vente</span>
                        @php
                            $moyenne = $ventes->count() > 0 ? $ventes->sum('valeur_totale') / $ventes->count() : 0;
                        @endphp
                        <h3 class="card-title mb-2 text-warning">{{ number_format($moyenne, 2) }} €</h3>
                        <small class="text-warning fw-semibold">
                            <i class="bx bx-calculator"></i> Panier moyen
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtres et recherche -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bx bx-filter me-2"></i>Filtres
                </h5>
                <button class="btn btn-outline-secondary btn-sm" onclick="resetFilters()">
                    <i class="bx bx-reset me-1"></i>Réinitialiser
                </button>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('ventes.index') }}" id="filterForm">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Recherche</label>
                            <input type="text" name="search" class="form-control" placeholder="Référence, produit..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Date début</label>
                            <input type="date" name="date_debut" class="form-control" value="{{ request('date_debut') }}">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Date fin</label>
                            <input type="date" name="date_fin" class="form-control" value="{{ request('date_fin') }}">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Montant min</label>
                            <input type="number" name="montant_min" class="form-control" step="0.01" value="{{ request('montant_min') }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Utilisateur</label>
                            <select name="user_id" class="form-select">
                                <option value="">Tous les utilisateurs</option>
                                @foreach($users ?? [] as $user)
                                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-search me-1"></i>Filtrer
                            </button>
                            <!-- Export CSV sera ajouté dans une version future -->
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Liste des ventes -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bx bx-list-ul me-2"></i>Liste des Ventes
                </h5>
                <div class="d-flex gap-2">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bx bx-sort me-1"></i>Trier par
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'date_desc']) }}">Date ↓</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'date_asc']) }}">Date ↑</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'montant_desc']) }}">Montant ↓</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'montant_asc']) }}">Montant ↑</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Date/Heure</th>
                                <th>Référence</th>
                                <th>Produit</th>
                                <th class="text-center">Quantité</th>
                                <th class="text-end">Montant</th>
                                <th>Utilisateur</th>
                                <th>Notes</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ventes as $vente)
                                <tr>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-semibold">{{ $vente->date_mouvement->format('d/m/Y') }}</span>
                                            <small class="text-muted">{{ $vente->date_mouvement->format('H:i:s') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-primary">{{ $vente->reference_document }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-semibold">{{ $vente->lot->produit->nom ?? 'N/A' }}</span>
                                            <small class="text-muted">{{ $vente->lot->produit->code_produit ?? '' }}</small>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-label-info">{{ abs($vente->quantite) }}</span>
                                    </td>
                                    <td class="text-end">
                                        <span class="fw-bold text-success">{{ number_format($vente->valeur_totale, 2) }} €</span>
                                        @if($vente->prix_unitaire)
                                            <br><small class="text-muted">{{ number_format($vente->prix_unitaire, 2) }} €/u</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-xs me-2">
                                                <span class="avatar-initial rounded-circle bg-label-secondary">
                                                    {{ substr($vente->user->name ?? 'S', 0, 1) }}
                                                </span>
                                            </div>
                                            <span>{{ $vente->user->name ?? 'Système' }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        @if($vente->notes)
                                            <span class="text-muted small">{{ Str::limit($vente->notes, 30) }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="{{ route('mouvements.show', $vente) }}">
                                                    <i class="bx bx-show me-2"></i>Voir détails
                                                </a></li>
                                                <li><a class="dropdown-item" href="{{ route('mouvements.par-lot', $vente->lot) }}">
                                                    <i class="bx bx-history me-2"></i>Historique lot
                                                </a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item" href="#" onclick="imprimerRecu('{{ $vente->reference_document }}')">
                                                    <i class="bx bx-printer me-2"></i>Imprimer reçu
                                                </a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="d-flex flex-column align-items-center">
                                            <i class="bx bx-receipt text-muted" style="font-size: 3rem;"></i>
                                            <h5 class="text-muted mt-2">Aucune vente trouvée</h5>
                                            <p class="text-muted">Aucune vente ne correspond aux critères de recherche.</p>
                                            <a href="{{ route('ventes.caisse') }}" class="btn btn-primary">
                                                <i class="bx bx-plus me-2"></i>Créer une vente
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($ventes->count() > 0)
                    <div class="row mx-2 mb-3">
                        <div class="col-sm-12 col-md-6">
                            <div class="dataTables_info">
                                Affichage de {{ $ventes->firstItem() ?? 0 }} à {{ $ventes->lastItem() ?? 0 }}
                                sur {{ $ventes->total() }} ventes
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="dataTables_paginate paging_simple_numbers">
                                {{ $ventes->links() }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function resetFilters() {
            window.location.href = '{{ route("ventes.index") }}';
        }

        function imprimerRecu(reference) {
            // Logique d'impression du reçu
            alert('Impression du reçu pour: ' + reference);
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
        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .table-hover tbody tr:hover {
            background-color: rgba(67, 89, 113, 0.05);
        }

        .avatar-xs {
            width: 1.5rem;
            height: 1.5rem;
            font-size: 0.75rem;
        }

        .badge {
            font-size: 0.75rem;
        }
    </style>
    @endpush
@endsection
