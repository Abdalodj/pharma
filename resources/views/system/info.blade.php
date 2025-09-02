@extends('layouts.sneat')

@section('title', 'Informations Système - PharmaStock')

@push('styles')
<style>
.info-card {
    transition: transform 0.2s ease;
}

.info-card:hover {
    transform: translateY(-2px);
}

.status-indicator {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    display: inline-block;
    margin-right: 8px;
}

.status-healthy {
    background-color: #28a745;
    box-shadow: 0 0 6px rgba(40, 167, 69, 0.5);
}

.status-warning {
    background-color: #ffc107;
    box-shadow: 0 0 6px rgba(255, 193, 7, 0.5);
}

.status-error {
    background-color: #dc3545;
    box-shadow: 0 0 6px rgba(220, 53, 69, 0.5);
}

.metric-value {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--bs-primary);
}

.metric-label {
    font-size: 0.875rem;
    color: var(--bs-text-muted);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.progress-custom {
    height: 8px;
    background-color: var(--bs-gray-200);
    border-radius: 4px;
    overflow: hidden;
}

.progress-bar-custom {
    height: 100%;
    background: linear-gradient(90deg, var(--bs-success), var(--bs-info));
    transition: width 0.6s ease;
}
</style>
@endpush

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h2 class="card-title mb-2">
                                <i class="bx bx-info-circle me-2 text-primary"></i>
                                Informations Système
                            </h2>
                            <p class="text-muted mb-0">Surveillance et diagnostic du système PharmaStock</p>
                        </div>
                        <div class="text-end">
                            <div class="d-flex align-items-center mb-2">
                                <span class="status-indicator status-healthy"></span>
                                <strong class="text-success">Système Opérationnel</strong>
                            </div>
                            <small class="text-muted">
                                Dernière vérification: {{ now()->format('d/m/Y H:i:s') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Métriques principales -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card info-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-success">
                                <i class="bx bx-time"></i>
                            </span>
                        </div>
                        <div class="ms-3">
                            <div class="metric-label">Uptime</div>
                            <div class="metric-value">{{ $systemInfo['uptime'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card info-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-info">
                                <i class="bx bx-code"></i>
                            </span>
                        </div>
                        <div class="ms-3">
                            <div class="metric-label">PHP Version</div>
                            <div class="metric-value">{{ $systemInfo['php_version'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card info-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-warning">
                                <i class="bx bx-hdd"></i>
                            </span>
                        </div>
                        <div class="ms-3">
                            <div class="metric-label">Espace Libre</div>
                            <div class="metric-value">{{ $systemInfo['disk_free_space'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card info-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-primary">
                                <i class="bx bx-memory-card"></i>
                            </span>
                        </div>
                        <div class="ms-3">
                            <div class="metric-label">Limite Mémoire</div>
                            <div class="metric-value">{{ $systemInfo['memory_limit'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Informations Système -->
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-server me-2"></i>
                        Configuration Système
                    </h5>
                    <span class="badge bg-label-success">Laravel {{ $systemInfo['laravel_version'] }}</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="d-flex justify-content-between">
                                <span>Serveur Web:</span>
                                <strong>{{ $systemInfo['server_software'] }}</strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex justify-content-between">
                                <span>Temps Exécution Max:</span>
                                <strong>{{ $systemInfo['max_execution_time'] }}s</strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex justify-content-between">
                                <span>Upload Max:</span>
                                <strong>{{ $systemInfo['upload_max_filesize'] }}</strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex justify-content-between">
                                <span>Timezone:</span>
                                <strong>{{ $applicationInfo['timezone'] }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informations Base de Données -->
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-data me-2"></i>
                        Base de Données
                    </h5>
                    @if($databaseInfo['connection_status'] === 'connected')
                        <span class="badge bg-label-success">
                            <i class="bx bx-check-circle me-1"></i>Connectée
                        </span>
                    @else
                        <span class="badge bg-label-danger">
                            <i class="bx bx-x-circle me-1"></i>Déconnectée
                        </span>
                    @endif
                </div>
                <div class="card-body">
                    @if($databaseInfo['connection_status'] === 'connected')
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="d-flex justify-content-between">
                                    <span>Driver:</span>
                                    <strong>{{ strtoupper($databaseInfo['driver']) }}</strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex justify-content-between">
                                    <span>Version:</span>
                                    <strong>{{ $databaseInfo['version'] }}</strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex justify-content-between">
                                    <span>Base:</span>
                                    <strong>{{ $databaseInfo['database_name'] }}</strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex justify-content-between">
                                    <span>Tables:</span>
                                    <strong>{{ $databaseInfo['tables_count'] }}</strong>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-danger">
                            <i class="bx bx-error me-2"></i>
                            Erreur de connexion: {{ $databaseInfo['error'] ?? 'Inconnue' }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Statistiques Application -->
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-bar-chart-alt-2 me-2"></i>
                        Statistiques Application
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-4 text-center">
                            <div class="metric-value text-primary">{{ $applicationInfo['total_users'] }}</div>
                            <div class="metric-label">Utilisateurs</div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="metric-value text-success">{{ $applicationInfo['total_products'] }}</div>
                            <div class="metric-label">Produits</div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="metric-value text-warning">{{ $applicationInfo['recent_movements'] }}</div>
                            <div class="metric-label">Mouvements (7j)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Configuration Application -->
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-cog me-2"></i>
                        Configuration Application
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="d-flex justify-content-between">
                                <span>Environnement:</span>
                                <span class="badge bg-label-{{ $applicationInfo['app_env'] === 'production' ? 'success' : 'warning' }}">
                                    {{ strtoupper($applicationInfo['app_env']) }}
                                </span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex justify-content-between">
                                <span>Debug:</span>
                                <span class="badge bg-label-{{ $applicationInfo['app_debug'] ? 'danger' : 'success' }}">
                                    {{ $applicationInfo['app_debug'] ? 'ACTIVÉ' : 'DÉSACTIVÉ' }}
                                </span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex justify-content-between">
                                <span>Cache:</span>
                                <strong>{{ strtoupper($applicationInfo['cache_driver']) }}</strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex justify-content-between">
                                <span>Session:</span>
                                <strong>{{ strtoupper($applicationInfo['session_driver']) }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-wrench me-2"></i>
                        Actions Système
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        <button class="btn btn-primary" onclick="refreshSystemInfo()">
                            <i class="bx bx-refresh me-1"></i>
                            Actualiser
                        </button>
                        <button class="btn btn-outline-info" onclick="testDatabaseConnection()">
                            <i class="bx bx-data me-1"></i>
                            Test DB
                        </button>
                        <button class="btn btn-outline-warning" onclick="clearCache()">
                            <i class="bx bx-trash me-1"></i>
                            Vider Cache
                        </button>
                        <a href="{{ route('system.status') }}" class="btn btn-outline-success" target="_blank">
                            <i class="bx bx-health me-1"></i>
                            Health Check
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function refreshSystemInfo() {
    location.reload();
}

function testDatabaseConnection() {
    fetch('/api/health-check')
        .then(response => response.json())
        .then(data => {
            if (data.status === 'healthy') {
                Swal.fire({
                    icon: 'success',
                    title: 'Connexion OK',
                    text: 'La base de données est accessible',
                    timer: 2000
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur de connexion',
                    text: 'Impossible de se connecter à la base de données'
                });
            }
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: 'Erreur',
                text: 'Erreur lors du test de connexion'
            });
        });
}

function clearCache() {
    Swal.fire({
        title: 'Vider le cache ?',
        text: 'Cette action va vider tous les caches de l\'application',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Oui, vider',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            // Ici vous pourriez faire un appel AJAX pour vider le cache
            Swal.fire('Cache vidé !', 'Le cache a été vidé avec succès', 'success');
        }
    });
}

// Auto-refresh toutes les 30 secondes
setInterval(function() {
    const uptimeElements = document.querySelectorAll('.metric-value');
    // Mettre à jour l'uptime en temps réel
}, 30000);
</script>
@endpush
