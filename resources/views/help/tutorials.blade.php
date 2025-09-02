@extends('layouts.sneat')

@section('title', 'Tutoriels - PharmaStock')

@push('styles')
<style>
.tutorial-card {
    transition: all 0.2s ease;
    height: 100%;
}

.tutorial-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,.15);
}

.tutorial-icon {
    font-size: 2.5rem;
    margin-bottom: 1rem;
}

.level-badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.75rem;
    border-radius: 1rem;
}

.level-beginner { background-color: var(--bs-success); }
.level-intermediate { background-color: var(--bs-warning); }
.level-advanced { background-color: var(--bs-danger); }

.tutorial-progress {
    height: 6px;
    border-radius: 3px;
    background-color: var(--bs-light);
    overflow: hidden;
}

.tutorial-progress-bar {
    height: 100%;
    background: linear-gradient(90deg, var(--bs-primary) 0%, var(--bs-info) 100%);
    transition: width 0.3s ease;
}

.section-item {
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--bs-border-color);
}

.section-item:last-child {
    border-bottom: none;
}

.section-item.completed {
    color: var(--bs-success);
}

.section-item.current {
    color: var(--bs-primary);
    font-weight: 500;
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
            <li class="breadcrumb-item active">Tutoriels</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-primary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="card-title text-white mb-2">
                                <i class="bx bx-play-circle me-2"></i>
                                Tutoriels PharmaStock
                            </h2>
                            <p class="mb-0 opacity-75">
                                Apprenez à maîtriser toutes les fonctionnalités de votre système de gestion de pharmacie avec nos guides détaillés.
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <i class="bx bx-graduation" style="font-size: 3rem; opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex gap-2 flex-wrap">
                                <button class="btn btn-outline-primary btn-sm filter-btn active" data-level="all">
                                    Tous les niveaux
                                </button>
                                <button class="btn btn-outline-success btn-sm filter-btn" data-level="beginner">
                                    Débutant
                                </button>
                                <button class="btn btn-outline-warning btn-sm filter-btn" data-level="intermediate">
                                    Intermédiaire
                                </button>
                                <button class="btn btn-outline-danger btn-sm filter-btn" data-level="advanced">
                                    Avancé
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bx bx-search"></i>
                                </span>
                                <input type="text" class="form-control" placeholder="Rechercher un tutoriel..." id="tutorial-search">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tutoriels -->
    <div class="row g-4" id="tutorials-container">
        @foreach($tutorials as $tutorial)
        <div class="col-lg-4 col-md-6 tutorial-item"
             data-level="{{ strtolower($tutorial['level']) }}"
             data-title="{{ strtolower($tutorial['title']) }}">
            <div class="card tutorial-card">
                <div class="card-body">
                    <!-- Header du tutoriel -->
                    <div class="text-center mb-3">
                        <div class="tutorial-icon text-{{ $tutorial['level'] == 'Débutant' ? 'success' : ($tutorial['level'] == 'Intermédiaire' ? 'warning' : 'danger') }}">
                            <i class="{{ $tutorial['icon'] }}"></i>
                        </div>
                        <h5 class="card-title mb-2">{{ $tutorial['title'] }}</h5>
                        <p class="text-muted mb-3">{{ $tutorial['description'] }}</p>
                    </div>

                    <!-- Métadonnées -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="level-badge badge level-{{ strtolower($tutorial['level']) == 'débutant' ? 'beginner' : (strtolower($tutorial['level']) == 'intermédiaire' ? 'intermediate' : 'advanced') }}">
                            {{ $tutorial['level'] }}
                        </span>
                        <span class="text-muted">
                            <i class="bx bx-time me-1"></i>
                            {{ $tutorial['duration'] }}
                        </span>
                    </div>

                    <!-- Progression -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <small class="text-muted">Progression</small>
                            <small class="text-muted" id="progress-{{ $loop->index }}">0%</small>
                        </div>
                        <div class="tutorial-progress">
                            <div class="tutorial-progress-bar" style="width: 0%" data-tutorial="{{ $loop->index }}"></div>
                        </div>
                    </div>

                    <!-- Sections -->
                    <div class="mb-4">
                        <h6 class="mb-2">
                            <i class="bx bx-list-ol me-1"></i>
                            Contenu du tutoriel
                        </h6>
                        <div class="tutorial-sections">
                            @foreach($tutorial['sections'] as $sectionIndex => $section)
                            <div class="section-item {{ $sectionIndex == 0 ? 'current' : '' }}"
                                 data-tutorial="{{ $loop->parent->index }}"
                                 data-section="{{ $sectionIndex }}">
                                <i class="bx {{ $sectionIndex == 0 ? 'bx-play-circle' : 'bx-circle' }} me-2"></i>
                                {{ $section }}
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary start-tutorial"
                                data-tutorial="{{ $loop->index }}"
                                data-title="{{ $tutorial['title'] }}">
                            <i class="bx bx-play me-1"></i>
                            Commencer le tutoriel
                        </button>
                        <button class="btn btn-outline-secondary btn-sm" onclick="toggleSections({{ $loop->index }})">
                            <i class="bx bx-show me-1"></i>
                            Voir le détail
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Message si aucun résultat -->
    <div class="row" id="no-results" style="display: none;">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bx bx-search" style="font-size: 3rem; color: var(--bs-text-muted);"></i>
                    <h5 class="mt-3">Aucun tutoriel trouvé</h5>
                    <p class="text-muted">Essayez de modifier vos critères de recherche.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de tutoriel -->
    <div class="modal fade" id="tutorialModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tutorialModalTitle">
                        <i class="bx bx-play-circle me-2"></i>
                        Tutoriel
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="tutorialModalBody">
                    <!-- Contenu du tutoriel sera inséré ici -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-primary" id="nextStepBtn">
                        <i class="bx bx-right-arrow-alt me-1"></i>
                        Étape suivante
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filtrage par niveau
    const filterBtns = document.querySelectorAll('.filter-btn');
    const tutorialItems = document.querySelectorAll('.tutorial-item');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Mise à jour des boutons actifs
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const level = this.dataset.level;
            let visibleCount = 0;

            tutorialItems.forEach(item => {
                if (level === 'all' || item.dataset.level === level.toLowerCase()) {
                    item.style.display = 'block';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            // Afficher/masquer le message "aucun résultat"
            document.getElementById('no-results').style.display = visibleCount === 0 ? 'block' : 'none';
        });
    });

    // Recherche
    const searchInput = document.getElementById('tutorial-search');
    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase().trim();
        let visibleCount = 0;

        tutorialItems.forEach(item => {
            const title = item.dataset.title;
            const isVisible = item.style.display !== 'none';

            if (query === '' || title.includes(query)) {
                if (isVisible) {
                    item.style.display = 'block';
                    visibleCount++;
                }
            } else {
                item.style.display = 'none';
            }
        });

        document.getElementById('no-results').style.display = visibleCount === 0 ? 'block' : 'none';
    });

    // Démarrage des tutoriels
    const startBtns = document.querySelectorAll('.start-tutorial');
    startBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const tutorialIndex = this.dataset.tutorial;
            const tutorialTitle = this.dataset.title;
            startTutorial(tutorialIndex, tutorialTitle);
        });
    });

    // Simulation de progression
    let currentTutorial = null;
    let currentStep = 0;

    function startTutorial(index, title) {
        currentTutorial = index;
        currentStep = 0;

        document.getElementById('tutorialModalTitle').innerHTML = `
            <i class="bx bx-play-circle me-2"></i>
            ${title}
        `;

        updateTutorialContent();

        const modal = new bootstrap.Modal(document.getElementById('tutorialModal'));
        modal.show();
    }

    function updateTutorialContent() {
        const content = `
            <div class="tutorial-content">
                <div class="alert alert-info">
                    <i class="bx bx-info-circle me-2"></i>
                    <strong>Étape ${currentStep + 1}</strong> - Ceci est une simulation de tutoriel interactif.
                </div>
                <p>Dans un vrai tutoriel, vous verriez ici :</p>
                <ul>
                    <li>Des instructions détaillées étape par étape</li>
                    <li>Des captures d'écran annotées</li>
                    <li>Des vidéos explicatives</li>
                    <li>Des exercices pratiques</li>
                </ul>
                <div class="progress mb-3">
                    <div class="progress-bar" role="progressbar" style="width: ${(currentStep + 1) * 25}%"></div>
                </div>
                <p><strong>Progression :</strong> ${currentStep + 1}/4 étapes</p>
            </div>
        `;

        document.getElementById('tutorialModalBody').innerHTML = content;

        // Mise à jour du bouton
        const nextBtn = document.getElementById('nextStepBtn');
        if (currentStep >= 3) {
            nextBtn.innerHTML = '<i class="bx bx-check me-1"></i>Terminer';
        } else {
            nextBtn.innerHTML = '<i class="bx bx-right-arrow-alt me-1"></i>Étape suivante';
        }
    }

    // Gestion des étapes
    document.getElementById('nextStepBtn').addEventListener('click', function() {
        if (currentStep >= 3) {
            // Marquer le tutoriel comme terminé
            updateProgress(currentTutorial, 100);
            bootstrap.Modal.getInstance(document.getElementById('tutorialModal')).hide();
        } else {
            currentStep++;
            updateProgress(currentTutorial, (currentStep + 1) * 25);
            updateTutorialContent();
        }
    });

    function updateProgress(tutorialIndex, percentage) {
        const progressBar = document.querySelector(`[data-tutorial="${tutorialIndex}"]`);
        const progressText = document.getElementById(`progress-${tutorialIndex}`);

        if (progressBar && progressText) {
            progressBar.style.width = percentage + '%';
            progressText.textContent = percentage + '%';
        }
    }
});

// Fonction pour basculer l'affichage des sections
function toggleSections(tutorialIndex) {
    const sections = document.querySelectorAll(`[data-tutorial="${tutorialIndex}"]`);
    const btn = event.target.closest('button');

    sections.forEach(section => {
        if (section.classList.contains('section-item')) {
            section.style.display = section.style.display === 'none' ? 'block' : 'none';
        }
    });

    const icon = btn.querySelector('i');
    if (icon.classList.contains('bx-show')) {
        icon.classList.replace('bx-show', 'bx-hide');
        btn.innerHTML = '<i class="bx bx-hide me-1"></i>Masquer le détail';
    } else {
        icon.classList.replace('bx-hide', 'bx-show');
        btn.innerHTML = '<i class="bx bx-show me-1"></i>Voir le détail';
    }
}
</script>
@endpush
