<!-- Navbar -->
<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
            <i class="bx bx-menu bx-sm"></i>
        </a>
    </div>

    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
        <!-- Search -->
        <div class="navbar-nav align-items-center">
            <div class="nav-item d-flex align-items-center">
                <i class="bx bx-search fs-4 lh-0"></i>
                <input type="text" class="form-control border-0 shadow-none" placeholder="Rechercher médicaments..." aria-label="Search..." id="global-search" />
            </div>
        </div>
        <!-- /Search -->

        <ul class="navbar-nav flex-row align-items-center ms-auto">
            <!-- Place this tag where you want the button to render. -->
            <li class="nav-item lh-1 me-3">
                <span class="fw-semibold d-block">{{ now()->format('d/m/Y H:i') }}</span>
                <small class="text-muted">{{ now()->locale('fr')->translatedFormat('l') }}</small>
            </li>

            <!-- Quick Actions -->
            <li class="nav-item dropdown-style-switcher dropdown me-2 me-xl-0">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <i class="bx bx-plus-circle bx-sm"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end dropdown-styles">
                    <li>
                        <a class="dropdown-item" href="{{ route('ventes.create') }}">
                            <span class="align-middle"><i class="bx bx-cart me-2"></i>Nouvelle vente</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('produits.create') }}">
                            <span class="align-middle"><i class="bx bx-capsule me-2"></i>Ajouter produit</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('receptions.create') }}">
                            <span class="align-middle"><i class="bx bx-package me-2"></i>Réception stock</span>
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="{{ route('fournisseurs.create') }}">
                            <span class="align-middle"><i class="bx bx-building me-2"></i>Nouveau fournisseur</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Notifications -->
            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="position-relative">
                        <i class="bx bx-bell bx-sm"></i>
                        @if(isset($notifications_count) && $notifications_count > 0)
                        <span class="badge badge-center rounded-pill bg-danger alert-badge">{{ $notifications_count }}</span>
                        @endif
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" style="min-width: 300px;">
                    <li>
                        <h6 class="dropdown-header">
                            Notifications
                            @if(isset($notifications_count) && $notifications_count > 0)
                            <span class="badge bg-primary ms-2">{{ $notifications_count }}</span>
                            @endif
                        </h6>
                    </li>
                    <li><hr class="dropdown-divider"></li>

                    @if(isset($recent_notifications) && count($recent_notifications) > 0)
                        @foreach($recent_notifications->take(5) as $notification)
                        <li>
                            <a class="dropdown-item notification-item" href="{{ $notification->url ?? '#' }}">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar avatar-online">
                                            <span class="avatar-initial rounded-circle bg-label-{{ $notification->type == 'warning' ? 'warning' : ($notification->type == 'danger' ? 'danger' : 'info') }}">
                                                @switch($notification->category)
                                                    @case('stock')
                                                        <i class="bx bx-package"></i>
                                                        @break
                                                    @case('expiration')
                                                        <i class="bx bx-time"></i>
                                                        @break
                                                    @case('vente')
                                                        <i class="bx bx-cart"></i>
                                                        @break
                                                    @default
                                                        <i class="bx bx-bell"></i>
                                                @endswitch
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="fw-semibold d-block">{{ $notification->title }}</span>
                                        <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            </a>
                        </li>
                        @endforeach
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-center" href="{{ route('alertes.index') }}">
                                Voir toutes les notifications
                            </a>
                        </li>
                    @else
                    <li>
                        <div class="dropdown-item text-center text-muted">
                            <i class="bx bx-bell-off bx-sm me-2"></i>
                            Aucune nouvelle notification
                        </div>
                    </li>
                    @endif
                </ul>
            </li>
            <!--/ Notifications -->

            <!-- User -->
            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                        @auth
                            @if(Auth::user()->hasCustomAvatar())
                                <img src="{{ Auth::user()->avatar_url }}" alt="Avatar" class="w-px-40 h-auto rounded-circle" />
                            @else
                                <span class="avatar-initial rounded-circle bg-label-primary">
                                    {{ Auth::user()->initials }}
                                </span>
                            @endif
                        @else
                            <span class="avatar-initial rounded-circle bg-label-secondary">
                                <i class="bx bx-user"></i>
                            </span>
                        @endauth
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    @auth
                    <li>
                        <a class="dropdown-item" href="#">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar avatar-online">
                                        @if(Auth::user()->hasCustomAvatar())
                                            <img src="{{ Auth::user()->avatar_url }}" alt="Avatar" class="w-px-40 h-auto rounded-circle" />
                                        @else
                                            <span class="avatar-initial rounded-circle bg-label-primary">
                                                {{ Auth::user()->initials }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <span class="fw-semibold d-block">{{ Auth::user()->name ?? 'Utilisateur' }}</span>
                                    <small class="text-muted">{{ Auth::user()->role ?? 'Utilisateur' }}</small>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <div class="dropdown-divider"></div>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('profile.index') }}">
                            <i class="bx bx-user me-2"></i>
                            <span class="align-middle">Mon profil</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('parametres.index') }}">
                            <i class="bx bx-cog me-2"></i>
                            <span class="align-middle">Paramètres</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('alertes.index') }}">
                            <span class="d-flex align-items-center align-middle">
                                <i class="flex-shrink-0 bx bx-bell me-2"></i>
                                <span class="flex-grow-1 align-middle">Alertes</span>
                                @if(isset($notifications_count) && $notifications_count > 0)
                                <span class="flex-shrink-0 badge badge-center rounded-pill bg-danger">{{ $notifications_count }}</span>
                                @endif
                            </span>
                        </a>
                    </li>
                    <li>
                        <div class="dropdown-divider"></div>
                    </li>
                    <li>
                        <a class="dropdown-item" href="javascript:void(0);" onclick="document.getElementById('logout-form').submit();">
                            <i class="bx bx-power-off me-2"></i>
                            <span class="align-middle">Déconnexion</span>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </li>
                    @else
                    <li>
                        <a class="dropdown-item" href="{{ route('login') }}">
                            <i class="bx bx-log-in me-2"></i>
                            <span class="align-middle">Connexion</span>
                        </a>
                    </li>
                    @endauth
                </ul>
            </li>
            <!--/ User -->
        </ul>
    </div>
</nav>
<!-- / Navbar -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Recherche globale
    const globalSearch = document.getElementById('global-search');
    if (globalSearch) {
        let searchTimeout;
        globalSearch.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();

            if (query.length >= 2) {
                searchTimeout = setTimeout(() => {
                    performGlobalSearch(query);
                }, 300);
            }
        });
    }
});

function performGlobalSearch(query) {
    // Implémentation de la recherche globale
    // Cette fonction sera développée pour rechercher dans les médicaments, ventes, etc.
    console.log('Recherche globale:', query);

    // Exemple d'implémentation avec fetch API
    fetch(`/api/search?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
            // Afficher les résultats dans un dropdown
            displaySearchResults(data);
        })
        .catch(error => {
            console.error('Erreur lors de la recherche:', error);
        });
}

function displaySearchResults(results) {
    // Affichage des résultats de recherche
    // À implémenter selon les besoins
}
</script>
