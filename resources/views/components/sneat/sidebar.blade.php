<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ route('dashboard') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <svg width="25" viewBox="0 0 25 42" version="1.1" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <path d="M13.7918663,0.358365126 L3.39788168,7.44174259 C0.566865006,9.69408886 -0.379795268,12.4788597 0.557900856,15.7960551 C0.68998853,16.2305145 1.09562888,17.7872135 3.12357076,19.2293357 C3.8146334,19.7207684 5.32369333,20.3834223 7.65075054,21.2172976 L7.59773219,21.2525164 L2.63468769,24.5493413 C0.445452254,26.3002124 0.0884951797,28.5083815 1.56381646,31.1738486 C2.83770406,32.8170431 5.20850219,33.2640127 7.09180128,32.5391577 C8.347334,32.0559211 11.4559176,30.0011079 16.4175519,26.3747182 C18.0338572,24.4997857 18.6973423,22.4544883 18.4080071,20.2388261 C17.963753,17.5346866 16.1776345,15.5799961 13.0496516,14.3747546 L10.9194936,13.4715819 L18.6192054,7.984237 L13.7918663,0.358365126 Z" id="path-1"></path>
                        <path d="M5.47320593,6.00457225 C4.05321814,8.216144 4.36334763,10.0722806 6.40359441,11.5729822 C8.61520715,12.571656 10.0999176,13.2171421 10.8577257,13.5094407 L15.5088241,14.433041 L18.6192054,7.984237 C15.5364148,3.11535317 13.9273018,0.573395879 13.7918663,0.358365126 C13.5790555,0.511491653 10.8061687,2.3935607 5.47320593,6.00457225 Z" id="path-3"></path>
                        <path d="M7.50063644,21.2294429 L12.3234468,23.3159332 C14.1688022,24.7579751 14.397098,26.4880487 13.008334,28.506154 C11.6195701,30.5242593 10.3099883,31.790241 9.07958868,32.3040991 C5.78142938,33.4346997 4.13234973,34 4.13234973,34 C4.13234973,34 2.75489982,33.0538207 2.37032616e-14,31.1614621 C-0.55822714,27.8186216 -0.55822714,26.0572515 -4.05231404e-15,25.8773518 C0.83734071,25.6075023 2.77988457,22.8248993 3.3049379,22.52991 C3.65497346,22.3332504 5.05353963,21.8997614 7.50063644,21.2294429 Z" id="path-4"></path>
                        <path d="M20.6,7.13333333 L25.6,13.8 C26.2627417,14.6634764 26.0251158,15.9592531 24.9557283,16.5 L17.8,20.9333333 C15.968037,21.9592889 14.5432929,21.9592889 13.6,20.9333333 L7.4,14.1333333 C6.73725828,13.2698569 6.97488403,11.9740802 8.04427146,11.4333333 L15.2,6.98 C17.0319629,5.95404442 18.4567071,5.95404442 19.4,6.98 Z" id="path-5"></path>
                    </defs>
                    <g id="g-app-brand" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                        <g id="Brand-Logo" transform="translate(-27.000000, -15.000000)">
                            <g id="Icon" transform="translate(27.000000, 15.000000)">
                                <g id="Mask" transform="translate(0.000000, 8.000000)">
                                    <mask id="mask-2" fill="white">
                                        <use xlink:href="#path-1"></use>
                                    </mask>
                                    <use fill="#696cff" xlink:href="#path-1"></use>
                                    <g id="Path-3" mask="url(#mask-2)">
                                        <use fill="#696cff" xlink:href="#path-3"></use>
                                        <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-3"></use>
                                    </g>
                                    <g id="Path-4" mask="url(#mask-2)">
                                        <use fill="#696cff" xlink:href="#path-4"></use>
                                        <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-4"></use>
                                    </g>
                                </g>
                                <g id="Triangle" transform="translate(19.000000, 11.000000) rotate(-300.000000) translate(-19.000000, -11.000000) ">
                                    <use fill="#696cff" xlink:href="#path-5"></use>
                                    <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-5"></use>
                                </g>
                            </g>
                        </g>
                    </g>
                </svg>
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2 pharmacy-brand">Pharmacie</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Tableau de bord</div>
            </a>
        </li>

        <!-- Gestion des médicaments -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Inventaire</span>
        </li>

        <li class="menu-item {{ request()->is('produits*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-capsule"></i>
                <div data-i18n="Layouts">Produits</div>
            </a>

            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('produits.index') ? 'active' : '' }}">
                    <a href="{{ route('produits.index') }}" class="menu-link">
                        <div data-i18n="Without menu">Liste des produits</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('produits.create') ? 'active' : '' }}">
                    <a href="{{ route('produits.create') }}" class="menu-link">
                        <div data-i18n="Without navbar">Ajouter un produit</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('lots.index') ? 'active' : '' }}">
                    <a href="{{ route('lots.index') }}" class="menu-link">
                        <div data-i18n="Container">Gestion des lots</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Gestion du stock -->
        <li class="menu-item {{ request()->is('mouvements*') || request()->is('stock*') || request()->is('receptions*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-package"></i>
                <div data-i18n="Account Settings">Gestion du stock</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('stock.vue-ensemble') ? 'active' : '' }}">
                    <a href="{{ route('stock.vue-ensemble') }}" class="menu-link">
                        <div data-i18n="Notifications">Vue d'ensemble</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('mouvements.index') ? 'active' : '' }}">
                    <a href="{{ route('mouvements.index') }}" class="menu-link">
                        <div data-i18n="Notifications">Historique</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('receptions.index') ? 'active' : '' }}">
                    <a href="{{ route('receptions.index') }}" class="menu-link">
                        <div data-i18n="Connections">Réception</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('receptions.create') ? 'active' : '' }}">
                    <a href="{{ route('receptions.create') }}" class="menu-link">
                        <div data-i18n="Connections">Nouvelle réception</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Ventes -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Commerce</span>
        </li>

        <li class="menu-item {{ request()->is('ventes*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-cart"></i>
                <div data-i18n="Authentications">Ventes</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('ventes.caisse') ? 'active' : '' }}">
                    <a href="{{ route('ventes.caisse') }}" class="menu-link">
                        <div data-i18n="Basic">💰 Interface Caisse</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('ventes.create') ? 'active' : '' }}">
                    <a href="{{ route('ventes.create') }}" class="menu-link">
                        <div data-i18n="Basic">Nouvelle vente</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('ventes.index') ? 'active' : '' }}">
                    <a href="{{ route('ventes.index') }}" class="menu-link">
                        <div data-i18n="Basic">Historique des ventes</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Fournisseurs -->
        <li class="menu-item {{ request()->is('fournisseurs*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-building"></i>
                <div data-i18n="Misc">Fournisseurs</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('fournisseurs.index') ? 'active' : '' }}">
                    <a href="{{ route('fournisseurs.index') }}" class="menu-link">
                        <div data-i18n="Error">Liste des fournisseurs</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('fournisseurs.create') ? 'active' : '' }}">
                    <a href="{{ route('fournisseurs.create') }}" class="menu-link">
                        <div data-i18n="Under Maintenance">Ajouter fournisseur</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Rapports -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Analyses</span>
        </li>

        <li class="menu-item {{ request()->is('reports*') || request()->is('perimes*') || request()->is('bordereaux*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-bar-chart-alt-2"></i>
                <div data-i18n="User interface">Rapports</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('reports.index') ? 'active' : '' }}">
                    <a href="{{ route('reports.index') }}" class="menu-link">
                        <div data-i18n="Accordion">Index des rapports</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('reports.stock') ? 'active' : '' }}">
                    <a href="{{ route('reports.stock') }}" class="menu-link">
                        <div data-i18n="Alerts">Rapport de stock</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('reports.financier') ? 'active' : '' }}">
                    <a href="{{ route('reports.financier') }}" class="menu-link">
                        <div data-i18n="Badges">Rapport financier</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('perimes.index') ? 'active' : '' }}">
                    <a href="{{ route('perimes.index') }}" class="menu-link">
                        <div data-i18n="Buttons">Produits périmés</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('bordereaux.index') ? 'active' : '' }}">
                    <a href="{{ route('bordereaux.index') }}" class="menu-link">
                        <div data-i18n="Buttons">Bordereaux</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Alertes -->
        <li class="menu-item {{ request()->routeIs('alertes*') ? 'active' : '' }}">
            <a href="{{ route('alertes.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-bell"></i>
                <div data-i18n="Extended UI">Alertes</div>
                @if(isset($alertes_count) && $alertes_count > 0)
                <span class="badge badge-center rounded-pill bg-danger alert-badge">{{ $alertes_count }}</span>
                @endif
            </a>
        </li>

        <!-- Administration -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Administration</span>
        </li>

        <li class="menu-item {{ request()->routeIs('parametres*') ? 'active' : '' }}">
            <a href="{{ route('parametres.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-cog"></i>
                <div data-i18n="Tables">Paramètres</div>
            </a>
        </li>

        <li class="menu-item {{ request()->is('securite*') || request()->is('audits*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-shield"></i>
                <div data-i18n="Forms & Tables">Sécurité</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('securite.index') ? 'active' : '' }}">
                    <a href="{{ route('securite.index') }}" class="menu-link">
                        <div data-i18n="Basic Inputs">Tableau de bord</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('securite.audit-logs') ? 'active' : '' }}">
                    <a href="{{ route('securite.audit-logs') }}" class="menu-link">
                        <div data-i18n="Input groups">Logs d'audit</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('securite.backups') ? 'active' : '' }}">
                    <a href="{{ route('securite.backups') }}" class="menu-link">
                        <div data-i18n="Input groups">Sauvegardes</div>
                    </a>
                </li>
            </ul>
        </li>

        <li class="menu-item {{ request()->is('performance*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-tachometer"></i>
                <div data-i18n="Performance">Performance</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('performance.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('performance.dashboard') }}" class="menu-link">
                        <div data-i18n="Dashboard">Dashboard</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('performance.index') ? 'active' : '' }}">
                    <a href="{{ route('performance.index') }}" class="menu-link">
                        <div data-i18n="System">Système</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Support -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Support</span>
        </li>

        <li class="menu-item {{ request()->is('help*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-help-circle"></i>
                <div data-i18n="Support">Aide</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('help.index') ? 'active' : '' }}">
                    <a href="{{ route('help.index') }}" class="menu-link">
                        <div data-i18n="Centre d'aide">Centre d'aide</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('help.faq') ? 'active' : '' }}">
                    <a href="{{ route('help.faq') }}" class="menu-link">
                        <div data-i18n="FAQ">Questions fréquentes</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('help.tutorials') ? 'active' : '' }}">
                    <a href="{{ route('help.tutorials') }}" class="menu-link">
                        <div data-i18n="Tutorials">Tutoriels</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('help.contact') ? 'active' : '' }}">
                    <a href="{{ route('help.contact') }}" class="menu-link">
                        <div data-i18n="Contact">Nous contacter</div>
                    </a>
                </li>
            </ul>
        </li>

        <li class="menu-item {{ request()->routeIs('help.documentation') ? 'active' : '' }}">
            <a href="{{ route('help.documentation') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-book-open"></i>
                <div data-i18n="Documentation">Documentation</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('help.shortcuts') ? 'active' : '' }}">
            <a href="{{ route('help.shortcuts') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-keyboard"></i>
                <div data-i18n="Shortcuts">Raccourcis</div>
            </a>
        </li>
    </ul>
</aside>
<!-- / Menu -->
