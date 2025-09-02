<x-auth-clean title="Inscription">
    <h4 class="auth-title">L'aventure commence ici 🚀</h4>
    <p class="auth-subtitle">Créez votre compte et rejoignez notre système de gestion pharmaceutique moderne</p>

    <form id="formAuthentication" action="{{ route('register') }}" method="POST">
        @csrf

        <!-- Name -->
        <div class="mb-3">
            <label class="form-label" for="name">Nom complet</label>
            <input type="text"
                   id="name"
                   name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   placeholder="Entrez votre nom complet"
                   value="{{ old('name') }}"
                   required
                   autofocus />
            @error('name')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email Address -->
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input type="email"
                   id="email"
                   name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="Entrez votre email"
                   value="{{ old('email') }}"
                   required />
            @error('email')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3 form-password-toggle">
            <label class="form-label" for="password">Mot de passe</label>
            <div class="input-group">
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="············"
                       required />
                <span class="input-group-text cursor-pointer">
                    <i class="bx bx-hide"></i>
                </span>
            </div>
            @error('password')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-3 form-password-toggle">
            <label class="form-label" for="password_confirmation">Confirmer le mot de passe</label>
            <div class="input-group">
                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       class="form-control @error('password_confirmation') is-invalid @enderror"
                       placeholder="············"
                       required />
                <span class="input-group-text cursor-pointer">
                    <i class="bx bx-hide"></i>
                </span>
            </div>
            @error('password_confirmation')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Terms and Conditions -->
        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="terms-conditions" name="terms" required />
                <label class="form-check-label" for="terms-conditions">
                    J'accepte les
                    <a href="javascript:void(0);" class="text-primary text-decoration-none">conditions d'utilisation</a>
                    et la
                    <a href="javascript:void(0);" class="text-primary text-decoration-none">politique de confidentialité</a>
                </label>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="mb-4">
            <button type="submit" class="btn btn-primary d-grid w-100">
                Créer mon compte
            </button>
        </div>
    </form>

    <p class="text-center">
        <span class="text-muted">Vous avez déjà un compte ? </span>
        <a href="{{ route('login') }}" class="text-primary text-decoration-none fw-medium">
            Se connecter
        </a>
    </p>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Password toggle functionality for all password fields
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

            // Form validation
            const form = document.getElementById('formAuthentication');
            form.addEventListener('submit', function(e) {
                const btn = this.querySelector('button[type="submit"]');
                const terms = document.getElementById('terms-conditions');

                if (!terms.checked) {
                    e.preventDefault();
                    terms.focus();
                    return;
                }

                btn.innerHTML = 'Création...';
                btn.disabled = true;
            });

            // Password confirmation validation
            const password = document.getElementById('password');
            const passwordConfirm = document.getElementById('password_confirmation');

            passwordConfirm.addEventListener('input', function() {
                if (password.value !== this.value) {
                    this.setCustomValidity('Les mots de passe ne correspondent pas');
                } else {
                    this.setCustomValidity('');
                }
            });
        });
    </script>
    @endpush
</x-auth-clean>
