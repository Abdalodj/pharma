@extends('layouts.sneat')

@section('title', 'Gestion des Produits')

@section('content')
    <!-- Content Header -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-12 mb-4 order-0">
                <div class="card">
                    <div class="d-flex align-items-end row">
                        <div class="col-sm-7">
                            <div class="card-body">
                                <h5 class="card-title text-primary">📦 Gestion des Produits</h5>
                                <p class="mb-4">Gérez votre catalogue de produits pharmaceutiques avec des outils modernes et performants.</p>
                                @if(Auth::user()->isGerante())
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('produits.create') }}" class="btn btn-primary">
                                            <i class="bx bx-plus me-2"></i>Nouveau Produit
                                        </a>
                                        <a href="{{ route('reports.products.export.csv') }}" class="btn btn-success">
                                            <i class="bx bx-download me-2"></i>Exporter CSV
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-sm-5 text-center text-sm-left">
                            <div class="card-body pb-0 px-0 px-md-4">
                                <img src="{{ asset('assets/sneat/img/illustrations/man-with-laptop-light.png') }}" height="140" alt="Gestion produits" data-app-dark-img="illustrations/man-with-laptop-dark.png" data-app-light-img="illustrations/man-with-laptop-light.png">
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

        <!-- Statistiques rapides -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <i class="bx bx-package rounded bg-primary text-white p-2"></i>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Total Produits</span>
                        <h3 class="card-title mb-2">{{ $totalProduits }}</h3>
                        <small class="text-success fw-semibold">
                            <i class="bx bx-up-arrow-alt"></i> Catalogue complet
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
                        <span class="fw-semibold d-block mb-1">Stock Faible</span>
                        <h3 class="card-title mb-2 text-warning">{{ $stockFaible }}</h3>
                        <small class="text-warning fw-semibold">
                            <i class="bx bx-error-alt"></i> Nécessite attention
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <i class="bx bx-check-circle rounded bg-success text-white p-2"></i>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Produits Actifs</span>
                        <h3 class="card-title mb-2 text-success">{{ $produitsActifs }}</h3>
                        <small class="text-success fw-semibold">
                            <i class="bx bx-check"></i> Disponibles
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <i class="bx bx-pause-circle rounded bg-secondary text-white p-2"></i>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Produits Inactifs</span>
                        <h3 class="card-title mb-2 text-muted">{{ $produitsInactifs }}</h3>
                        <small class="text-muted fw-semibold">
                            <i class="bx bx-pause"></i> Archivés
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau des produits -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bx bx-table me-2"></i>Liste des Produits
                </h5>
                <div class="d-flex gap-2">
                    <!-- Actions rapides -->
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bx bx-cog me-1"></i>Actions
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ route('produits.create') }}">
                                    <i class="bx bx-plus me-2"></i>Nouveau Produit
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <button class="dropdown-item" onclick="exportSelection('csv')">
                                    <i class="bx bx-download me-2"></i>Exporter CSV
                                </button>
                            </li>
                            <li>
                                <button class="dropdown-item" onclick="exportSelection('excel')">
                                    <i class="bx bx-file me-2"></i>Exporter Excel
                                </button>
                            </li>
                            <li>
                                <button class="dropdown-item" onclick="printTable()">
                                    <i class="bx bx-printer me-2"></i>Imprimer
                                </button>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <button class="dropdown-item" onclick="bulkActivate()">
                                    <i class="bx bx-check-circle me-2"></i>Activer sélection
                                </button>
                            </li>
                            <li>
                                <button class="dropdown-item" onclick="bulkDeactivate()">
                                    <i class="bx bx-pause-circle me-2"></i>Désactiver sélection
                                </button>
                            </li>
                        </ul>
                    </div>

                    <!-- Boutons filtres et refresh -->
                    <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#filterModal">
                        <i class="bx bx-filter me-1"></i>Filtres
                    </button>
                    <button class="btn btn-outline-primary btn-sm" onclick="refreshTable()">
                        <i class="bx bx-refresh me-1"></i>Actualiser
                    </button>

                    <!-- Bouton sélection multiple -->
                    <button class="btn btn-outline-info btn-sm" id="toggleSelection" onclick="toggleSelectionMode()">
                        <i class="bx bx-check-square me-1"></i>Sélection
                    </button>
                </div>
            </div>

            <div class="card-datatable table-responsive pt-0">
                <table id="produitsTable" class="datatables-basic table border-top">
                        <thead>
                            <tr>
                                <th class="selection-column" style="display: none;">
                                    <input type="checkbox" id="selectAll" class="form-check-input">
                                </th>
                                <th>Référence</th>
                                <th>Nom</th>
                                <th>Catégorie</th>
                                <th>Stock</th>
                                <th>Seuil Min.</th>
                                <th>Prix Achat</th>
                                <th>Prix Vente</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($produitsPagines as $produit)
                            <tr data-product-id="{{ $produit->id }}">
                                <td class="selection-column" style="display: none;">
                                    <input type="checkbox" name="selected_products[]" value="{{ $produit->id }}" class="form-check-input product-checkbox">
                                </td>
                                <td>
                                    <span class="fw-medium">{{ $produit->code_produit ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <h6 class="mb-0">{{ $produit->nom }}</h6>
                                        @if($produit->dci)
                                            <small class="text-muted">DCI: {{ $produit->dci }}</small>
                                        @endif
                                        @if($produit->forme)
                                            <small class="text-muted">{{ $produit->forme }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($produit->category)
                                        <span class="badge bg-label-primary">{{ $produit->category->nom }}</span>
                                    @else
                                        <span class="badge bg-label-secondary">Non classé</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="fw-semibold {{ $produit->stock_total <= $produit->seuil_minimum ? 'text-danger' : 'text-success' }}">
                                            {{ $produit->stock_total }}
                                        </span>
                                        @if($produit->unite_mesure)
                                            <small class="text-muted ms-1">{{ $produit->unite_mesure }}</small>
                                        @endif
                                    </div>
                                    @if($produit->stock_total <= $produit->seuil_minimum)
                                        <i class="ti ti-alert-triangle text-warning"
                                           data-bs-toggle="tooltip"
                                           data-bs-placement="top"
                                           title="Stock faible - Réapprovisionnement recommandé"></i>
                                    @endif
                                    @if($produit->stock_total == 0)
                                        <i class="ti ti-alert-circle text-danger"
                                           data-bs-toggle="tooltip"
                                           data-bs-placement="top"
                                           title="Stock épuisé - Réapprovisionnement urgent"></i>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-muted">{{ $produit->seuil_minimum }}</span>
                                </td>
                                <td>
                                    @if($produit->prix_achat)
                                        <span class="fw-medium">{{ number_format($produit->prix_achat, 2, ',', ' ') }} €</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($produit->prix_vente)
                                        <span class="fw-medium text-success">{{ number_format($produit->prix_vente, 2, ',', ' ') }} €</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($produit->actif)
                                        <span class="badge bg-label-success">Actif</span>
                                    @else
                                        <span class="badge bg-label-secondary">Inactif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('produits.show', $produit) }}">
                                                <i class="bx bx-show me-2 text-info"></i> Voir détails
                                            </a>
                                            @if(Auth::user()->isGerante())
                                            <a class="dropdown-item" href="{{ route('produits.edit', $produit) }}">
                                                <i class="bx bx-edit me-2 text-warning"></i> Modifier
                                            </a>
                                            @endif
                                            <div class="dropdown-divider"></div>
                                            @if($produit->actif)
                                                <form action="{{ route('produits.bulk-action') }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="action" value="deactivate">
                                                    <input type="hidden" name="product_ids[]" value="{{ $produit->id }}">
                                                    <button type="submit" class="dropdown-item text-warning" onclick="return confirm('Désactiver ce produit ?')">
                                                        <i class="bx bx-pause-circle me-2"></i> Désactiver
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('produits.bulk-action') }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="action" value="activate">
                                                    <input type="hidden" name="product_ids[]" value="{{ $produit->id }}">
                                                    <button type="submit" class="dropdown-item text-success" onclick="return confirm('Activer ce produit ?')">
                                                        <i class="bx bx-check-circle me-2"></i> Activer
                                                    </button>
                                                </form>
                                            @endif
                                            @if(Auth::user()->isGerante())
                                            <div class="dropdown-divider"></div>
                                            <form action="{{ route('produits.destroy', $produit) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger" onclick="return confirm('⚠️ Êtes-vous sûr de vouloir supprimer définitivement ce produit ?\n\nCette action est irréversible !')">
                                                    <i class="bx bx-trash me-2"></i> Supprimer
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div class="row mx-2">
                        <div class="col-sm-12 col-md-6">
                            <div class="dataTables_info">
                                Affichage de {{ $produitsPagines->firstItem() ?? 0 }} à {{ $produitsPagines->lastItem() ?? 0 }}
                                sur {{ $produitsPagines->total() }} entrées
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="dataTables_paginate paging_simple_numbers">
                                {{ $produitsPagines->links() }}
                            </div>
                        </div>
                    </div>
            </div>

            <!-- Pagination personnalisée -->
            <div class="card-footer d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">
                        Affichage de {{ $produitsPagines->firstItem() ?? 0 }} à {{ $produitsPagines->lastItem() ?? 0 }}
                        sur {{ $produitsPagines->total() }} produits
                    </small>
                </div>
                <div>
                    {{ $produitsPagines->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de filtres -->
    <div class="modal fade" id="filterModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Filtres avancés</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="GET" action="{{ route('produits.index') }}">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Recherche</label>
                                <input type="text" name="search" class="form-control" placeholder="Nom, code produit..." value="{{ request('search') }}">
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label">Catégorie</label>
                                <select name="category_id" class="form-select">
                                    <option value="">Toutes les catégories</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label">Statut</label>
                                <select name="statut" class="form-select">
                                    <option value="">Tous</option>
                                    <option value="actif" {{ request('statut') == 'actif' ? 'selected' : '' }}>Actifs</option>
                                    <option value="inactif" {{ request('statut') == 'inactif' ? 'selected' : '' }}>Inactifs</option>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Niveau de stock</label>
                                <select name="stock" class="form-select">
                                    <option value="">Tous les niveaux</option>
                                    <option value="zero" {{ request('stock') == 'zero' ? 'selected' : '' }}>Stock épuisé</option>
                                    <option value="bas" {{ request('stock') == 'bas' ? 'selected' : '' }}>Stock faible</option>
                                    <option value="normal" {{ request('stock') == 'normal' ? 'selected' : '' }}>Stock normal</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                        <a href="{{ route('produits.index') }}" class="btn btn-outline-warning">Réinitialiser</a>
                        <button type="submit" class="btn btn-primary">Appliquer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Configuration DataTables
            if (typeof $.fn.DataTable !== 'undefined') {
                const table = $('#produitsTable').DataTable({
                    responsive: true,
                    pageLength: 15,
                    order: [[1, 'asc']], // Tri par nom
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json'
                    },
                    columnDefs: [
                        { orderable: false, targets: [8] }, // Colonne actions non triable
                        { searchable: false, targets: [8] },
                        {
                            targets: [3], // Colonne stock
                            render: function(data, type, row) {
                                if (type === 'display') {
                                    const stockValue = parseInt(data);
                                    const seuil = parseInt($(row).find('td:eq(4)').text()) || 0;
                                    let badgeClass = 'success';
                                    let icon = 'bx-check-circle';

                                    if (stockValue === 0) {
                                        badgeClass = 'danger';
                                        icon = 'bx-x-circle';
                                    } else if (stockValue <= seuil) {
                                        badgeClass = 'warning';
                                        icon = 'bx-error-circle';
                                    }

                                    return `<span class="badge bg-${badgeClass}"><i class="bx ${icon} me-1"></i>${data}</span>`;
                                }
                                return data;
                            }
                        }
                    ],
                    dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                    buttons: [
                        {
                            extend: 'collection',
                            className: 'btn btn-label-primary dropdown-toggle me-2',
                            text: '<i class="bx bx-export me-sm-1"></i> <span class="d-none d-sm-inline-block">Export</span>',
                            buttons: [
                                {
                                    extend: 'print',
                                    text: '<i class="bx bx-printer me-1" ></i>Imprimer',
                                    className: 'dropdown-item',
                                    title: 'Liste des Produits - PharmaStock',
                                    messageTop: 'Liste complète des produits pharmaceutiques'
                                },
                                {
                                    extend: 'csv',
                                    text: '<i class="bx bx-file me-1" ></i>CSV',
                                    className: 'dropdown-item',
                                    filename: 'produits_' + new Date().toISOString().slice(0,10)
                                },
                                {
                                    extend: 'excel',
                                    text: '<i class="bx bx-file-blank me-1"></i>Excel',
                                    className: 'dropdown-item',
                                    filename: 'produits_' + new Date().toISOString().slice(0,10),
                                    title: 'Liste des Produits - PharmaStock'
                                }
                            ]
                        }
                    ],
                    initComplete: function() {
                        // Animation des cartes de statistiques
                        $('.card-title').each(function(index) {
                            $(this).css('opacity', '0').delay(index * 100).animate({
                                opacity: 1
                            }, 500);
                        });
                    }
                });

                // Recherche en temps réel avec debouncing
                let searchTimeout;
                $('#produitsTable_filter input').off('keyup search input').on('keyup search input', function() {
                    clearTimeout(searchTimeout);
                    const searchTerm = this.value;
                    searchTimeout = setTimeout(function() {
                        table.search(searchTerm).draw();
                    }, 300);
                });
            }

            // Tooltips pour les informations supplémentaires
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });

        function refreshTable() {
            window.location.reload();
        }

        // Mode sélection multiple
        let selectionMode = false;

        function toggleSelectionMode() {
            selectionMode = !selectionMode;
            const selectionColumns = document.querySelectorAll('.selection-column');
            const toggleBtn = document.getElementById('toggleSelection');

            if (selectionMode) {
                selectionColumns.forEach(col => col.style.display = 'table-cell');
                toggleBtn.innerHTML = '<i class="bx bx-x me-1"></i>Annuler';
                toggleBtn.classList.remove('btn-outline-info');
                toggleBtn.classList.add('btn-outline-danger');

                // Afficher barre d'actions de sélection
                showSelectionBar();
            } else {
                selectionColumns.forEach(col => col.style.display = 'none');
                toggleBtn.innerHTML = '<i class="bx bx-check-square me-1"></i>Sélection';
                toggleBtn.classList.remove('btn-outline-danger');
                toggleBtn.classList.add('btn-outline-info');

                // Masquer barre d'actions et déselectionner tout
                hideSelectionBar();
                document.getElementById('selectAll').checked = false;
                document.querySelectorAll('.product-checkbox').forEach(cb => cb.checked = false);
            }
        }

        function showSelectionBar() {
            const existingBar = document.getElementById('selectionBar');
            if (existingBar) existingBar.remove();

            const selectionBar = document.createElement('div');
            selectionBar.id = 'selectionBar';
            selectionBar.className = 'alert alert-info d-flex justify-content-between align-items-center mb-3';
            selectionBar.innerHTML = `
                <div>
                    <i class="bx bx-info-circle me-2"></i>
                    <span id="selectedCount">0</span> produit(s) sélectionné(s)
                </div>
                <div class="btn-group" role="group">
                    <button class="btn btn-sm btn-success" onclick="bulkActivate()">
                        <i class="bx bx-check-circle me-1"></i>Activer
                    </button>
                    <button class="btn btn-sm btn-warning" onclick="bulkDeactivate()">
                        <i class="bx bx-pause-circle me-1"></i>Désactiver
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="bulkDelete()">
                        <i class="bx bx-trash me-1"></i>Supprimer
                    </button>
                </div>
            `;

            const cardBody = document.querySelector('.card-datatable');
            cardBody.parentNode.insertBefore(selectionBar, cardBody);
        }

        function hideSelectionBar() {
            const selectionBar = document.getElementById('selectionBar');
            if (selectionBar) selectionBar.remove();
        }

        function updateSelectedCount() {
            const selected = document.querySelectorAll('.product-checkbox:checked');
            const countElement = document.getElementById('selectedCount');
            if (countElement) {
                countElement.textContent = selected.length;
            }
        }

        // Gestion de la sélection
        document.addEventListener('change', function(e) {
            if (e.target && e.target.id === 'selectAll') {
                document.querySelectorAll('.product-checkbox').forEach(cb => {
                    cb.checked = e.target.checked;
                    // Mettre en évidence la ligne
                    const row = cb.closest('tr');
                    if (cb.checked) {
                        row.classList.add('selected');
                    } else {
                        row.classList.remove('selected');
                    }
                });
                updateSelectedCount();
            } else if (e.target && e.target.classList.contains('product-checkbox')) {
                // Mettre en évidence la ligne
                const row = e.target.closest('tr');
                if (e.target.checked) {
                    row.classList.add('selected');
                } else {
                    row.classList.remove('selected');
                }

                updateSelectedCount();

                // Mettre à jour le checkbox "Tout sélectionner"
                const allCheckboxes = document.querySelectorAll('.product-checkbox');
                const checkedCheckboxes = document.querySelectorAll('.product-checkbox:checked');
                const selectAllCheckbox = document.getElementById('selectAll');

                if (checkedCheckboxes.length === 0) {
                    selectAllCheckbox.indeterminate = false;
                    selectAllCheckbox.checked = false;
                } else if (checkedCheckboxes.length === allCheckboxes.length) {
                    selectAllCheckbox.indeterminate = false;
                    selectAllCheckbox.checked = true;
                } else {
                    selectAllCheckbox.indeterminate = true;
                    selectAllCheckbox.checked = false;
                }
            }
        });

        // Actions en lot
        function getSelectedProducts() {
            const selected = [];
            document.querySelectorAll('.product-checkbox:checked').forEach(cb => {
                selected.push(cb.value);
            });
            return selected;
        }

        function bulkActivate() {
            const selected = getSelectedProducts();
            if (selected.length === 0) {
                alert('Veuillez sélectionner au moins un produit.');
                return;
            }

            if (confirm(`Activer ${selected.length} produit(s) sélectionné(s) ?`)) {
                bulkAction('activate', selected);
            }
        }

        function bulkDeactivate() {
            const selected = getSelectedProducts();
            if (selected.length === 0) {
                alert('Veuillez sélectionner au moins un produit.');
                return;
            }

            if (confirm(`Désactiver ${selected.length} produit(s) sélectionné(s) ?`)) {
                bulkAction('deactivate', selected);
            }
        }

        function bulkDelete() {
            const selected = getSelectedProducts();
            if (selected.length === 0) {
                alert('Veuillez sélectionner au moins un produit.');
                return;
            }

            if (confirm(`⚠️ ATTENTION: Supprimer définitivement ${selected.length} produit(s) sélectionné(s) ?\n\nCette action est irréversible !`)) {
                bulkAction('delete', selected);
            }
        }

        function bulkAction(action, productIds) {
            const formData = new FormData();
            formData.append('action', action);
            formData.append('_token', '{{ csrf_token() }}');
            productIds.forEach(id => formData.append('product_ids[]', id));

            fetch('{{ route("produits.bulk-action") }}', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    alert('Erreur: ' + (data.message || 'Action impossible'));
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Une erreur est survenue');
            });
        }

        // Fonctions d'export
        function exportSelection(format) {
            const selected = getSelectedProducts();
            let url = '';

            if (format === 'csv') {
                url = '{{ route("produits.export.csv") }}';
            } else if (format === 'excel') {
                url = '{{ route("produits.export.excel") }}';
            }

            if (selected.length > 0) {
                // Export sélection
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = url;

                const tokenInput = document.createElement('input');
                tokenInput.type = 'hidden';
                tokenInput.name = '_token';
                tokenInput.value = '{{ csrf_token() }}';
                form.appendChild(tokenInput);

                selected.forEach(id => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'product_ids[]';
                    input.value = id;
                    form.appendChild(input);
                });

                document.body.appendChild(form);
                form.submit();
                document.body.removeChild(form);
            } else {
                // Export complet
                window.location.href = url;
            }
        }

        function printTable() {
            window.print();
        }

        // Animation pour les nouvelles entrées
        document.querySelectorAll('tbody tr').forEach((row, index) => {
            row.style.animationDelay = `${index * 0.05}s`;
            row.classList.add('fade-in');
        });
    </script>
    @endpush

    @push('styles')
    <style>
        .fade-in {
            animation: fadeInUp 0.5s ease forwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Animations pour les cartes de statistiques */
        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        /* Animation pour les badges de stock */
        .badge {
            transition: all 0.2s ease;
        }

        .badge:hover {
            transform: scale(1.05);
        }

        /* Style pour les indicateurs de stock */
        .ti-alert-triangle, .ti-alert-circle {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }

        .table-warning {
            background-color: rgba(255, 193, 7, 0.1) !important;
        }

        .card-datatable .dataTables_length {
            margin-top: 0.5rem;
        }

        .datatables-basic {
            border-collapse: separate;
            border-spacing: 0;
        }

        .datatables-basic td {
            border-top: 1px solid #d9dee3;
            transition: background-color 0.2s ease;
        }

        .datatables-basic tbody tr:hover td {
            background-color: #f8f9fa;
        }

        .datatables-basic thead th {
            border-bottom: 1px solid #d9dee3;
            font-weight: 600;
            color: #566a7f;
            background: linear-gradient(to bottom, #f8f9fa, #e9ecef);
        }

        /* Animation pour les boutons d'action */
        .btn-sm {
            transition: all 0.2s ease;
        }

        .btn-sm:hover {
            transform: translateY(-1px);
        }

        /* Styles pour la sélection */
        .selection-column {
            width: 40px;
            text-align: center;
        }

        .product-checkbox {
            cursor: pointer;
        }

        .product-checkbox:checked + * {
            background-color: rgba(105, 108, 255, 0.1);
        }

        #selectionBar {
            border-left: 4px solid #696cff;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Amélioration des boutons d'action */
        .btn-group .dropdown-menu {
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            border: 1px solid #e7eaf3;
        }

        .dropdown-item {
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            transform: translateX(2px);
        }

        .dropdown-item i {
            width: 16px;
            text-align: center;
        }

        /* Animation pour les boutons hover */
        .btn-sm:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        /* Style pour les lignes sélectionnées */
        tr.selected {
            background-color: rgba(105, 108, 255, 0.05);
        }

        tr.selected td {
            border-color: rgba(105, 108, 255, 0.2);
        }
    </style>
    @endpush
@endsection
