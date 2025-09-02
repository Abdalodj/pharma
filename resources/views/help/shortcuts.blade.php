@extends('layouts.sneat')

@section('title', 'Raccourcis Clavier - PharmaStock')

@push('styles')
<style>
.shortcut-card {
    transition: all 0.2s ease;
}

.shortcut-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,.1);
}

.shortcut-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--bs-border-color);
}

.shortcut-item:last-child {
    border-bottom: none;
}

.shortcut-keys {
    display: flex;
    gap: 0.25rem;
}

.key {
    background: linear-gradient(180deg, #f8f9fa 0%, #e9ecef 100%);
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    padding: 0.25rem 0.5rem;
    font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
    font-size: 0.75rem;
    font-weight: 600;
    color: #495057;
    min-width: 1.5rem;
    text-align: center;
    box-shadow: 0 1px 2px rgba(0,0,0,.1);
}

.key.modifier {
    background: linear-gradient(180deg, #e3f2fd 0%, #bbdefb 100%);
    border-color: #90caf9;
    color: #1976d2;
}

.shortcut-action {
    color: var(--bs-body-color);
    font-weight: 500;
}

.category-icon {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}

.search-highlight {
    background-color: var(--bs-warning-bg);
    padding: 0.125rem 0.25rem;
    border-radius: 0.25rem;
}

.practice-mode {
    background: linear-gradient(135deg, var(--bs-primary) 0%, var(--bs-info) 100%);
    color: white;
    border: none;
    padding: 1rem 2rem;
    border-radius: 0.5rem;
    font-weight: 600;
    transition: transform 0.2s ease;
}

.practice-mode:hover {
    transform: scale(1.05);
    color: white;
}

.practice-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.9);
    z-index: 9999;
    display: none;
    justify-content: center;
    align-items: center;
    color: white;
}

.practice-content {
    text-align: center;
    max-width: 600px;
    padding: 2rem;
}

