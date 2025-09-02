@extends('layouts.sneat')

@section('title', 'Documentation - PharmaStock')

@push('styles')
<style>
.doc-nav {
    position: sticky;
    top: 100px;
    max-height: calc(100vh - 150px);
    overflow-y: auto;
}

.doc-section {
    margin-bottom: 3rem;
    padding-bottom: 2rem;
    border-bottom: 1px solid var(--bs-border-color);
}

.doc-section:last-child {
    border-bottom: none;
}

.doc-nav .nav-link {
    color: var(--bs-text-muted);
    padding: 0.5rem 1rem;
    border-radius: 0.375rem;
    transition: all 0.2s ease;
}

.doc-nav .nav-link:hover,
.doc-nav .nav-link.active {
    color: var(--bs-primary);
    background-color: var(--bs-primary-bg-subtle);
}

.doc-nav .nav-link.active {
    font-weight: 500;
}

.code-block {
    background-color: var(--bs-gray-100);
    border: 1px solid var(--bs-border-color);
    border-radius: 0.375rem;
    padding: 1rem;
    font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
    font-size: 0.875rem;
}

.feature-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
    margin: 2rem 0;
}

.feature-card {
    border: 1px solid var(--bs-border-color);
    border-radius: 0.375rem;
    padding: 1.5rem;
    transition: all 0.2s ease;
}

