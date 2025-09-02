@extends('layouts.sneat')

@section('title', 'Mon Profil')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Paramètres /</span> Mon Profil
    </h4>

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <h5 class="card-header">Informations du profil</h5>
                <div class="card-body">
                    <div class="row">
                        <!-- Section Avatar -->
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Photo de profil</h6>
                                </div>
                                <div class="card-body">
                                    @include('components.avatar-upload')
                                </div>
                            </div>
                        </div>

                        <!-- Section Informations -->
                        <div class="col-md-8">
                            <form id="formAccountSettings" method="POST" action="{{ route('profile.update') }}">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="name" class="form-label">Nom complet</label>
                                        <input class="form-control" type="text" id="name" name="name"
                                               value="{{ old('name', Auth::user()->name) }}" />
                                        @error('name')
                                            <div class="form-text text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label for="email" class="form-label">E-mail</label>
                                        <input class="form-control" type="email" id="email" name="email"
                                               value="{{ old('email', Auth::user()->email) }}" />
                                        @error('email')
                                            <div class="form-text text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label for="role" class="form-label">Rôle</label>
                                        <input type="text" class="form-control" id="role"
                                               value="{{ Auth::user()->role ?? 'Utilisateur' }}" readonly />
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label for="created_at" class="form-label">Membre depuis</label>
                                        <input type="text" class="form-control" id="created_at"
                                               value="{{ Auth::user()->created_at?->format('d/m/Y') }}" readonly />
                                    </div>
                                </div>

                                <div class="mt-2">
                                    <button type="submit" class="btn btn-primary me-2">
                                        <i class="bx bx-save me-1"></i>Enregistrer
                                    </button>
                                    <button type="reset" class="btn btn-outline-secondary">
                                        <i class="bx bx-reset me-1"></i>Annuler
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section Changement de mot de passe -->
            <div class="card">
                <h5 class="card-header">Sécurité</h5>
                <div class="card-body">
                    <form id="formChangePassword" method="POST" action="{{ route('profile.password') }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label for="current_password" class="form-label">Mot de passe actuel</label>
                                <input class="form-control" type="password" id="current_password"
                                       name="current_password" />
                                @error('current_password')
                                    <div class="form-text text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="w-100"></div>

                            <div class="mb-3 col-md-6">
                                <label for="password" class="form-label">Nouveau mot de passe</label>
                                <input class="form-control" type="password" id="password"
                                       name="password" />
                                @error('password')
                                    <div class="form-text text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                                <input class="form-control" type="password" id="password_confirmation"
                                       name="password_confirmation" />
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="bx bx-lock me-1"></i>Changer le mot de passe
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Gestion des formulaires
document.getElementById('formAccountSettings').addEventListener('submit', function(e) {
    // Vous pouvez ajouter une validation supplémentaire ici
});

document.getElementById('formChangePassword').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirmation = document.getElementById('password_confirmation').value;

    if (password !== confirmation) {
        e.preventDefault();
        alert('Les mots de passe ne correspondent pas');
    }
});

// Afficher les messages de succès
@if(session('success'))
    // Utiliser SweetAlert2 ou Toastr si disponible, sinon simple alert
    setTimeout(() => {
        alert('{{ session("success") }}');
    }, 100);
@endif
</script>
@endpush
