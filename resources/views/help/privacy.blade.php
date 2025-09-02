@extends('layouts.sneat')

@section('title', 'Politique de Confidentialité - PharmaStock')

@push('styles')
<style>
.privacy-section {
    margin-bottom: 2.5rem;
    padding-bottom: 2rem;
    border-bottom: 1px solid var(--bs-border-color);
}

.privacy-section:last-child {
    border-bottom: none;
}

.privacy-nav {
    position: sticky;
    top: 100px;
    max-height: calc(100vh - 150px);
    overflow-y: auto;
}

.privacy-nav .nav-link {
    color: var(--bs-text-muted);
    padding: 0.5rem 1rem;
    border-radius: 0.375rem;
    transition: all 0.2s ease;
    font-size: 0.875rem;
}

.privacy-nav .nav-link:hover,
.privacy-nav .nav-link.active {
    color: var(--bs-primary);
    background-color: var(--bs-primary-bg-subtle);
}

.privacy-nav .nav-link.active {
    font-weight: 500;
}

.highlight-box {
    background: linear-gradient(135deg, var(--bs-info-bg-subtle) 0%, var(--bs-primary-bg-subtle) 100%);
    border-left: 4px solid var(--bs-primary);
    padding: 1.5rem;
    border-radius: 0.375rem;
    margin: 1.5rem 0;
}

.data-category {
    background-color: var(--bs-light);
    border: 1px solid var(--bs-border-color);
    border-radius: 0.375rem;
    padding: 1rem;
    margin-bottom: 1rem;
}

.contact-info {
    background: linear-gradient(135deg, var(--bs-success-bg-subtle) 0%, var(--bs-info-bg-subtle) 100%);
    border: 1px solid var(--bs-success-border-subtle);
    border-radius: 0.5rem;
    padding: 1.5rem;
}