.feature-card:hover {
    border-color: var(--bs-primary);
    box-shadow: 0 2px 8px rgba(0,0,0,.1);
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
            <li class="breadcrumb-item active">Documentation</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Navigation latérale -->
        <div class="col-lg-3">
            <div class="card doc-nav">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="bx bx-book-open me-2"></i>
                        Sommaire
                    </h6>
                </div>
                <div class="card-body">
                    <nav class="nav flex-column">
                        <a class="nav-link active" href="#introduction">Introduction</a>
                        <a class="nav-link" href="#getting-started">Premiers pas</a>
                        <a class="nav-link" href="#features">Fonctionnalités</a>
                        <a class="nav-link" href="#inventory">Gestion du stock</a>
                        <a class="nav-link" href="#sales">Système de vente</a>
                        <a class="nav-link" href="#reports">Rapports et analyses</a>
                        <a class="nav-link" href="#alerts">Système d'alertes</a>
                        <a class="nav-link" href="#admin">Administration</a>
                        <a class="nav-link" href="#api">API et intégrations</a>
                        <a class="nav-link" href="#troubleshooting">Dépannage</a>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Contenu principal -->
        <div class="col-lg-9">
            <div class="card">
                <div class="card-body">
                    <!-- Introduction -->
                    <section id="introduction" class="doc-section">
                        <h2 class="mb-4">
                            <i class="bx bx-info-circle text-primary me-2"></i>
                            Introduction à PharmaStock
                        </h2>

                        <p class="lead">
                            PharmaStock est un système complet de gestion de pharmacie conçu pour optimiser
                            vos opérations quotidiennes et améliorer l'efficacité de votre établissement.
                        </p>

                        <div class="alert alert-info">
                            <i class="bx bx-bulb me-2"></i>
                            <strong>Objectif :</strong> Cette documentation vous guidera à travers toutes les
                            fonctionnalités du système, de l'installation à l'utilisation avancée.
                        </div>

                        <h4>Principales caractéristiques</h4>
                        <ul>
                            <li>Gestion intelligente du stock avec FEFO (First Expired, First Out)</li>
                            <li>Système de vente intégré avec gestion des prescriptions</li>
                            <li>Alertes automatiques pour les stocks faibles et les expirations</li>
                            <li>Rapports détaillés et analyses de performance</li>
                            <li>Interface moderne et intuitive basée sur Sneat</li>
                            <li>Système de rôles et permissions</li>
                        </ul>
                    </section>

                    <!-- Premiers pas -->
                    <section id="getting-started" class="doc-section">
                        <h2 class="mb-4">
                            <i class="bx bx-rocket text-success me-2"></i>
                            Premiers pas
                        </h2>

                        <h4>Configuration initiale</h4>
                        <p>Après l'installation, suivez ces étapes pour configurer votre système :</p>

                        <ol>
                            <li><strong>Connexion administrateur :</strong> Utilisez vos identifiants par défaut</li>
                            <li><strong>Configuration des paramètres :</strong> Accédez à Administration → Paramètres</li>
                            <li><strong>Ajout des premiers produits :</strong> Inventaire → Produits → Nouveau</li>
                            <li><strong>Configuration des alertes :</strong> Alertes → Configuration</li>
                        </ol>

                        <div class="alert alert-warning">
                            <i class="bx bx-shield me-2"></i>
                            <strong>Sécurité :</strong> Changez immédiatement les mots de passe par défaut
                            et configurez les rôles utilisateurs selon vos besoins.
                        </div>
                    </section>

                    <!-- Fonctionnalités -->
                    <section id="features" class="doc-section">
                        <h2 class="mb-4">
                            <i class="bx bx-grid text-info me-2"></i>
                            Vue d'ensemble des fonctionnalités
                        </h2>

                        <div class="feature-grid">
                            <div class="feature-card">
                                <h5>
                                    <i class="bx bx-package text-primary me-2"></i>
                                    Gestion du stock
                                </h5>
                                <p>Suivi en temps réel des quantités, dates d'expiration, et mouvements de stock.</p>
                                <small class="text-muted">Modules : Produits, Lots, Inventaires</small>
                            </div>

                            <div class="feature-card">
                                <h5>
                                    <i class="bx bx-cart text-success me-2"></i>
                                    Système de vente
                                </h5>
                                <p>Interface de vente intuitive avec gestion des prescriptions et remises.</p>
                                <small class="text-muted">Modules : Ventes, Prescriptions, Historique</small>
                            </div>

                            <div class="feature-card">
                                <h5>
                                    <i class="bx bx-bell text-warning me-2"></i>
                                    Alertes intelligentes
                                </h5>
                                <p>Notifications automatiques pour les stocks faibles et produits expirés.</p>
                                <small class="text-muted">Modules : Alertes, Notifications, Configuration</small>
                            </div>

                            <div class="feature-card">
                                <h5>
                                    <i class="bx bx-bar-chart text-info me-2"></i>
                                    Rapports et analyses
                                </h5>
                                <p>Tableaux de bord et rapports détaillés pour optimiser votre gestion.</p>
                                <small class="text-muted">Modules : Dashboard, Rapports, Statistiques</small>
                            </div>
                        </div>
                    </section>

                    <!-- Gestion du stock -->
                    <section id="inventory" class="doc-section">
                        <h2 class="mb-4">
                            <i class="bx bx-package text-primary me-2"></i>
                            Gestion du stock
                        </h2>

                        <h4>Ajouter un produit</h4>
                        <p>Pour ajouter un nouveau produit au système :</p>

                        <div class="code-block">
                            Navigation : Inventaire → Produits → Ajouter un produit

                            Champs obligatoires :
                            - Nom du produit
                            - Code-barres (optionnel mais recommandé)
                            - Prix d'achat et de vente
                            - Seuil d'alerte
                            - Catégorie
                        </div>

                        <h4>Gestion des lots</h4>
                        <p>Chaque réception de produit crée un nouveau lot avec :</p>
                        <ul>
                            <li>Date de réception</li>
                            <li>Date d'expiration</li>
                            <li>Quantité reçue</li>
                            <li>Prix d'achat du lot</li>
                            <li>Fournisseur</li>
                        </ul>
                    </section>

                    <!-- Système de vente -->
                    <section id="sales" class="doc-section">
                        <h2 class="mb-4">
                            <i class="bx bx-cart text-success me-2"></i>
                            Système de vente
                        </h2>

                        <h4>Processus de vente FEFO</h4>
                        <p>Le système FEFO (First Expired, First Out) assure que les produits les plus proches de l'expiration sont vendus en premier :</p>

                        <ol>
                            <li>Sélection du produit par nom ou code-barres</li>
                            <li>Le système propose automatiquement le lot qui expire en premier</li>
                            <li>Vérification de la disponibilité</li>
                            <li>Ajout au panier avec le prix actuel</li>
                            <li>Finalisation de la vente</li>
                        </ol>

                        <div class="alert alert-success">
                            <i class="bx bx-check-circle me-2"></i>
                            <strong>Avantage :</strong> Cette approche minimise les pertes liées aux expirations
                            et optimise la rotation des stocks.
                        </div>
                    </section>

                    <!-- API et intégrations -->
                    <section id="api" class="doc-section">
                        <h2 class="mb-4">
                            <i class="bx bx-code text-danger me-2"></i>
                            API et intégrations
                        </h2>

                        <h4>API REST</h4>
                        <p>PharmaStock expose une API REST pour l'intégration avec des systèmes tiers :</p>

                        <div class="code-block">
                            Endpoints principaux :
                            GET  /api/products        - Liste des produits
                            POST /api/products        - Créer un produit
                            GET  /api/sales           - Historique des ventes
                            POST /api/sales           - Enregistrer une vente
                            GET  /api/stock           - État du stock
                            GET  /api/alerts          - Alertes actives
                        </div>

                        <h4>Authentification</h4>
                        <p>L'API utilise l'authentification par token Bearer :</p>

                        <div class="code-block">
                            Authorization: Bearer YOUR_API_TOKEN
                            Content-Type: application/json
                        </div>
                    </section>

                    <!-- Dépannage -->
                    <section id="troubleshooting" class="doc-section">
                        <h2 class="mb-4">
                            <i class="bx bx-wrench text-warning me-2"></i>
                            Dépannage
                        </h2>

                        <h4>Problèmes courants</h4>

                        <div class="accordion" id="troubleshootingAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#trouble1">
                                        Les alertes ne s'affichent pas
                                    </button>
                                </h2>
                                <div id="trouble1" class="accordion-collapse collapse" data-bs-parent="#troubleshootingAccordion">
                                    <div class="accordion-body">
                                        <ol>
                                            <li>Vérifiez la configuration des seuils d'alerte</li>
                                            <li>Assurez-vous que les tâches cron sont configurées</li>
                                            <li>Vérifiez les logs système pour les erreurs</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#trouble2">
                                        Problème de performance
                                    </button>
                                </h2>
                                <div id="trouble2" class="accordion-collapse collapse" data-bs-parent="#troubleshootingAccordion">
                                    <div class="accordion-body">
                                        <ol>
                                            <li>Videz le cache : Administration → Cache → Vider</li>
                                            <li>Optimisez la base de données</li>
                                            <li>Vérifiez l'espace disque disponible</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Navigation fluide
    const navLinks = document.querySelectorAll('.doc-nav .nav-link');
    const sections = document.querySelectorAll('.doc-section');

    // Gestion du scroll et de l'état actif
    function updateActiveSection() {
        let current = '';

        sections.forEach(section => {
            const sectionTop = section.offsetTop - 150;
            const sectionHeight = section.offsetHeight;

            if (pageYOffset >= sectionTop && pageYOffset < sectionTop + sectionHeight) {
                current = section.getAttribute('id');
            }
        });

        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === '#' + current) {
                link.classList.add('active');
            }
        });
    }

    // Scroll smooth vers les sections
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const targetSection = document.getElementById(targetId);

            if (targetSection) {
                targetSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Mise à jour lors du scroll
    window.addEventListener('scroll', updateActiveSection);
    updateActiveSection(); // Initial call
});
</script>
@endpush
