@extends('layouts.sneat')

@section('title', 'Test du Layout Sneat')

@section('page-header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Test /</span> Layout Sneat
        </h4>
        <p class="text-muted">Page de test pour valider l'intégration du template Sneat avec Laravel</p>
    </div>
    <div>
        <button type="button" class="btn btn-primary">
            <i class="bx bx-plus me-2"></i>Action principale
        </button>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <!-- Cards de test -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <div class="avatar-initial bg-label-primary rounded">
                            <i class="bx bx-capsule"></i>
                        </div>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Médicaments</span>
                <h3 class="card-title mb-2">1,250</h3>
                <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> +15.2%</small>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <div class="avatar-initial bg-label-success rounded">
                            <i class="bx bx-cart"></i>
                        </div>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Ventes du jour</span>
                <h3 class="card-title mb-2">85</h3>
                <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> +8.5%</small>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <div class="avatar-initial bg-label-warning rounded">
                            <i class="bx bx-package"></i>
                        </div>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Stock total</span>
                <h3 class="card-title mb-2">€45,250</h3>
                <small class="text-warning fw-semibold"><i class="bx bx-down-arrow-alt"></i> -2.1%</small>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <div class="avatar-initial bg-label-danger rounded">
                            <i class="bx bx-bell"></i>
                        </div>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Alertes</span>
                <h3 class="card-title mb-2">12</h3>
                <small class="text-danger fw-semibold"><i class="bx bx-up-arrow-alt"></i> +3 nouvelles</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Test des composants -->
    <div class="col-md-6 col-lg-4 col-xl-4 order-0 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between pb-0">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Test des boutons</h5>
                </div>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-primary">Primary</button>
                    <button type="button" class="btn btn-secondary">Secondary</button>
                    <button type="button" class="btn btn-success">Success</button>
                    <button type="button" class="btn btn-danger">Danger</button>
                    <button type="button" class="btn btn-warning">Warning</button>
                    <button type="button" class="btn btn-info">Info</button>
                </div>
                <hr>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-outline-primary">Outline Primary</button>
                    <button type="button" class="btn btn-outline-success">Outline Success</button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4 order-1 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between pb-0">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Test des alerts</h5>
                </div>
            </div>
            <div class="card-body">
                <div class="alert alert-primary" role="alert">
                    Alert primary - Test de l'affichage des alertes
                </div>
                <div class="alert alert-success" role="alert">
                    Alert success - Opération réussie
                </div>
                <div class="alert alert-warning" role="alert">
                    Alert warning - Attention requise
                </div>
                <div class="alert alert-danger" role="alert">
                    Alert danger - Erreur détectée
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4 order-2 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between pb-0">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Test des badges</h5>
                </div>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge bg-primary">Primary</span>
                    <span class="badge bg-secondary">Secondary</span>
                    <span class="badge bg-success">Success</span>
                    <span class="badge bg-danger">Danger</span>
                    <span class="badge bg-warning">Warning</span>
                    <span class="badge bg-info">Info</span>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-label-primary">Label Primary</span>
                    <span class="badge bg-label-success">Label Success</span>
                    <span class="badge bg-label-warning">Label Warning</span>
                    <span class="badge bg-label-danger">Label Danger</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Test du tableau -->
    <div class="col-12">
        <div class="card">
            <h5 class="card-header">Test du tableau Sneat</h5>
            <div class="table-responsive text-nowrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nom du médicament</th>
                            <th>DCI</th>
                            <th>Stock</th>
                            <th>Prix</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <tr>
                            <td>
                                <i class="fab fa-angular fa-lg text-danger me-3"></i>
                                <strong>Paracétamol 500mg</strong>
                            </td>
                            <td>Paracétamol</td>
                            <td>
                                <span class="badge bg-label-success me-1">150</span>
                            </td>
                            <td>€2.50</td>
                            <td>
                                <span class="badge bg-label-primary">En stock</span>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="#"><i class="bx bx-edit-alt me-1"></i> Modifier</a>
                                        <a class="dropdown-item" href="#"><i class="bx bx-trash me-1"></i> Supprimer</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <i class="fab fa-react fa-lg text-info me-3"></i>
                                <strong>Amoxicilline 1g</strong>
                            </td>
                            <td>Amoxicilline</td>
                            <td>
                                <span class="badge bg-label-warning me-1">25</span>
                            </td>
                            <td>€8.90</td>
                            <td>
                                <span class="badge bg-label-warning">Stock faible</span>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="#"><i class="bx bx-edit-alt me-1"></i> Modifier</a>
                                        <a class="dropdown-item" href="#"><i class="bx bx-trash me-1"></i> Supprimer</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <i class="fab fa-vuejs fa-lg text-success me-3"></i>
                                <strong>Doliprane 1000mg</strong>
                            </td>
                            <td>Paracétamol</td>
                            <td>
                                <span class="badge bg-label-danger me-1">0</span>
                            </td>
                            <td>€3.20</td>
                            <td>
                                <span class="badge bg-label-danger">Rupture</span>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="#"><i class="bx bx-edit-alt me-1"></i> Modifier</a>
                                        <a class="dropdown-item" href="#"><i class="bx bx-trash me-1"></i> Supprimer</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('vendor-css')
<!-- Vendor CSS pour cette page spécifique -->
@endpush

@push('page-css')
<style>
    .test-section {
        margin-bottom: 2rem;
    }
</style>
@endpush

@push('vendor-js')
<!-- Vendor JS pour cette page spécifique -->
@endpush

@push('page-js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page de test Sneat chargée avec succès!');
    
    // Test des tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endpush
