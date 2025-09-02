@extends('layouts.app')

@section('title', 'Gestion des Sauvegardes')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8" x-data="backupApp()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-save text-green-600 mr-3"></i>
                        Gestion des Sauvegardes
                    </h1>
                    <p class="text-gray-600 mt-2">Sauvegarde et restauration du système</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('securite.index') }}"
                       class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Retour Sécurité
                    </a>
                    <button @click="createBackup()"
                            class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center">
                        <i class="fas fa-plus mr-2"></i>
                        Nouvelle Sauvegarde
                    </button>
                </div>
            </div>
        </div>

        <!-- Actions rapides -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions rapides</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <button @click="createBackup()"
                        class="flex items-center justify-center p-4 border-2 border-dashed border-green-300 rounded-lg hover:border-green-500 hover:bg-green-50 transition-colors">
                    <div class="text-center">
                        <i class="fas fa-save text-green-600 text-2xl mb-2"></i>
                        <p class="text-sm font-medium text-green-600">Créer sauvegarde</p>
                    </div>
                </button>

                <button @click="scheduleBackup()"
                        class="flex items-center justify-center p-4 border-2 border-dashed border-blue-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                    <div class="text-center">
                        <i class="fas fa-clock text-blue-600 text-2xl mb-2"></i>
                        <p class="text-sm font-medium text-blue-600">Programmer auto</p>
                    </div>
                </button>

                <button @click="cleanupBackups()"
                        class="flex items-center justify-center p-4 border-2 border-dashed border-orange-300 rounded-lg hover:border-orange-500 hover:bg-orange-50 transition-colors">
                    <div class="text-center">
                        <i class="fas fa-broom text-orange-600 text-2xl mb-2"></i>
                        <p class="text-sm font-medium text-orange-600">Nettoyer anciennes</p>
                    </div>
                </button>

                <button @click="verifyAllBackups()"
                        class="flex items-center justify-center p-4 border-2 border-dashed border-purple-300 rounded-lg hover:border-purple-500 hover:bg-purple-50 transition-colors">
                    <div class="text-center">
                        <i class="fas fa-check-circle text-purple-600 text-2xl mb-2"></i>
                        <p class="text-sm font-medium text-purple-600">Vérifier intégrité</p>
                    </div>
                </button>
            </div>
        </div>

        <!-- Liste des sauvegardes -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    Sauvegardes disponibles ({{ count($backups) }})
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Taille</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Composants</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">État</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($backups as $backup)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-green-100 flex items-center justify-center">
                                            <i class="fas fa-archive text-green-600"></i>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $backup['name'] }}</div>
                                        @if(isset($backup['metadata']['hash']))
                                        <div class="text-xs text-gray-500">{{ substr($backup['metadata']['hash'], 0, 8) }}...</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ \Carbon\Carbon::createFromTimestamp($backup['created_at'])->format('d/m/Y H:i:s') }}
                                <div class="text-xs text-gray-500">
                                    {{ \Carbon\Carbon::createFromTimestamp($backup['created_at'])->diffForHumans() }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $this->formatBytes($backup['size']) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                @if(isset($backup['metadata']['components']))
                                <div class="flex flex-wrap gap-1">
                                    @foreach(array_keys($backup['metadata']['components']) as $component)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ ucfirst($component) }}
                                    </span>
                                    @endforeach
                                </div>
                                @else
                                <span class="text-gray-500">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Valide
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="{{ route('securite.download-backup', $backup['name']) }}"
                                       class="text-blue-600 hover:text-blue-900 flex items-center">
                                        <i class="fas fa-download mr-1"></i>
                                        Télécharger
                                    </a>
                                    <button @click="verifyBackup('{{ $backup['name'] }}')"
                                            class="text-green-600 hover:text-green-900 flex items-center">
                                        <i class="fas fa-check mr-1"></i>
                                        Vérifier
                                    </button>
                                    <button @click="showRestoreModal('{{ $backup['name'] }}')"
                                            class="text-orange-600 hover:text-orange-900 flex items-center">
                                        <i class="fas fa-undo mr-1"></i>
                                        Restaurer
                                    </button>
                                    <button @click="deleteBackup('{{ $backup['name'] }}')"
                                            class="text-red-600 hover:text-red-900 flex items-center">
                                        <i class="fas fa-trash mr-1"></i>
                                        Supprimer
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-archive text-gray-300 text-4xl mb-4"></i>
                                    <p class="text-lg font-medium">Aucune sauvegarde disponible</p>
                                    <p class="text-sm">Créez votre première sauvegarde pour sécuriser vos données</p>
                                    <button @click="createBackup()"
                                            class="mt-4 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                                        Créer une sauvegarde
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal de restauration -->
    <div x-show="showRestoreConfirm"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">
                                Confirmer la restauration
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">
                                    Vous êtes sur le point de restaurer la sauvegarde <strong x-text="restoreBackupName"></strong>.
                                    Cette action va écraser les données actuelles. Cette opération est irréversible.
                                </p>
                                <div class="mt-4">
                                    <label class="block text-sm font-medium text-gray-700">
                                        Tapez "RESTAURER" pour confirmer:
                                    </label>
                                    <input x-model="restoreConfirmation"
                                           type="text"
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500"
                                           placeholder="RESTAURER">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button @click="confirmRestore()"
                            :disabled="restoreConfirmation !== 'RESTAURER'"
                            :class="restoreConfirmation === 'RESTAURER' ? 'bg-red-600 hover:bg-red-700' : 'bg-gray-400'"
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 text-base font-medium text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Restaurer
                    </button>
                    <button @click="showRestoreConfirm = false; restoreConfirmation = ''"
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Annuler
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Notification Toast -->
    <div x-show="showToast"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-2"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform translate-y-0"
         x-transition:leave-end="opacity-0 transform translate-y-2"
         class="fixed top-4 right-4 z-50">
        <div :class="toastClass" class="rounded-lg shadow-lg p-4 max-w-sm">
            <div class="flex items-center">
                <i :class="toastIcon" class="mr-3"></i>
                <span x-text="toastMessage" class="font-medium"></span>
            </div>
        </div>
    </div>