.practice-shortcut {
    font-size: 3rem;
    margin: 2rem 0;
    font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
}
</style>
@endpush

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('help.index') }}">
                    <i class="bx bx-help-circle"></i>
                    Aide
                </a>
            </li>
            <li class="breadcrumb-item active">Raccourcis Clavier</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-warning text-dark">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="card-title mb-2">
                                <i class="bx bx-keyboard me-2"></i>
                                Raccourcis Clavier
                            </h2>
                            <p class="mb-0">
                                Gagnez en productivité avec ces raccourcis clavier pour une utilisation plus rapide et efficace de PharmaStock.
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <i class="bx bx-rocket" style="font-size: 3rem; opacity: 0.7;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Barre de recherche et mode pratique -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bx bx-search"></i>
                                </span>
                                <input type="text" class="form-control" placeholder="Rechercher un raccourci..." id="shortcut-search">
                            </div>
                        </div>
                        <div class="col-md-6 text-end">
                            <button class="btn practice-mode" onclick="startPracticeMode()">
                                <i class="bx bx-target-lock me-2"></i>
                                Mode Entraînement
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Raccourcis par catégorie -->
    <div class="row g-4" id="shortcuts-container">
        @foreach($shortcuts as $category)
        <div class="col-lg-6 shortcut-category">
            <div class="card shortcut-card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div class="category-icon me-3">
                            @switch($category['category'])
                                @case('Navigation')
                                    <i class="bx bx-navigation text-primary"></i>
                                    @break
                                @case('Ventes')
                                    <i class="bx bx-cart text-success"></i>
                                    @break
                                @case('Général')
                                    <i class="bx bx-cog text-info"></i>
                                    @break
                                @default
                                    <i class="bx bx-command text-secondary"></i>
                            @endswitch
                        </div>
                        <div>
                            <h5 class="card-title mb-0">{{ $category['category'] }}</h5>
                            <small class="text-muted">{{ count($category['shortcuts']) }} raccourci{{ count($category['shortcuts']) > 1 ? 's' : '' }}</small>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @foreach($category['shortcuts'] as $shortcut)
                    <div class="shortcut-item" data-action="{{ strtolower($shortcut['action']) }}">
                        <div class="shortcut-action">{{ $shortcut['action'] }}</div>
                        <div class="shortcut-keys">
                            @php
                                $keys = explode(' + ', $shortcut['keys']);
                            @endphp
                            @foreach($keys as $key)
                                @if($loop->index > 0)
                                    <span class="text-muted mx-1">+</span>
                                @endif
                                <span class="key {{ in_array(trim($key), ['Ctrl', 'Alt', 'Shift', 'Cmd']) ? 'modifier' : '' }}">
                                    {{ trim($key) }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Conseils d'utilisation -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-bulb text-warning me-2"></i>
                        Conseils pour maîtriser les raccourcis
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-2">
                                <i class="bx bx-target me-2 text-primary"></i>
                                Stratégies d'apprentissage
                            </h6>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="bx bx-check-circle text-success me-2"></i>
                                    Commencez par 3-5 raccourcis les plus utilisés
                                </li>
                                <li class="mb-2">
                                    <i class="bx bx-check-circle text-success me-2"></i>
                                    Pratiquez quotidiennement pendant une semaine
                                </li>
                                <li class="mb-2">
                                    <i class="bx bx-check-circle text-success me-2"></i>
                                    Utilisez le mode entraînement régulièrement
                                </li>
                                <li class="mb-2">
                                    <i class="bx bx-check-circle text-success me-2"></i>
                                    Créez des associations mnémotechniques
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-2">
                                <i class="bx bx-trending-up me-2 text-info"></i>
                                Gains de productivité
                            </h6>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="bx bx-time text-warning me-2"></i>
                                    <strong>30-50%</strong> de temps gagné sur les tâches répétitives
                                </li>
                                <li class="mb-2">
                                    <i class="bx bx-cursor text-info me-2"></i>
                                    Moins de mouvements de souris = moins de fatigue
                                </li>
                                <li class="mb-2">
                                    <i class="bx bx-zap text-success me-2"></i>
                                    Workflow plus fluide et professionnel
                                </li>
                                <li class="mb-2">
                                    <i class="bx bx-brain text-primary me-2"></i>
                                    Meilleure concentration sur les tâches importantes
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Overlay du mode pratique -->
<div class="practice-overlay" id="practiceOverlay">
    <div class="practice-content">
        <h2>Mode Entraînement</h2>
        <p>Appuyez sur le raccourci affiché pour continuer</p>
        <div class="practice-shortcut" id="practiceShortcut">Ctrl + D</div>
        <div class="practice-action" id="practiceAction">Accéder au tableau de bord</div>
        <button class="btn btn-outline-light mt-3" onclick="exitPracticeMode()">
            <i class="bx bx-x me-2"></i>
            Quitter (Échap)
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Recherche dans les raccourcis
    const searchInput = document.getElementById('shortcut-search');
    const shortcutItems = document.querySelectorAll('.shortcut-item');
    const categoryCards = document.querySelectorAll('.shortcut-category');

    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase().trim();

        categoryCards.forEach(card => {
            let visibleItems = 0;
            const items = card.querySelectorAll('.shortcut-item');

            items.forEach(item => {
                const action = item.dataset.action;
                const keys = item.querySelector('.shortcut-keys').textContent.toLowerCase();

                if (query === '' || action.includes(query) || keys.includes(query)) {
                    item.style.display = 'flex';
                    visibleItems++;

                    // Mise en évidence
                    if (query !== '') {
                        highlightText(item.querySelector('.shortcut-action'), query);
                    } else {
                        removeHighlight(item.querySelector('.shortcut-action'));
                    }
                } else {
                    item.style.display = 'none';
                }
            });

            // Masquer la carte si aucun raccourci visible
            if (visibleItems === 0 && query !== '') {
                card.style.display = 'none';
            } else {
                card.style.display = 'block';
            }
        });
    });

    function highlightText(element, query) {
        const text = element.textContent;
        const regex = new RegExp(`(${query})`, 'gi');
        element.innerHTML = text.replace(regex, '<span class="search-highlight">$1</span>');
    }

    function removeHighlight(element) {
        element.innerHTML = element.textContent;
    }
});

// Mode pratique
let practiceMode = false;
let currentShortcuts = [];
let currentShortcutIndex = 0;

function startPracticeMode() {
    practiceMode = true;
    document.getElementById('practiceOverlay').style.display = 'flex';

    // Collecter tous les raccourcis
    currentShortcuts = [];
    document.querySelectorAll('.shortcut-item').forEach(item => {
        const keys = item.querySelector('.shortcut-keys').textContent.replace(/\s+/g, ' ').trim();
        const action = item.querySelector('.shortcut-action').textContent;
        currentShortcuts.push({ keys, action });
    });

    // Mélanger les raccourcis
    currentShortcuts = currentShortcuts.sort(() => Math.random() - 0.5);
    currentShortcutIndex = 0;

    showNextShortcut();

    // Écouter les touches
    document.addEventListener('keydown', handlePracticeKeyPress);
}

