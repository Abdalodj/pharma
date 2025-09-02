<x-auth-clean title="Vérification de l'email">
    <h4 class="auth-title">Vérifiez votre email 📧</h4>
    <p class="auth-subtitle">
        Merci de vous être inscrit ! Avant de commencer, pouvez-vous vérifier votre adresse email en cliquant sur le lien que nous venons de vous envoyer ?
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success mb-4" role="alert">
            <i class="bx bx-check-circle me-2"></i>
            Un nouveau lien de vérification a été envoyé à votre adresse email.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <div class="mb-4">
            <button type="submit" class="btn btn-primary d-grid w-100">
                Renvoyer l'email
            </button>
        </div>
    </form>

    <p class="text-center">
        <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-link text-muted text-decoration-none p-0">
                <i class="bx bx-log-out me-1"></i>
                Se déconnecter
            </button>
        </form>
    </p>
</x-auth-clean>