</div>

<script>
function backupApp() {
    return {
        showRestoreConfirm: false,
        restoreBackupName: '',
        restoreConfirmation: '',
        showToast: false,
        toastMessage: '',
        toastClass: '',
        toastIcon: '',

        async createBackup() {
            try {
                this.showNotification('Création de la sauvegarde en cours...', 'info');

                const response = await fetch('{{ route("securite.create-backup") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    this.showNotification('Sauvegarde créée avec succès!', 'success');
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                } else {
                    this.showNotification('Erreur: ' + data.message, 'error');
                }
            } catch (error) {
                this.showNotification('Erreur lors de la création de la sauvegarde', 'error');
            }
        },

        async verifyBackup(backupName) {
            try {
                this.showNotification('Vérification en cours...', 'info');

                const response = await fetch(`{{ url('securite/backups') }}/${backupName}/verify`);
                const data = await response.json();

                if (data.is_valid) {
                    this.showNotification('Sauvegarde intègre et valide!', 'success');
                } else {
                    this.showNotification('Sauvegarde corrompue ou invalide!', 'error');
                }
            } catch (error) {
                this.showNotification('Erreur lors de la vérification', 'error');
            }
        },

        showRestoreModal(backupName) {
            this.restoreBackupName = backupName;
            this.restoreConfirmation = '';
            this.showRestoreConfirm = true;
        },

        async confirmRestore() {
            if (this.restoreConfirmation !== 'RESTAURER') {
                return;
            }

            try {
                this.showNotification('Restauration en cours...', 'info');

                const response = await fetch(`{{ url('securite/backups') }}/${this.restoreBackupName}/restore`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        confirmation: 'RESTAURER'
                    })
                });

                const data = await response.json();

                if (data.success) {
                    this.showNotification('Restauration effectuée avec succès!', 'success');
                    this.showRestoreConfirm = false;
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                } else {
                    this.showNotification('Erreur: ' + data.message, 'error');
                }
            } catch (error) {
                this.showNotification('Erreur lors de la restauration', 'error');
            }
        },

        async deleteBackup(backupName) {
            if (!confirm(`Êtes-vous sûr de vouloir supprimer la sauvegarde ${backupName} ?`)) {
                return;
            }

            try {
                const response = await fetch(`{{ url('securite/backups') }}/${backupName}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    this.showNotification('Sauvegarde supprimée avec succès!', 'success');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    this.showNotification('Erreur: ' + data.message, 'error');
                }
            } catch (error) {
                this.showNotification('Erreur lors de la suppression', 'error');
            }
        },

        async cleanupBackups() {
            if (!confirm('Supprimer les anciennes sauvegardes selon la configuration de rétention ?')) {
                return;
            }

            try {
                const response = await fetch('{{ route("securite.cleanup-backups") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    this.showNotification(data.message, 'success');
                    if (data.deleted_count > 0) {
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    }
                } else {
                    this.showNotification('Erreur: ' + data.message, 'error');
                }
            } catch (error) {
                this.showNotification('Erreur lors du nettoyage', 'error');
            }
        },

        async scheduleBackup() {
            try {
                const response = await fetch('{{ route("securite.schedule-backup") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    this.showNotification('Sauvegarde automatique programmée!', 'success');
                } else {
                    this.showNotification('Erreur: ' + data.message, 'error');
                }
            } catch (error) {
                this.showNotification('Erreur lors de la programmation', 'error');
            }
        },

        verifyAllBackups() {
            this.showNotification('Fonctionnalité à venir...', 'info');
        },

        showNotification(message, type = 'success') {
            this.toastMessage = message;

            if (type === 'success') {
                this.toastClass = 'bg-green-100 border border-green-200 text-green-800';
                this.toastIcon = 'fas fa-check-circle text-green-600';
            } else if (type === 'error') {
                this.toastClass = 'bg-red-100 border border-red-200 text-red-800';
                this.toastIcon = 'fas fa-exclamation-circle text-red-600';
            } else if (type === 'info') {
                this.toastClass = 'bg-blue-100 border border-blue-200 text-blue-800';
                this.toastIcon = 'fas fa-info-circle text-blue-600';
            }

            this.showToast = true;
            setTimeout(() => {
                this.showToast = false;
            }, 5000);
        }
    }
}
</script>

@php
function formatBytes($size) {
    $units = ['B', 'KB', 'MB', 'GB'];
    $unitIndex = 0;

    while ($size >= 1024 && $unitIndex < count($units) - 1) {
        $size /= 1024;
        $unitIndex++;
    }

    return round($size, 2) . ' ' . $units[$unitIndex];
}
@endphp

@endsection
