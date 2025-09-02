<!-- Composant d'upload d'avatar -->
<div class="avatar-upload-container">
    <div class="text-center">
        <!-- Avatar actuel -->
        <div class="avatar-preview mb-3" id="avatar-preview">
            @if(Auth::user()->hasCustomAvatar())
                <img src="{{ Auth::user()->avatar_url }}" alt="Avatar" class="avatar-lg rounded-circle" id="current-avatar" />
            @else
                <div class="avatar-lg avatar-initial rounded-circle bg-label-primary d-inline-flex align-items-center justify-content-center" id="current-avatar">
                    <span class="fw-bold fs-2">{{ Auth::user()->initials }}</span>
                </div>
            @endif
        </div>

        <!-- Boutons d'action -->
        <div class="avatar-actions">
            <label for="avatar-upload" class="btn btn-primary btn-sm me-2">
                <i class="bx bx-upload me-1"></i>
                Changer l'avatar
            </label>

            @if(Auth::user()->hasCustomAvatar())
            <button type="button" class="btn btn-outline-danger btn-sm me-2" onclick="deleteAvatar()">
                <i class="bx bx-trash me-1"></i>
                Supprimer
            </button>
            @endif

            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="generateDefaultAvatar()">
                <i class="bx bx-refresh me-1"></i>
                Par défaut
            </button>
        </div>

        <!-- Input file caché -->
        <input type="file" id="avatar-upload" accept="image/*" style="display: none;" onchange="uploadAvatar(this)">

        <!-- Zone de feedback -->
        <div id="avatar-feedback" class="mt-3"></div>
    </div>
</div>

<style>
.avatar-upload-container {
    max-width: 300px;
    margin: 0 auto;
}

.avatar-lg {
    width: 128px;
    height: 128px;
    font-size: 2rem;
}

.avatar-preview {
    position: relative;
    display: inline-block;
}

.avatar-preview:hover::after {
    content: "📷";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    cursor: pointer;
}
</style>

<script>
// Upload d'avatar
function uploadAvatar(input) {
    const file = input.files[0];
    if (!file) return;

    // Vérifications côté client
    if (file.size > 2 * 1024 * 1024) { // 2MB
        showAvatarFeedback('Erreur: Le fichier doit faire moins de 2MB', 'error');
        return;
    }

    if (!file.type.startsWith('image/')) {
        showAvatarFeedback('Erreur: Veuillez sélectionner une image', 'error');
        return;
    }

    const formData = new FormData();
    formData.append('avatar', file);
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

    // Afficher un loader
    showAvatarFeedback('Upload en cours...', 'info');

    fetch('{{ route("avatar.upload") }}', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateAvatarDisplay(data.avatar_url, true);
            showAvatarFeedback('Avatar mis à jour avec succès!', 'success');

            // Recharger la page après 1 seconde pour mettre à jour tous les avatars
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            showAvatarFeedback('Erreur: ' + (data.message || 'Upload échoué'), 'error');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        showAvatarFeedback('Erreur de connexion', 'error');
    });
}

// Supprimer l'avatar
function deleteAvatar() {
    if (!confirm('Êtes-vous sûr de vouloir supprimer votre avatar?')) {
        return;
    }

    fetch('{{ route("avatar.delete") }}', {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateAvatarDisplay(data.avatar_url, false);
            showAvatarFeedback('Avatar supprimé avec succès!', 'success');

            // Recharger la page après 1 seconde
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            showAvatarFeedback('Erreur: ' + (data.message || 'Suppression échouée'), 'error');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        showAvatarFeedback('Erreur de connexion', 'error');
    });
}

// Générer avatar par défaut
function generateDefaultAvatar() {
    fetch('{{ route("avatar.default") }}')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateAvatarDisplay(data.avatar_url, false, data.initials);
            showAvatarFeedback('Avatar par défaut généré!', 'info');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        showAvatarFeedback('Erreur de connexion', 'error');
    });
}

// Mettre à jour l'affichage de l'avatar
function updateAvatarDisplay(avatarUrl, isCustom, initials = null) {
    const currentAvatar = document.getElementById('current-avatar');

    if (isCustom) {
        currentAvatar.outerHTML = `<img src="${avatarUrl}" alt="Avatar" class="avatar-lg rounded-circle" id="current-avatar" />`;
    } else {
        const displayInitials = initials || '{{ Auth::user()->initials }}';
        currentAvatar.outerHTML = `<div class="avatar-lg avatar-initial rounded-circle bg-label-primary d-inline-flex align-items-center justify-content-center" id="current-avatar">
            <span class="fw-bold fs-2">${displayInitials}</span>
        </div>`;
    }
}

// Afficher un message de feedback
function showAvatarFeedback(message, type) {
    const feedbackDiv = document.getElementById('avatar-feedback');
    const alertClass = type === 'success' ? 'alert-success' :
                     type === 'error' ? 'alert-danger' : 'alert-info';

    feedbackDiv.innerHTML = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;

    // Auto-hide après 5 secondes
    setTimeout(() => {
        feedbackDiv.innerHTML = '';
    }, 5000);
}
</script>
