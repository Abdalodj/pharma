@extends('layouts.sneat')

@section('title', 'Questions Fréquentes - PharmaStock')

@push('styles')
<style>
.faq-item {
    border: 1px solid var(--bs-border-color);
    border-radius: 0.375rem;
    margin-bottom: 1rem;
    transition: all 0.2s ease;
}

.faq-item:hover {
    border-color: var(--bs-primary);
    box-shadow: 0 2px 8px rgba(0,0,0,.1);
}

.faq-question {
    background: none;
    border: none;
    width: 100%;
    text-align: left;
    padding: 1.25rem;
    font-weight: 500;
    color: var(--bs-body-color);
    position: relative;
    cursor: pointer;
}

.faq-question:after {
    content: '+';
    position: absolute;
    right: 1.25rem;
    top: 50%;
    transform: translateY(-50%);
    font-size: 1.5rem;
    transition: transform 0.2s ease;
}

.faq-question[aria-expanded="true"]:after {
    content: '−';
    transform: translateY(-50%) rotate(180deg);
}

.faq-answer {
    padding: 0 1.25rem 1.25rem;
    color: var(--bs-text-muted);
    line-height: 1.6;
}

.category-badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.75rem;
    border-radius: 1rem;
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
            <li class="breadcrumb-item active">Questions Fréquentes</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="card-title mb-2">
                                <i class="bx bx-chat text-primary me-2"></i>
                                Questions Fréquentes
                            </h2>
                            <p class="text-muted mb-0">
                                Trouvez rapidement des réponses aux questions les plus courantes sur PharmaStock.
                            </p>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bx bx-search"></i>
                                </span>
                                <input type="text" class="form-control" placeholder="Rechercher..." id="faq-search">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ par catégories -->
    @foreach($faqs as $category)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h5 class="card-title mb-0 me-3">
                            @switch($category['category'])
                                @case('Stock')
                                    <i class="bx bx-package text-primary me-2"></i>
                                    @break
                                @case('Ventes')
                                    <i class="bx bx-cart text-success me-2"></i>
                                    @break
                                @case('Rapports')
                                    <i class="bx bx-bar-chart-alt-2 text-info me-2"></i>
                                    @break
                                @default
                                    <i class="bx bx-help-circle text-secondary me-2"></i>
                            @endswitch
                            {{ $category['category'] }}
                        </h5>
                        <span class="category-badge badge bg-label-primary">
                            {{ count($category['questions']) }} question{{ count($category['questions']) > 1 ? 's' : '' }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="accordion" id="accordion{{ $loop->index }}">
                        @foreach($category['questions'] as $questionIndex => $faq)
                        <div class="faq-item">
                            <button class="faq-question" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse{{ $loop->parent->index }}_{{ $questionIndex }}"
                                    aria-expanded="false"
                                    aria-controls="collapse{{ $loop->parent->index }}_{{ $questionIndex }}">
                                {{ $faq['question'] }}
                            </button>
                            <div id="collapse{{ $loop->parent->index }}_{{ $questionIndex }}"
                                 class="collapse"
                                 data-bs-parent="#accordion{{ $loop->parent->index }}">
                                <div class="faq-answer">
                                    {{ $faq['answer'] }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    <!-- Aide supplémentaire -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-light">
                <div class="card-body text-center">
                    <h5 class="card-title">
                        <i class="bx bx-search-alt me-2"></i>
                        Vous ne trouvez pas votre réponse ?
                    </h5>
                    <p class="text-muted mb-3">
                        Notre équipe de support est là pour vous aider avec toutes vos questions spécifiques.
                    </p>
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <a href="{{ route('help.contact') }}" class="btn btn-primary">
                            <i class="bx bx-envelope me-1"></i>
                            Nous contacter
                        </a>
                        <a href="{{ route('help.tutorials') }}" class="btn btn-outline-primary">
                            <i class="bx bx-play-circle me-1"></i>
                            Voir les tutoriels
                        </a>
                        <a href="{{ route('help.documentation') }}" class="btn btn-outline-secondary">
                            <i class="bx bx-book-open me-1"></i>
                            Documentation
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
    // Recherche dans la FAQ
    const searchInput = document.getElementById('faq-search');
    const faqItems = document.querySelectorAll('.faq-item');

    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase().trim();

        faqItems.forEach(item => {
            const question = item.querySelector('.faq-question').textContent.toLowerCase();
            const answer = item.querySelector('.faq-answer').textContent.toLowerCase();

            if (query === '' || question.includes(query) || answer.includes(query)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });

        // Masquer les cartes vides
        document.querySelectorAll('.card').forEach(card => {
            const visibleItems = card.querySelectorAll('.faq-item[style="display: block"], .faq-item:not([style*="display: none"])');
            if (visibleItems.length === 0 && card.querySelector('.faq-item')) {
                card.style.display = 'none';
            } else if (card.querySelector('.faq-item')) {
                card.style.display = 'block';
            }
        });
    });

    // Animation des accordéons
    document.querySelectorAll('.faq-question').forEach(button => {
        button.addEventListener('click', function() {
            // Fermer les autres accordéons dans la même catégorie
            const parent = this.closest('.card-body');
            const allButtons = parent.querySelectorAll('.faq-question');

            allButtons.forEach(otherButton => {
                if (otherButton !== this) {
                    otherButton.setAttribute('aria-expanded', 'false');
                }
            });
        });
    });
});
</script>
@endpush
