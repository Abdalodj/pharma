@extends('layouts.sneat')

@section('title', 'Nous Contacter - PharmaStock')

@push('styles')
<style>
.contact-card {
    transition: transform 0.2s ease;
}

.contact-card:hover {
    transform: translateY(-2px);
}

.contact-form .form-label {
    font-weight: 500;
}

.contact-info-item {
    border-left: 3px solid var(--bs-primary);
    padding-left: 1rem;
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
            <li class="breadcrumb-item active">Nous Contacter</li>
        </ol>
    </nav>

    <!-- Messages de feedback -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bx bx-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="card-title text-white mb-2">
                                <i class="bx bx-envelope me-2"></i>
                                Nous Contacter
                            </h2>
                            <p class="mb-0 opacity-75">
                                Besoin d'aide ? Notre équipe de support est là pour vous accompagner dans l'utilisation de PharmaStock.
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <i class="bx bx-support" style="font-size: 3rem; opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Formulaire de contact -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-message-dots me-2 text-primary"></i>
                        Envoyer un message
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('help.contact.send') }}" method="POST" class="contact-form">
                        @csrf

                        <!-- Utilisateur connecté -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Nom complet</label>
                                <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Adresse email</label>
                                <input type="email" class="form-control" value="{{ Auth::user()->email }}" readonly>
                            </div>
                        </div>

                        <!-- Catégorie -->
                        <div class="mb-3">
                            <label for="category" class="form-label">
                                <i class="bx bx-category me-1"></i>
                                Catégorie
                            </label>
                            <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
                                <option value="">Sélectionnez une catégorie</option>
                                <option value="bug" {{ old('category') == 'bug' ? 'selected' : '' }}>
                                    🐛 Signaler un bug
                                </option>
                                <option value="feature" {{ old('category') == 'feature' ? 'selected' : '' }}>
                                    ✨ Demande de fonctionnalité
                                </option>
                                <option value="question" {{ old('category') == 'question' ? 'selected' : '' }}>
                                    ❓ Question d'utilisation
                                </option>
                                <option value="other" {{ old('category') == 'other' ? 'selected' : '' }}>
                                    📝 Autre
                                </option>
                            </select>
                            @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Sujet -->
                        <div class="mb-3">
                            <label for="subject" class="form-label">
                                <i class="bx bx-text me-1"></i>
                                Sujet
                            </label>
                            <input type="text"
                                   name="subject"
                                   id="subject"
                                   class="form-control @error('subject') is-invalid @enderror"
                                   value="{{ old('subject') }}"
                                   placeholder="Résumé de votre demande"
                                   required>
                            @error('subject')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Message -->
                        <div class="mb-4">
                            <label for="message" class="form-label">
                                <i class="bx bx-message-detail me-1"></i>
                                Message
                            </label>
                            <textarea name="message"
                                      id="message"
                                      class="form-control @error('message') is-invalid @enderror"
                                      rows="6"
                                      placeholder="Décrivez votre demande en détail..."
                                      required>{{ old('message') }}</textarea>
                            @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="bx bx-info-circle me-1"></i>
                                Plus votre description est détaillée, plus nous pourrons vous aider efficacement.
                            </div>
                        </div>

                        <!-- Boutons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('help.index') }}" class="btn btn-outline-secondary">
                                <i class="bx bx-arrow-back me-1"></i>
                                Retour à l'aide
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-send me-1"></i>
                                Envoyer le message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Informations de contact -->
        <div class="col-lg-4">
            <!-- Canaux de support -->
            <div class="card contact-card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-support me-2 text-success"></i>
                        Support Disponible
                    </h5>
                </div>
                <div class="card-body">
                    <div class="contact-info-item mb-3">
                        <h6 class="mb-1">
                            <i class="bx bx-time text-primary me-2"></i>
                            Temps de réponse
                        </h6>
                        <p class="text-muted mb-0">Moins de 24h en moyenne</p>
                    </div>

                    <div class="contact-info-item mb-3">
                        <h6 class="mb-1">
                            <i class="bx bx-calendar text-info me-2"></i>
                            Horaires
                        </h6>
                        <p class="text-muted mb-0">
                            Lun-Ven: 8h-18h<br>
                            Sam: 9h-15h
                        </p>
                    </div>

                    <div class="contact-info-item">
                        <h6 class="mb-1">
                            <i class="bx bx-chat text-warning me-2"></i>
                            Urgences
                        </h6>
                        <p class="text-muted mb-0">Support prioritaire pour les problèmes critiques</p>
                    </div>
                </div>
            </div>

            <!-- Ressources utiles -->
            <div class="card contact-card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-book me-2 text-info"></i>
                        Ressources Utiles
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <a href="{{ route('help.faq') }}" class="list-group-item list-group-item-action border-0 px-0">
                            <i class="bx bx-chat me-2 text-primary"></i>
                            Questions Fréquentes
                        </a>
                        <a href="{{ route('help.tutorials') }}" class="list-group-item list-group-item-action border-0 px-0">
                            <i class="bx bx-play-circle me-2 text-success"></i>
                            Tutoriels Vidéo
                        </a>
                        <a href="{{ route('help.documentation') }}" class="list-group-item list-group-item-action border-0 px-0">
                            <i class="bx bx-book-open me-2 text-info"></i>
                            Documentation
                        </a>
                        <a href="{{ route('help.shortcuts') }}" class="list-group-item list-group-item-action border-0 px-0">
                            <i class="bx bx-keyboard me-2 text-warning"></i>
                            Raccourcis Clavier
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
document.addEventListener('DOMContentLoaded', function() {
    // Auto-complétion du sujet selon la catégorie
    const categorySelect = document.getElementById('category');
    const subjectInput = document.getElementById('subject');

    const subjectSuggestions = {
        'bug': 'Problème avec ',
        'feature': 'Demande: ',
        'question': 'Question sur ',
        'other': ''
    };

    categorySelect.addEventListener('change', function() {
        const suggestion = subjectSuggestions[this.value] || '';
        if (suggestion && !subjectInput.value) {
            subjectInput.value = suggestion;
            subjectInput.focus();
            subjectInput.setSelectionRange(suggestion.length, suggestion.length);
        }
    });

    // Validation du formulaire
    const form = document.querySelector('.contact-form');
    form.addEventListener('submit', function(e) {
        const message = document.getElementById('message').value.trim();

        if (message.length < 10) {
            e.preventDefault();
            alert('Veuillez saisir un message plus détaillé (au moins 10 caractères).');
            return false;
        }
    });
});
</script>
@endpush
