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
            <div class="nav-item d-flex align-items-center position-relative">
                <i class="bx bx-search fs-4 lh-0"></i>
                <input type="text" class="form-control border-0 shadow-none" placeholder="Rechercher médicaments..." aria-label="Search..." id="global-search" autocomplete="off" />
                <!-- Dropdown résultats de recherche -->
                <div class="dropdown-menu search-dropdown" id="search-results" style="min-width: 400px; max-height: 400px; overflow-y: auto; display: none;">
                    <div class="dropdown-header d-flex justify-content-between align-items-center">
                        <span>Résultats de recherche</span>
                        <small class="text-muted" id="search-count">0 résultat</small>
                    </div>
                    <div id="search-content">
                        <!-- Les résultats seront chargés ici -->
                    </div>
                </div>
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
    // Recherche globale améliorée
    const globalSearch = document.getElementById('global-search');
    const searchResults = document.getElementById('search-results');
    const searchContent = document.getElementById('search-content');
    const searchCount = document.getElementById('search-count');
    
    if (globalSearch) {
        let searchTimeout;
        let isSearchOpen = false;

        // Événement de saisie
        globalSearch.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();

            if (query.length >= 2) {
                searchTimeout = setTimeout(() => {
                    performGlobalSearch(query);
                }, 300);
            } else {
                hideSearchResults();
            }
        });

        // Gestion du focus
        globalSearch.addEventListener('focus', function() {
            if (this.value.trim().length >= 2 && !isSearchOpen) {
                performGlobalSearch(this.value.trim());
            }
        });

        // Masquer les résultats au clic extérieur
        document.addEventListener('click', function(e) {
            if (!globalSearch.contains(e.target) && !searchResults.contains(e.target)) {
                hideSearchResults();
            }
        });

        // Navigation clavier
        globalSearch.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                hideSearchResults();
                this.blur();
            }
        });
    }

    // Fonction de recherche globale
    function performGlobalSearch(query) {
        // Afficher un loader
        showSearchLoader();

        fetch(`/api/search?q=${encodeURIComponent(query)}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            displaySearchResults(data);
        })
        .catch(error => {
            console.error('Erreur lors de la recherche:', error);
            showSearchError();
        });
    }

    // Afficher les résultats de recherche
    function displaySearchResults(data) {
        if (!data.results || data.total === 0) {
            showNoResults(data.query);
            return;
        }

        let html = '';
        
        // Produits
        if (data.results.produits && data.results.produits.length > 0) {
            html += '<div class="dropdown-divider"></div>';
            html += '<h6 class="dropdown-header"><i class="bx bx-capsule me-2"></i>Produits</h6>';
            data.results.produits.forEach(item => {
                html += `
                    <a class="dropdown-item search-item" href="${item.url}">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <i class="bx ${item.icon}"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">${item.title}</div>
                                <small class="text-muted">${item.subtitle}</small>
                                <div class="text-success fw-bold">${item.price}</div>
                            </div>
                        </div>
                    </a>
                `;
            });
        }

        // Fournisseurs
        if (data.results.fournisseurs && data.results.fournisseurs.length > 0) {
            html += '<div class="dropdown-divider"></div>';
            html += '<h6 class="dropdown-header"><i class="bx bx-building me-2"></i>Fournisseurs</h6>';
            data.results.fournisseurs.forEach(item => {
                html += `
                    <a class="dropdown-item search-item" href="${item.url}">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-info">
                                    <i class="bx ${item.icon}"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">${item.title}</div>
                                <small class="text-muted">${item.subtitle}</small>
                            </div>
                        </div>
                    </a>
                `;
            });
        }

        // Mouvements
        if (data.results.mouvements && data.results.mouvements.length > 0) {
            html += '<div class="dropdown-divider"></div>';
            html += '<h6 class="dropdown-header"><i class="bx bx-transfer me-2"></i>Mouvements</h6>';
            data.results.mouvements.forEach(item => {
                html += `
                    <a class="dropdown-item search-item" href="${item.url}">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-warning">
                                    <i class="bx ${item.icon}"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">${item.title}</div>
                                <small class="text-muted">${item.subtitle}</small>
                                <small class="text-muted d-block">${item.description}</small>
                            </div>
                        </div>
                    </a>
                `;
            });
        }

        // Suggestions
        if (data.suggestions && data.suggestions.length > 0) {
            html += '<div class="dropdown-divider"></div>';
            html += '<h6 class="dropdown-header"><i class="bx bx-bulb me-2"></i>Suggestions</h6>';
            data.suggestions.forEach(suggestion => {
                html += `
                    <a class="dropdown-item search-suggestion" href="#" onclick="searchSuggestion('${suggestion}')">
                        <i class="bx bx-search me-2"></i>${suggestion}
                    </a>
                `;
            });
        }

        searchContent.innerHTML = html;
        searchCount.textContent = `${data.total} résultat${data.total > 1 ? 's' : ''}`;
        showSearchResults();
    }

    // Afficher le loader de recherche
    function showSearchLoader() {
        searchContent.innerHTML = `
            <div class="text-center py-3">
                <div class="spinner-border spinner-border-sm text-primary" role="status">
                    <span class="visually-hidden">Recherche...</span>
                </div>
                <div class="mt-2 text-muted">Recherche en cours...</div>
            </div>
        `;
        searchCount.textContent = 'Recherche...';
        showSearchResults();
    }

    // Afficher l'erreur de recherche
    function showSearchError() {
        searchContent.innerHTML = `
            <div class="text-center py-3">
                <i class="bx bx-error text-danger bx-lg"></i>
                <div class="text-muted mt-2">Erreur lors de la recherche</div>
            </div>
        `;
        searchCount.textContent = 'Erreur';
        showSearchResults();
    }

    // Afficher "Aucun résultat"
    function showNoResults(query) {
        searchContent.innerHTML = `
            <div class="text-center py-3">
                <i class="bx bx-search text-muted bx-lg"></i>
                <div class="text-muted mt-2">Aucun résultat pour "${query}"</div>
                <small class="text-muted">Essayez avec d'autres mots-clés</small>
            </div>
        `;
        searchCount.textContent = 'Aucun résultat';
        showSearchResults();
    }

    // Afficher les résultats
    function showSearchResults() {
        searchResults.style.display = 'block';
        searchResults.classList.add('show');
        isSearchOpen = true;
    }

    // Masquer les résultats
    function hideSearchResults() {
        searchResults.style.display = 'none';
        searchResults.classList.remove('show');
        isSearchOpen = false;
    }

    // Recherche par suggestion
    window.searchSuggestion = function(suggestion) {
        globalSearch.value = suggestion;
        performGlobalSearch(suggestion);
    };

    // Notifications temps réel
    loadNotifications();
    setInterval(loadNotifications, 60000); // Rafraîchir toutes les minutes

    function loadNotifications() {
        fetch('/api/notifications', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            updateNotificationBadge(data.unread_count);
        })
        .catch(error => {
            console.error('Erreur lors du chargement des notifications:', error);
        });
    }

    function updateNotificationBadge(count) {
        const badges = document.querySelectorAll('.alert-badge');
        badges.forEach(badge => {
            if (count > 0) {
                badge.textContent = count > 99 ? '99+' : count;
                badge.style.display = 'block';
            } else {
                badge.style.display = 'none';
            }
        });
    }
});
</script>

<style>
.search-dropdown {
    position: absolute !important;
    top: 100% !important;
    left: 0 !important;
    z-index: 9999 !important;
    border: 1px solid var(--bs-border-color) !important;
    border-radius: var(--bs-border-radius) !important;
    box-shadow: 0 0.25rem 1rem rgba(0, 0, 0, 0.15) !important;
    background: var(--bs-body-bg) !important;
}

.search-item:hover {
    background-color: var(--bs-gray-100) !important;
}

.search-suggestion:hover {
    background-color: var(--bs-primary-bg-subtle) !important;
}

.alert-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    min-width: 18px;
    height: 18px;
    padding: 0;
    font-size: 0.7rem;
    line-height: 18px;
    border-radius: 50%;
    display: none;
}

.notification-item:hover {
    background-color: var(--bs-gray-100);
}

/* Animation pour les badges de notification */
.alert-badge {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}
</style>
