<x-auth-clean title="Connexion">
    <h4 class="auth-title">Bienvenue sur PharmaStock! 👋</h4>
    <p class="auth-subtitle">Veuillez vous connecter à votre compte pour commencer l'aventure</p>

    <!-- Session Status -->
    @if (session('status'))
        <div class="alert-success">
            {{ session('status') }}
        </div>
    @endif

    <form id="formAuthentication" action="{{ route('login') }}" method="POST">
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
            <label class="form-label" for="email">Email ou nom d'utilisateur</label>
            <input type="email"
                   id="email"
                   name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="Entrez votre email ou nom d'utilisateur"
                   value="{{ old('email') }}"
                   required
                   autofocus />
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

        <!-- Remember Me & Forgot Password -->
        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember_me" name="remember" />
                    <label class="form-check-label" for="remember_me">
                        Se souvenir de moi
                    </label>
                </div>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-primary">
                        Mot de passe oublié ?
                    </a>
                @endif
            </div>
        </div>

        <!-- Submit Button -->
        <div class="mb-4">
            <button type="submit" class="btn btn-primary d-grid w-100">
                Connexion
            </button>
        </div>
    </form>

    @if (Route::has('register'))
        <p class="text-center">
            <span class="text-muted">Nouveau sur notre plateforme ? </span>
            <a href="{{ route('register') }}" class="text-primary text-decoration-none fw-medium">
                Créer un compte
            </a>
        </p>
    @endif

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Password toggle functionality
            const passwordToggle = document.querySelector('.form-password-toggle .input-group-text');
            if (passwordToggle) {
                passwordToggle.addEventListener('click', function() {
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
            }

            // Form submission with loading state
            const form = document.getElementById('formAuthentication');
            form.addEventListener('submit', function(e) {
                const btn = this.querySelector('button[type="submit"]');
                btn.innerHTML = 'Connexion...';
                btn.disabled = true;
            });
        });
    </script>
    @endpush
</x-auth-clean>
