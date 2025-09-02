<x-auth-clean title="Confirmer le mot de passe">
    <h4 class="auth-title">Zone sécurisée 🔐</h4>
    <p class="auth-subtitle">Cette zone de l'application est sécurisée. Veuillez confirmer votre mot de passe avant de continuer.</p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div class="mb-3 form-password-toggle">
            <label class="form-label" for="password">Mot de passe</label>
            <div class="input-group">
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="············"
                       required
                       autofocus />
                <span class="input-group-text cursor-pointer">
                    <i class="bx bx-hide"></i>
                </span>
            </div>
            @error('password')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Submit Button -->
        <div class="mb-4">
            <button type="submit" class="btn btn-primary d-grid w-100">
                Confirmer
            </button>
        </div>
    </form>

    <p class="text-center">
        <a href="{{ url()->previous() }}" class="text-primary text-decoration-none fw-medium">
            <i class="bx bx-chevron-left scaleX-n1-rtl bx-sm"></i>
            Retour
        </a>
    </p>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Password toggle functionality
            const passwordToggles = document.querySelectorAll('.form-password-toggle .input-group-text');
            passwordToggles.forEach(toggle => {
                toggle.addEventListener('click', function() {
                    const input = this.closest('.form-password-toggle').querySelector('input');
                    const icon = this.querySelector('i');

                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('bx-hide');
                        icon.classList.add('bx-show');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('bx-show');
                        icon.classList.add('bx-hide');
                    }
                });
            });
        });
    </script>
    @endpush
</x-auth-clean>
