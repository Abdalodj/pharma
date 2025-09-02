<x-auth-clean title="Mot de passe oublié">
    <h4 class="auth-title">Mot de passe oublié ? 🔒</h4>
    <p class="auth-subtitle">Aucun problème ! Indiquez-nous votre adresse email et nous vous enverrons un lien de réinitialisation</p>

    <!-- Session Status -->
    @if (session('status'))
        <div class="alert-success">
            {{ session('status') }}
        </div>
    @endif

    <form id="formAuthentication" action="{{ route('password.email') }}" method="POST">
        @csrf

        <!-- Email Address -->
        <div class="mb-4">
            <label class="form-label" for="email">Email</label>
            <input type="email"
                   id="email"
                   name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="Entrez votre email"
                   value="{{ old('email') }}"
                   required
                   autofocus />
            @error('email')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Submit Button -->
        <div class="mb-4">
            <button type="submit" class="btn btn-primary d-grid w-100">
                Envoyer le lien de réinitialisation
            </button>
        </div>
    </form>

    <div class="text-center">
        <a href="{{ route('login') }}" class="d-flex align-items-center justify-content-center text-primary text-decoration-none">
            <i class="bx bx-chevron-left bx-sm me-1"></i>
            Retour à la connexion
        </a>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Form submission with loading state
            const form = document.getElementById('formAuthentication');
            form.addEventListener('submit', function(e) {
                const btn = this.querySelector('button[type="submit"]');
                btn.innerHTML = 'Envoi en cours...';
                btn.disabled = true;
            });
        });
    </script>
    @endpush
</x-auth-clean>