function exitPracticeMode() {
    practiceMode = false;
    document.getElementById('practiceOverlay').style.display = 'none';
    document.removeEventListener('keydown', handlePracticeKeyPress);
}

function showNextShortcut() {
    if (currentShortcutIndex >= currentShortcuts.length) {
        // Fin de l'entraînement
        document.querySelector('.practice-content').innerHTML = `
            <h2>🎉 Entraînement terminé !</h2>
            <p>Vous avez pratiqué tous les raccourcis disponibles.</p>
            <button class="btn btn-outline-light" onclick="startPracticeMode()">
                <i class="bx bx-refresh me-2"></i>
                Recommencer
            </button>
            <button class="btn btn-light ms-2" onclick="exitPracticeMode()">
                <i class="bx bx-check me-2"></i>
                Terminer
            </button>
        `;
        return;
    }

    const shortcut = currentShortcuts[currentShortcutIndex];
    document.getElementById('practiceShortcut').textContent = shortcut.keys;
    document.getElementById('practiceAction').textContent = shortcut.action;
}

function handlePracticeKeyPress(e) {
    // Échap pour quitter
    if (e.key === 'Escape') {
        exitPracticeMode();
        return;
    }

    // Construire la combinaison de touches pressée
    let pressedKeys = [];
    if (e.ctrlKey) pressedKeys.push('Ctrl');
    if (e.altKey) pressedKeys.push('Alt');
    if (e.shiftKey) pressedKeys.push('Shift');

    // Ajouter la touche principale
    let mainKey = e.key;
    if (mainKey === ' ') mainKey = 'Espace';
    if (mainKey.length === 1) mainKey = mainKey.toUpperCase();
    if (mainKey.startsWith('F') && /F\d+/.test(mainKey)) mainKey = mainKey.toUpperCase();

    if (!['Control', 'Alt', 'Shift'].includes(mainKey)) {
        pressedKeys.push(mainKey);
    }

    const pressedCombination = pressedKeys.join(' + ');
    const expectedCombination = currentShortcuts[currentShortcutIndex].keys;

    if (pressedCombination === expectedCombination) {
        // Correct ! Passer au suivant
        currentShortcutIndex++;
        setTimeout(showNextShortcut, 500);

        // Feedback visuel
        document.getElementById('practiceShortcut').style.color = '#28a745';
        setTimeout(() => {
            document.getElementById('practiceShortcut').style.color = 'white';
        }, 500);

        e.preventDefault();
    }
}

// Gestion des raccourcis globaux (simulation)
document.addEventListener('keydown', function(e) {
    if (practiceMode) return;

    // Empêcher les raccourcis par défaut du navigateur pour la démo
    if (e.ctrlKey || e.altKey) {
        switch(e.key) {
            case 'd':
                if (e.ctrlKey) {
                    e.preventDefault();
                    showToast('Raccourci détecté : Ctrl + D', 'Accès au tableau de bord');
                }
                break;
            case 'p':
                if (e.ctrlKey) {
                    e.preventDefault();
                    showToast('Raccourci détecté : Ctrl + P', 'Recherche globale de produits');
                }
                break;
            case 'n':
                if (e.ctrlKey) {
                    e.preventDefault();
                    showToast('Raccourci détecté : Ctrl + N', 'Nouvelle vente');
                }
                break;
        }
    }

    // Touches fonction
    switch(e.key) {
        case 'F1':
            e.preventDefault();
            showToast('Raccourci détecté : F1', 'Ajouter un produit au panier');
            break;
        case 'F9':
            e.preventDefault();
            showToast('Raccourci détecté : F9', 'Finaliser la vente');
            break;
    }
});

function showToast(title, message) {
    // Créer un toast Bootstrap pour la démo
    const toastHtml = `
        <div class="toast align-items-center text-white bg-primary border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <strong>${title}</strong><br>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;

    let toastContainer = document.querySelector('.toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
        document.body.appendChild(toastContainer);
    }

    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    const toastElement = toastContainer.lastElementChild;
    const toast = new bootstrap.Toast(toastElement, { delay: 3000 });
    toast.show();

    // Nettoyer après affichage
    toastElement.addEventListener('hidden.bs.toast', () => {
        toastElement.remove();
    });
}
</script>
@endpush
