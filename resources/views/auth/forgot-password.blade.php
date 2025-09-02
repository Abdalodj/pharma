<x-auth-clean title="Mot de passe oublié">
    <h4 class="auth-title">Mot de passe oublié ? 🔒</h4>
    <p class="auth-subtitle">Pas de problème ! Entrez votre email et nous vous enverrons un lien de réinitialisation</p>

    <x-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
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
                Envoyer le lien
            </button>
        </div>
    </form>

    <p class="text-center">
        <a href="{{ route('login') }}" class="text-primary text-decoration-none fw-medium">
            <i class="bx bx-chevron-left scaleX-n1-rtl bx-sm"></i>
            Retour à la connexion
        </a>
    </p>
</x-auth-clean>
