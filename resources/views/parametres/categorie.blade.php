@extends('layouts.app')

@section('title', $categorieInfo['nom'])

@section('content')
<div class="container-fluid py-4" x-data="parametreCategorie()">
    <!-- Header avec breadcrumb -->
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('parametres.index') }}">Configuration</a></li>
                    <li class="breadcrumb-item active">{{ $categorieInfo['nom'] }}</li>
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
                        <i class="{{ $categorieInfo['icone'] }} me-2 text-{{ $categorieInfo['couleur'] }}"></i>
                        {{ $categorieInfo['nom'] }}
                    </h1>
                    <p class="text-muted mb-0">{{ $categorieInfo['description'] }}</p>
                </div>
                <div>
                    <a href="{{ route('parametres.index') }}" class="btn btn-outline-secondary me-2">
                        <i class="fas fa-arrow-left me-1"></i>
                        Retour
                    </a>
                    <button type="button"
                            class="btn btn-{{ $categorieInfo['couleur'] }}"
                            @click="sauvegarderTout()">
                        <i class="fas fa-save me-1"></i>
                        Sauvegarder tout
                    </button>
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

    <!-- Formulaire de configuration -->
    <div class="row">
        <div class="col-12">
            <form method="POST" action="{{ route('parametres.update-categorie', $categorie) }}" x-ref="form">
                @csrf
                @method('PUT')

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-{{ $categorieInfo['couleur'] }} text-white">
                        <h5 class="card-title mb-0">
                            <i class="{{ $categorieInfo['icone'] }} me-2"></i>
                            Paramètres ({{ $parametres->count() }})
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        @foreach($parametres as $index => $parametre)
                        <div class="border-bottom p-4 {{ $index % 2 === 0 ? 'bg-light bg-opacity-25' : '' }}">
                            <div class="row align-items-center">
                                <!-- Informations du paramètre -->
                                <div class="col-lg-4">
                                    <div class="mb-2">
                                        <label class="form-label fw-bold mb-1">
                                            {{ $parametre->libelle }}
                                            @if($parametre->validation && in_array('required', $parametre->validation))
                                                <span class="text-danger">*</span>
                                            @endif
                                        </label>
                                        @if($parametre->description)
                                        <div class="text-muted small">
                                            {{ $parametre->description }}
                                        </div>
                                        @endif
                                        <div class="mt-1">
                                            <span class="badge bg-secondary">{{ strtoupper($parametre->type) }}</span>
                                            <span class="badge bg-light text-dark">{{ $parametre->cle }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Input selon le type -->
                                <div class="col-lg-6">
                                    @if($parametre->type === 'bool')
                                        <!-- Switch pour boolean -->
                                        <div class="form-check form-switch">
                                            <input class="form-check-input"
                                                   type="checkbox"
                                                   name="{{ $parametre->cle }}"
                                                   id="{{ $parametre->cle }}"
                                                   value="1"
                                                   {{ $parametre->valeur_formatee ? 'checked' : '' }}
                                                   @change="marquerModifie('{{ $parametre->cle }}')">
                                            <label class="form-check-label" for="{{ $parametre->cle }}">
                                                <span x-text="document.getElementById('{{ $parametre->cle }}').checked ? 'Activé' : 'Désactivé'"></span>
                                            </label>
                                        </div>

                                    @elseif($parametre->options)
                                        <!-- Select pour options -->
                                        <select class="form-select"
                                                name="{{ $parametre->cle }}"
                                                id="{{ $parametre->cle }}"
                                                @change="marquerModifie('{{ $parametre->cle }}')">
                                            @foreach($parametre->options as $option)
                                                <option value="{{ $option }}"
                                                        {{ $parametre->valeur_formatee == $option ? 'selected' : '' }}>
                                                    {{ $option }}
                                                </option>
                                            @endforeach
                                        </select>

                                    @elseif($parametre->type === 'int')
                                        <!-- Input number pour entiers -->
                                        <input type="number"
                                               class="form-control"
                                               name="{{ $parametre->cle }}"
                                               id="{{ $parametre->cle }}"
                                               value="{{ $parametre->valeur_formatee }}"
                                               @if($parametre->validation)
                                                   @foreach($parametre->validation as $rule)
                                                       @if(str_starts_with($rule, 'min:'))
                                                           min="{{ substr($rule, 4) }}"
                                                       @elseif(str_starts_with($rule, 'max:'))
                                                           max="{{ substr($rule, 4) }}"
                                                       @endif
                                                   @endforeach
                                               @endif
                                               @change="marquerModifie('{{ $parametre->cle }}')">

                                    @elseif($parametre->type === 'float')
                                        <!-- Input number avec décimales -->
                                        <input type="number"
                                               step="0.01"
                                               class="form-control"
                                               name="{{ $parametre->cle }}"
                                               id="{{ $parametre->cle }}"
                                               value="{{ $parametre->valeur_formatee }}"
                                               @change="marquerModifie('{{ $parametre->cle }}')">

                                    @else
                                        <!-- Input text par défaut -->
                                        <input type="text"
                                               class="form-control"
                                               name="{{ $parametre->cle }}"
                                               id="{{ $parametre->cle }}"
                                               value="{{ $parametre->valeur_formatee }}"
                                               @if($parametre->type === 'email')
                                                   type="email"
                                               @endif
                                               @change="marquerModifie('{{ $parametre->cle }}')">
                                    @endif

                                    <!-- Messages d'erreur -->
                                    @error($parametre->cle)
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Actions -->
                                <div class="col-lg-2 text-end">
                                    <div class="btn-group" role="group">
                                        <!-- Indicateur de modification -->
                                        <span class="badge bg-warning me-2"
                                              x-show="modificationsLocales.includes('{{ $parametre->cle }}')"
                                              style="display: none;">
                                            Modifié
                                        </span>

                                        <!-- Bouton reset -->
                                        <button type="button"
                                                class="btn btn-outline-secondary btn-sm"
                                                @click="resetParametre('{{ $parametre->cle }}')"
                                                data-bs-toggle="tooltip"
                                                title="Réinitialiser">
                                            <i class="fas fa-undo"></i>
                                        </button>

                                        <!-- Bouton sauvegarde individuelle -->
                                        <button type="button"
                                                class="btn btn-outline-{{ $categorieInfo['couleur'] }} btn-sm"
                                                @click="sauvegarderParametre('{{ $parametre->cle }}')"
                                                data-bs-toggle="tooltip"
                                                title="Sauvegarder">
                                            <i class="fas fa-save"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Aide contextuelle -->
    @if($categorie === 'alertes')
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-warning">
                <div class="card-header bg-warning text-dark">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-lightbulb me-2"></i>
                        Aide - Configuration des Alertes
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-bold">Seuils de péremption :</h6>
                            <ul class="small">
                                <li><strong>90 jours :</strong> Alerte d'information précoce</li>
                                <li><strong>60 jours :</strong> Alerte d'attention modérée</li>
                                <li><strong>30 jours :</strong> Alerte de danger urgente</li>
                                <li><strong>Critique :</strong> Alerte critique imminente</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold">Paramètres recommandés :</h6>
                            <ul class="small">
                                <li><strong>Seuil critique :</strong> 0.5 (50% du stock minimum)</li>
                                <li><strong>Nettoyage auto :</strong> 30 jours</li>
                                <li><strong>Génération :</strong> Toutes les heures</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
function parametreCategorie() {
    return {
        modificationsLocales: [],

        marquerModifie(cle) {
            if (!this.modificationsLocales.includes(cle)) {
                this.modificationsLocales.push(cle);
            }
        },

        async sauvegarderParametre(cle) {
            const input = document.getElementById(cle);
            let valeur = input.value;

            // Conversion pour les checkboxes
            if (input.type === 'checkbox') {
                valeur = input.checked ? '1' : '0';
            }

            try {
                const response = await fetch(`{{ route('parametres.update', '') }}/${cle}`, {
                    method: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ valeur: valeur })
                });

                const data = await response.json();

                if (data.success) {
                    this.modificationsLocales = this.modificationsLocales.filter(item => item !== cle);
                    showToast('success', data.message);
                } else {
                    showToast('error', data.message);
                }
            } catch (error) {
                showToast('error', 'Erreur lors de la sauvegarde');
            }
        },

        async resetParametre(cle) {
            if (!confirm('Êtes-vous sûr de vouloir réinitialiser ce paramètre ?')) {
                return;
            }

            try {
                const response = await fetch(`{{ route('parametres.reset', '') }}/${cle}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    // Mettre à jour le champ
                    const input = document.getElementById(cle);
                    if (input.type === 'checkbox') {
                        input.checked = data.valeur;
                    } else {
                        input.value = data.valeur;
                    }

                    this.modificationsLocales = this.modificationsLocales.filter(item => item !== cle);
                    showToast('success', data.message);
                } else {
                    showToast('error', data.message);
                }
            } catch (error) {
                showToast('error', 'Erreur lors de la réinitialisation');
            }
        },

        sauvegarderTout() {
            this.$refs.form.submit();
        }
    }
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

// Initialiser les tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endpush
@endsection
