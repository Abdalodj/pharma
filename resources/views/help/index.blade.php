@extends('layouts.sneat')

@section('title', 'Centre d\'aide - PharmaStock')

@push('styles')
<style>
.help-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.help-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,.1);
}

.help-icon {
    font-size: 2.5rem;
    margin-bottom: 1rem;
}

.help-category {
    border-left: 4px solid var(--bs-primary);
    padding-left: 1rem;
}
</style>
@endpush

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="card-title text-white mb-2">
                                <i class="bx bx-help-circle me-2"></i>
                                Centre d'aide PharmaStock
                            </h2>
                            <p class="mb-0 opacity-75">
                                Trouvez rapidement les réponses à vos questions et maîtrisez toutes les fonctionnalités de votre système de gestion de pharmacie.
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="help-icon text-white opacity-50">
                                <i class="bx bx-support"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Barre de recherche -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text">
                            <i class="bx bx-search"></i>
                        </span>
                        <input type="text" class="form-control" placeholder="Rechercher dans l'aide..." id="help-search">
                        <button class="btn btn-primary" type="button">
                            <i class="bx bx-search me-1"></i>
                            Rechercher
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Catégories d'aide -->
    <div class="row g-4 mb-5">
        <!-- FAQ -->
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('help.faq') }}" class="text-decoration-none">
                <div class="card help-card h-100">
                    <div class="card-body text-center">
                        <div class="help-icon text-primary">
                            <i class="bx bx-chat"></i>
                        </div>
                        <h5 class="card-title">Questions Fréquentes</h5>
                        <p class="text-muted mb-3">
                            Consultez les réponses aux questions les plus courantes sur l'utilisation de PharmaStock.
                        </p>
                        <span class="badge bg-label-primary">15+ questions</span>
                    </div>
                </div>
            </a>
        </div>

        <!-- Tutoriels -->
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('help.tutorials') }}" class="text-decoration-none">
                <div class="card help-card h-100">
                    <div class="card-body text-center">
                        <div class="help-icon text-info">
                            <i class="bx bx-play-circle"></i>
                        </div>
                        <h5 class="card-title">Tutoriels</h5>
                        <p class="text-muted mb-3">
                            Guides pas à pas pour maîtriser toutes les fonctionnalités du système.
                        </p>
                        <span class="badge bg-label-info">Guides visuels</span>
                    </div>
                </div>
            </a>
        </div>

        <!-- Documentation -->
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('help.documentation') }}" class="text-decoration-none">
                <div class="card help-card h-100">
                    <div class="card-body text-center">
                        <div class="help-icon text-success">
                            <i class="bx bx-book-open"></i>
                        </div>
                        <h5 class="card-title">Documentation</h5>
                        <p class="text-muted mb-3">
                            Documentation complète des fonctionnalités et de l'administration système.
                        </p>
                        <span class="badge bg-label-success">Technique</span>
                    </div>
                </div>
            </a>
        </div>

        <!-- Raccourcis -->
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('help.shortcuts') }}" class="text-decoration-none">
                <div class="card help-card h-100">
                    <div class="card-body text-center">
                        <div class="help-icon text-warning">
                            <i class="bx bx-keyboard"></i>
                        </div>
                        <h5 class="card-title">Raccourcis Clavier</h5>
                        <p class="text-muted mb-3">
                            Gagnez en productivité avec les raccourcis clavier disponibles.
                        </p>
                        <span class="badge bg-label-warning">Productivité</span>
                    </div>
                </div>
            </a>
        </div>

        <!-- Contact -->
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('help.contact') }}" class="text-decoration-none">
                <div class="card help-card h-100">
                    <div class="card-body text-center">
                        <div class="help-icon text-danger">
                            <i class="bx bx-envelope"></i>
                        </div>
                        <h5 class="card-title">Nous Contacter</h5>
                        <p class="text-muted mb-3">
                            Besoin d'aide personnalisée ? Contactez notre équipe support.
                        </p>
                        <span class="badge bg-label-danger">Support 24/7</span>
                    </div>
                </div>
            </a>
        </div>

        <!-- Confidentialité -->
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('help.privacy') }}" class="text-decoration-none">
                <div class="card help-card h-100">
                    <div class="card-body text-center">
                        <div class="help-icon text-secondary">
                            <i class="bx bx-shield-check"></i>
                        </div>
                        <h5 class="card-title">Confidentialité</h5>
                        <p class="text-muted mb-3">
                            Consultez notre politique de confidentialité et de protection des données.
                        </p>
                        <span class="badge bg-label-secondary">Sécurité</span>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-zap me-2 text-warning"></i>
                        Actions Rapides
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="help-category">
                                <h6 class="fw-bold mb-2">Pour commencer</h6>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-1">
                                        <a href="{{ route('help.tutorials') }}" class="text-decoration-none">
                                            <i class="bx bx-right-arrow-alt me-1"></i>
                                            Guide de démarrage rapide
                                        </a>
                                    </li>
                                    <li class="mb-1">
                                        <a href="{{ route('help.tutorials') }}" class="text-decoration-none">
                                            <i class="bx bx-right-arrow-alt me-1"></i>
                                            Configuration initiale
                                        </a>
                                    </li>
                                    <li class="mb-1">
                                        <a href="{{ route('help.faq') }}" class="text-decoration-none">
                                            <i class="bx bx-right-arrow-alt me-1"></i>
                                            Questions fréquentes débutants
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="help-category">
                                <h6 class="fw-bold mb-2">Problèmes courants</h6>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-1">
                                        <a href="{{ route('help.faq') }}" class="text-decoration-none">
                                            <i class="bx bx-right-arrow-alt me-1"></i>
                                            Problèmes de connexion
                                        </a>
                                    </li>
                                    <li class="mb-1">
                                        <a href="{{ route('help.faq') }}" class="text-decoration-none">
                                            <i class="bx bx-right-arrow-alt me-1"></i>
                                            Erreurs de stock
                                        </a>
                                    </li>
                                    <li class="mb-1">
                                        <a href="{{ route('help.contact') }}" class="text-decoration-none">
                                            <i class="bx bx-right-arrow-alt me-1"></i>
                                            Signaler un bug
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Recherche dans l'aide (simulation)
    const searchInput = document.getElementById('help-search');
    const searchBtn = document.querySelector('.btn-primary[type="button"]');

    function performSearch() {
        const query = searchInput.value.trim();
        if (query) {
            // Pour l'instant, on redirige vers la FAQ
            window.location.href = "{{ route('help.faq') }}";
        }
    }

    searchBtn.addEventListener('click', performSearch);
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            performSearch();
        }
    });
});
</script>
@endpush