.last-updated {
    background-color: var(--bs-warning-bg-subtle);
    border: 1px solid var(--bs-warning-border-subtle);
    border-radius: 0.375rem;
    padding: 1rem;
    margin-bottom: 2rem;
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
            <li class="breadcrumb-item active">Politique de Confidentialité</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="card-title text-white mb-2">
                                <i class="bx bx-shield-check me-2"></i>
                                Politique de Confidentialité
                            </h1>
                            <p class="mb-0 opacity-75">
                                Notre engagement envers la protection de vos données personnelles et la sécurité de votre pharmacie.
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <i class="bx bx-lock-alt" style="font-size: 3rem; opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dernière mise à jour -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="last-updated">
                <div class="d-flex align-items-center">
                    <i class="bx bx-calendar text-warning me-2"></i>
                    <strong>Dernière mise à jour :</strong>
                    <span class="ms-2">{{ date('d F Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Navigation latérale -->
        <div class="col-lg-3">
            <div class="card privacy-nav">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="bx bx-list-ul me-2"></i>
                        Sommaire
                    </h6>
                </div>
                <div class="card-body">
                    <nav class="nav flex-column">
                        <a class="nav-link active" href="#introduction">Introduction</a>
                        <a class="nav-link" href="#data-collection">Collecte des données</a>
                        <a class="nav-link" href="#data-use">Utilisation des données</a>
                        <a class="nav-link" href="#data-protection">Protection des données</a>
                        <a class="nav-link" href="#data-sharing">Partage des données</a>
                        <a class="nav-link" href="#user-rights">Vos droits</a>
                        <a class="nav-link" href="#cookies">Cookies et technologies</a>
                        <a class="nav-link" href="#retention">Conservation des données</a>
                        <a class="nav-link" href="#changes">Modifications</a>
                        <a class="nav-link" href="#contact">Nous contacter</a>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Contenu principal -->
        <div class="col-lg-9">
            <div class="card">
                <div class="card-body">
                    <!-- Introduction -->
                    <section id="introduction" class="privacy-section">
                        <h2 class="mb-4">
                            <i class="bx bx-info-circle text-primary me-2"></i>
                            Introduction
                        </h2>

                        <p class="lead">
                            Chez PharmaStock, nous nous engageons à protéger et respecter votre vie privée.
                            Cette politique explique comment nous collectons, utilisons et protégeons vos informations personnelles.
                        </p>

                        <div class="highlight-box">
                            <h5 class="mb-3">
                                <i class="bx bx-shield-check text-primary me-2"></i>
                                Notre engagement
                            </h5>
                            <p class="mb-0">
                                Nous nous conformons au Règlement Général sur la Protection des Données (RGPD)
                                et aux lois locales sur la protection des données. Vos informations sont traitées
                                avec le plus grand soin et uniquement aux fins nécessaires au fonctionnement de votre pharmacie.
                            </p>
                        </div>

                        <h4>Responsable du traitement</h4>
                        <p>
                            PharmaStock est responsable du traitement de vos données personnelles dans le cadre
                            de l'utilisation de notre système de gestion de pharmacie.
                        </p>
                    </section>

                    <!-- Collecte des données -->
                    <section id="data-collection" class="privacy-section">
                        <h2 class="mb-4">
                            <i class="bx bx-data text-info me-2"></i>
                            Collecte des données
                        </h2>

                        <p>Nous collectons différents types de données pour assurer le bon fonctionnement de votre pharmacie :</p>

                        <div class="data-category">
                            <h5>
                                <i class="bx bx-user text-primary me-2"></i>
                                Données d'identification
                            </h5>
                            <ul>
                                <li>Nom et prénom des utilisateurs</li>
                                <li>Adresses email</li>
                                <li>Numéros de téléphone</li>
                                <li>Rôles et permissions dans le système</li>
                            </ul>
                        </div>

                        <div class="data-category">
                            <h5>
                                <i class="bx bx-package text-success me-2"></i>
                                Données d'activité
                            </h5>
                            <ul>
                                <li>Historique des connexions</li>
                                <li>Actions effectuées dans le système</li>
                                <li>Logs de sécurité et d'audit</li>
                                <li>Données de performance et d'utilisation</li>
                            </ul>
                        </div>

                        <div class="data-category">
                            <h5>
                                <i class="bx bx-health text-danger me-2"></i>
                                Données de santé (si applicable)
                            </h5>
                            <ul>
                                <li>Informations sur les prescriptions (anonymisées)</li>
                                <li>Données statistiques de vente de médicaments</li>
                                <li>Alertes pharmaceutiques</li>
                            </ul>
                            <div class="alert alert-warning mt-2">
                                <i class="bx bx-shield me-2"></i>
                                <strong>Protection renforcée :</strong> Les données de santé bénéficient d'une protection particulière
                                conformément à la réglementation en vigueur.
                            </div>
                        </div>
                    </section>

                    <!-- Utilisation des données -->
                    <section id="data-use" class="privacy-section">
                        <h2 class="mb-4">
                            <i class="bx bx-target text-success me-2"></i>
                            Utilisation des données
                        </h2>

                        <p>Vos données sont utilisées exclusivement pour :</p>

                        <div class="row">
                            <div class="col-md-6">
                                <h5>
                                    <i class="bx bx-cog text-primary me-2"></i>
                                    Fonctionnement du système
                                </h5>
                                <ul>
                                    <li>Gestion des comptes utilisateurs</li>
                                    <li>Authentification et sécurité</li>
                                    <li>Fonctionnalités de l'application</li>
                                    <li>Support technique</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5>
                                    <i class="bx bx-trending-up text-info me-2"></i>
                                    Amélioration continue
                                </h5>
                                <ul>
                                    <li>Analyse des performances</li>
                                    <li>Optimisation de l'expérience utilisateur</li>
                                    <li>Développement de nouvelles fonctionnalités</li>
                                    <li>Prévention des erreurs</li>
                                </ul>
                            </div>
                        </div>

                        <div class="highlight-box">
                            <h5 class="mb-3">
                                <i class="bx bx-x-circle text-danger me-2"></i>
                                Ce que nous ne faisons jamais
                            </h5>
                            <ul class="mb-0">
                                <li>Vendre vos données à des tiers</li>
                                <li>Utiliser vos données à des fins publicitaires</li>
                                <li>Partager vos informations sans votre consentement</li>
                                <li>Accéder à vos données sans raison légitime</li>
                            </ul>
                        </div>
                    </section>

                    <!-- Protection des données -->
                    <section id="data-protection" class="privacy-section">
                        <h2 class="mb-4">
                            <i class="bx bx-shield text-warning me-2"></i>
                            Protection des données
                        </h2>

                        <p>Nous mettons en œuvre des mesures de sécurité robustes pour protéger vos données :</p>

                        <div class="row">
                            <div class="col-md-6">
                                <h5>
                                    <i class="bx bx-lock text-primary me-2"></i>
                                    Sécurité technique
                                </h5>
                                <ul>
                                    <li>Chiffrement des données sensibles</li>
                                    <li>Connexions sécurisées (HTTPS/SSL)</li>
                                    <li>Sauvegardes automatiques et chiffrées</li>
                                    <li>Surveillance continue des accès</li>
                                    <li>Mise à jour régulière des systèmes</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5>
                                    <i class="bx bx-group text-success me-2"></i>
                                    Sécurité organisationnelle
                                </h5>
                                <ul>
                                    <li>Accès limité aux données nécessaires</li>
                                    <li>Formation du personnel à la sécurité</li>
                                    <li>Politiques de sécurité strictes</li>
                                    <li>Audits de sécurité réguliers</li>
                                    <li>Procédures d'incident définies</li>
                                </ul>
                            </div>
                        </div>
                    </section>

                    <!-- Vos droits -->
                    <section id="user-rights" class="privacy-section">
                        <h2 class="mb-4">
                            <i class="bx bx-user-check text-info me-2"></i>
                            Vos droits
                        </h2>

                        <p>Conformément au RGPD, vous disposez des droits suivants :</p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="data-category">
                                    <h6>
                                        <i class="bx bx-show text-primary me-2"></i>
                                        Droit d'accès
                                    </h6>
                                    <p class="mb-0">Vous pouvez demander l'accès à vos données personnelles et obtenir une copie de celles-ci.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="data-category">
                                    <h6>
                                        <i class="bx bx-edit text-success me-2"></i>
                                        Droit de rectification
                                    </h6>
                                    <p class="mb-0">Vous pouvez demander la correction de données inexactes ou incomplètes.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="data-category">
                                    <h6>
                                        <i class="bx bx-trash text-danger me-2"></i>
                                        Droit à l'effacement
                                    </h6>
                                    <p class="mb-0">Vous pouvez demander la suppression de vos données dans certaines conditions.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="data-category">
                                    <h6>
                                        <i class="bx bx-download text-info me-2"></i>
                                        Droit à la portabilité
                                    </h6>
                                    <p class="mb-0">Vous pouvez demander le transfert de vos données vers un autre système.</p>
                                </div>
                            </div>
                        </div>

                        <div class="highlight-box">
                            <h5 class="mb-3">
                                <i class="bx bx-phone text-primary me-2"></i>
                                Exercer vos droits
                            </h5>
                            <p>
                                Pour exercer vos droits, contactez-nous via le formulaire de contact ou par email.
                                Nous vous répondrons dans un délai d'un mois maximum.
                            </p>
                            <a href="{{ route('help.contact') }}" class="btn btn-primary">
                                <i class="bx bx-envelope me-1"></i>
                                Nous contacter
                            </a>
                        </div>
                    </section>

                    <!-- Conservation des données -->
                    <section id="retention" class="privacy-section">
                        <h2 class="mb-4">
                            <i class="bx bx-time text-warning me-2"></i>
                            Conservation des données
                        </h2>

                        <p>Nous conservons vos données uniquement le temps nécessaire :</p>

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Type de données</th>
                                        <th>Durée de conservation</th>
                                        <th>Justification</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Données de compte utilisateur</td>
                                        <td>Durée d'utilisation du service</td>
                                        <td>Fonctionnement du système</td>
                                    </tr>
                                    <tr>
                                        <td>Logs de connexion</td>
                                        <td>6 mois</td>
                                        <td>Sécurité et audit</td>
                                    </tr>
                                    <tr>
                                        <td>Données de vente</td>
                                        <td>7 ans</td>
                                        <td>Obligations légales</td>
                                    </tr>
                                    <tr>
                                        <td>Sauvegardes</td>
                                        <td>30 jours</td>
                                        <td>Récupération en cas d'incident</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <!-- Contact -->
                    <section id="contact" class="privacy-section">
                        <h2 class="mb-4">
                            <i class="bx bx-envelope text-primary me-2"></i>
                            Nous contacter
                        </h2>

                        <div class="contact-info">
                            <h5 class="mb-3">
                                <i class="bx bx-support text-primary me-2"></i>
                                Délégué à la Protection des Données
                            </h5>

                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Email :</strong> dpo@pharmastock.com</p>
                                    <p><strong>Téléphone :</strong> +33 1 23 45 67 89</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Adresse :</strong><br>
                                    Service DPO PharmaStock<br>
                                    123 Rue de la Pharmacie<br>
                                    75000 Paris, France</p>
                                </div>
                            </div>

                            <div class="mt-3">
                                <a href="{{ route('help.contact') }}" class="btn btn-primary me-2">
                                    <i class="bx bx-envelope me-1"></i>
                                    Formulaire de contact
                                </a>
                                <a href="{{ route('help.index') }}" class="btn btn-outline-primary">
                                    <i class="bx bx-help-circle me-1"></i>
                                    Centre d'aide
                                </a>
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
    const navLinks = document.querySelectorAll('.privacy-nav .nav-link');
    const sections = document.querySelectorAll('.privacy-section');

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
