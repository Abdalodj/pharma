<!-- Footer -->
<footer class="content-footer footer bg-footer-theme">
    <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
        <div class="mb-2 mb-md-0">
            <div class="d-flex align-items-center">
                <i class="bx bx-plus-medical text-primary me-2"></i>
                <span class="fw-bold pharmacy-brand">PharmaStock</span>
                <span class="text-muted ms-2">v2.1.0</span>
            </div>
            <small class="text-muted">
                © <script>document.write(new Date().getFullYear());</script>
                PharmaStock. Système de gestion pharmaceutique.
            </small>
        </div>
        <div class="d-flex flex-column flex-md-row">
            <div class="me-md-4 mb-2 mb-md-0">
                <a href="{{ route('help.index') }}" class="footer-link me-3" title="Centre d'aide">
                    <i class="bx bx-help-circle me-1"></i>Aide
                </a>
                <a href="{{ route('help.contact') }}" class="footer-link me-3" title="Nous contacter">
                    <i class="bx bx-envelope me-1"></i>Contact
                </a>
                <a href="{{ route('help.documentation') }}" class="footer-link me-3" title="Documentation technique">
                    <i class="bx bx-book me-1"></i>Docs
                </a>
            </div>
            <div>
                <a href="{{ route('help.privacy') }}" class="footer-link me-3" title="Politique de confidentialité">
                    <i class="bx bx-shield me-1"></i>Confidentialité
                </a>
                <a href="{{ route('help.shortcuts') }}" class="footer-link me-3" title="Raccourcis clavier">
                    <i class="bx bx-command me-1"></i>Raccourcis
                </a>
                <a href="javascript:void(0);" class="footer-link" id="footer-status" title="Statut du système">
                    <i class="bx bx-wifi text-success me-1"></i>
                    <span class="status-text">En ligne</span>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Barre d'informations système (masquée par défaut) -->
    <div class="system-info-bar bg-light border-top py-1 d-none" id="system-info">
        <div class="container-xxl">
            <div class="row text-center">
                <div class="col-md-3">
                    <small class="text-muted">
                        <i class="bx bx-server me-1"></i>
                        Laravel {{ app()->version() }}
                    </small>
                </div>
                <div class="col-md-3">
                    <small class="text-muted">
                        <i class="bx bx-time me-1"></i>
                        Uptime: <span id="uptime">{{ gmdate('H:i:s', time() - 1693680000) }}</span>
                    </small>
                </div>
                <div class="col-md-3">
                    <small class="text-muted">
                        <i class="bx bx-user me-1"></i>
                        Utilisateur: {{ Auth::user()->name ?? 'Invité' }}
                    </small>
                </div>
                <div class="col-md-3">
                    <small class="text-muted">
                        <i class="bx bx-calendar me-1"></i>
                        {{ now()->format('d/m/Y H:i') }}
                    </small>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- / Footer -->

<style>
.pharmacy-brand {
    color: var(--bs-primary);
    text-decoration: none;
}

.pharmacy-brand:hover {
    color: var(--bs-primary);
    text-shadow: 0 0 5px rgba(var(--bs-primary-rgb), 0.3);
}

.footer-link {
    color: var(--bs-text-muted);
    text-decoration: none;
    transition: all 0.2s ease;
    font-size: 0.875rem;
}

.footer-link:hover {
    color: var(--bs-primary);
    text-decoration: none;
}

.footer-link i {
    font-size: 0.8rem;
}

.system-info-bar {
    transition: all 0.3s ease;
}

.status-online {
    color: var(--bs-success) !important;
}

.status-offline {
    color: var(--bs-danger) !important;
}

@media (max-width: 768px) {
    .footer-link {
        display: block;
        margin: 0.25rem 0 !important;
    }
    
    .system-info-bar .row > div {
        margin-bottom: 0.5rem;
    }
}

/* Animation pour le statut de connexion */
.footer-link .bx-wifi {
    animation: pulse-wifi 3s infinite;
}

@keyframes pulse-wifi {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.6; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusElement = document.getElementById('footer-status');
    const systemInfo = document.getElementById('system-info');
    const uptimeElement = document.getElementById('uptime');
    
    // Toggle system info au clic sur le statut
    if (statusElement && systemInfo) {
        statusElement.addEventListener('click', function(e) {
            e.preventDefault();
            systemInfo.classList.toggle('d-none');
        });
    }
    
    // Vérification périodique du statut de connexion
    function checkConnectionStatus() {
        fetch('/api/health-check', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (response.ok) {
                updateStatus(true);
            } else {
                updateStatus(false);
            }
        })
        .catch(() => {
            updateStatus(false);
        });
    }
    
    function updateStatus(isOnline) {
        if (!statusElement) return;
        
        const icon = statusElement.querySelector('i');
        const text = statusElement.querySelector('.status-text');
        
        if (isOnline) {
            icon.className = 'bx bx-wifi text-success me-1';
            text.textContent = 'En ligne';
            statusElement.title = 'Système en ligne - Cliquez pour plus d\'infos';
        } else {
            icon.className = 'bx bx-wifi-off text-danger me-1';
            text.textContent = 'Hors ligne';
            statusElement.title = 'Système hors ligne';
        }
    }
    
    // Mise à jour de l'uptime toutes les secondes
    function updateUptime() {
        if (uptimeElement) {
            const startTime = new Date('2025-09-02T20:00:00Z').getTime();
            const now = new Date().getTime();
            const diff = Math.floor((now - startTime) / 1000);
            
            const hours = Math.floor(diff / 3600);
            const minutes = Math.floor((diff % 3600) / 60);
            const seconds = diff % 60;
            
            uptimeElement.textContent = 
                String(hours).padStart(2, '0') + ':' +
                String(minutes).padStart(2, '0') + ':' +
                String(seconds).padStart(2, '0');
        }
    }
    
    // Vérifier le statut au chargement et toutes les 30 secondes
    checkConnectionStatus();
    setInterval(checkConnectionStatus, 30000);
    
    // Mettre à jour l'uptime toutes les secondes
    updateUptime();
    setInterval(updateUptime, 1000);
    
    // Raccourci clavier pour afficher/masquer les infos système
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey && e.shiftKey && e.key === 'I') {
            e.preventDefault();
            if (systemInfo) {
                systemInfo.classList.toggle('d-none');
            }
        }
    });
});
</script>
