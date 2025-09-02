@extends('layouts.app')

@section('title', 'Configuration Système')

@section('content')
<div class="container-fluid py-4">
    <!-- Header avec breadcrumb -->
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item active">Configuration</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-cogs me-2 text-primary"></i>
                        Configuration Système
                    </h1>
                    <p class="text-muted mb-0">Gérez les paramètres de votre pharmacie</p>
                </div>
                <div>
                    <button type="button"
                            class="btn btn-outline-secondary me-2"
                            onclick="clearCache()"
                            data-bs-toggle="tooltip"
                            title="Vider le cache des paramètres">
                        <i class="fas fa-sync-alt me-1"></i>
                        Vider le cache
                    </button>
                    <a href="{{ route('parametres.export') }}"
                       class="btn btn-outline-info"
                       data-bs-toggle="tooltip"
                       title="Exporter la configuration">
                        <i class="fas fa-download me-1"></i>
                        Exporter
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Alertes -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Cards par catégorie -->
    <div class="row">
        @foreach($categories as $cle => $info)
            @if(isset($parametres[$cle]) && $parametres[$cle]->count() > 0)
            <div class="col-xl-6 col-lg-6 col-md-12 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-header bg-{{ $info['couleur'] }} text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title mb-0">
                                    <i class="{{ $info['icone'] }} me-2"></i>
                                    {{ $info['nom'] }}
                                </h5>
                                <small class="opacity-75">{{ $info['description'] }}</small>
                            </div>
                            <span class="badge bg-white text-{{ $info['couleur'] }}">
                                {{ $parametres[$cle]->count() }} paramètres
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Aperçu des paramètres -->
                        <div class="mb-3">
                            @foreach($parametres[$cle]->take(3) as $parametre)
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted small">{{ $parametre->libelle }}</span>
                                <span class="fw-medium small">
                                    @if($parametre->type === 'bool')
                                        <span class="badge bg-{{ $parametre->valeur_formatee ? 'success' : 'secondary' }}">
                                            {{ $parametre->valeur_formatee ? 'Activé' : 'Désactivé' }}
                                        </span>
                                    @else
                                        {{ Str::limit($parametre->valeur_formatee, 20) }}
                                    @endif
                                </span>
                            </div>
                            @endforeach

                            @if($parametres[$cle]->count() > 3)
                            <div class="text-center pt-2">
                                <small class="text-muted">
                                    et {{ $parametres[$cle]->count() - 3 }} autre(s) paramètre(s)...
                                </small>
                            </div>
                            @endif
                        </div>

                        <!-- Actions -->
                        <div class="d-flex gap-2">
                            <a href="{{ route('parametres.categorie', $cle) }}"
                               class="btn btn-{{ $info['couleur'] }} btn-sm flex-fill">
                                <i class="fas fa-edit me-1"></i>
                                Configurer
                            </a>
                            @if($cle === 'alertes')
                            <a href="{{ route('alertes.index') }}"
                               class="btn btn-outline-{{ $info['couleur'] }} btn-sm"
                               data-bs-toggle="tooltip"
                               title="Voir les alertes actives">
                                <i class="fas fa-bell"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif
        @endforeach
    </div>

    <!-- Informations système -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2 text-info"></i>
                        Informations Système
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center">
                                <div class="h4 text-primary mb-1">{{ $parametres->flatten()->count() }}</div>
                                <div class="small text-muted">Paramètres configurables</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <div class="h4 text-success mb-1">{{ count($categories) }}</div>
                                <div class="small text-muted">Catégories disponibles</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <div class="h4 text-info mb-1">
                                    @if(isset($parametres['systeme']))
                                        {{ $parametres['systeme']->where('cle', 'systeme.version')->first()?->valeur ?? 'N/A' }}
                                    @else
                                        N/A
                                    @endif
                                </div>
                                <div class="small text-muted">Version système</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <div class="h4 text-warning mb-1">
                                    {{ now()->format('d/m/Y') }}
                                </div>
                                <div class="small text-muted">Dernière connexion</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Initialiser les tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

// Fonction pour vider le cache
function clearCache() {
    fetch('{{ route("parametres.clear-cache") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Toast success
            showToast('success', data.message);
        } else {
            showToast('error', data.message);
        }
    })
    .catch(error => {
        showToast('error', 'Erreur lors du vidage du cache');
    });
}

// Fonction pour afficher des toasts
function showToast(type, message) {
    const toastContainer = document.getElementById('toast-container') || createToastContainer();

    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0`;
    toast.setAttribute('role', 'alert');

    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}-circle me-2"></i>
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;

    toastContainer.appendChild(toast);
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();

    // Nettoyer après disparition
    toast.addEventListener('hidden.bs.toast', () => {
        toast.remove();
    });
}

function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toast-container';
    container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
    document.body.appendChild(container);
    return container;
}
</script>
@endpush
@endsection
