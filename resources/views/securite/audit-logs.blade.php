@extends('layouts.app')

@section('title', 'Journal d\'Audit')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8" x-data="auditApp()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-list-alt text-blue-600 mr-3"></i>
                        Journal d'Audit
                    </h1>
                    <p class="text-gray-600 mt-2">Traçabilité complète des actions système</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('securite.index') }}"
                       class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Retour Sécurité
                    </a>
                    <button @click="exportLogs()"
                            class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center">
                        <i class="fas fa-download mr-2"></i>
                        Exporter CSV
                    </button>
                </div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Filtres</h3>
            <form @submit.prevent="applyFilters()" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <!-- Type d'événement -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Type d'événement</label>
                    <select x-model="filters.event_type" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Tous</option>
                        @foreach($eventTypes as $type)
                            <option value="{{ $type }}">{{ ucfirst($type) }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Niveau de risque -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Niveau de risque</label>
                    <select x-model="filters.risk_level" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Tous</option>
                        @foreach($riskLevels as $level)
                            <option value="{{ $level }}">{{ ucfirst($level) }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Date de début -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date de début</label>
                    <input type="date" x-model="filters.date_from" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <!-- Date de fin -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date de fin</label>
                    <input type="date" x-model="filters.date_to" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <!-- Recherche -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Recherche</label>
                    <input type="text" x-model="filters.search" placeholder="Description, action, utilisateur..."
                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <!-- Boutons -->
                <div class="flex items-end space-x-2">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                        <i class="fas fa-search mr-1"></i>
                        Filtrer
                    </button>
                    <button type="button" @click="resetFilters()" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition-colors">
                        <i class="fas fa-undo mr-1"></i>
                        Reset
                    </button>
                </div>
            </form>
        </div>

        <!-- Tableau des logs -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    Entrées d'audit ({{ $logs->total() }} résultats)
                </h3>
            </div>

            <div id="audit-table-container">
                @include('securite.partials.audit-table', ['logs' => $logs])
            </div>
        </div>
    </div>

    <!-- Modal détail d'audit -->
    <div x-show="showModal"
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

            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Détails de l'audit</h3>
                        <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <div x-show="selectedLog" class="space-y-4">
                        <!-- Informations générales -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Date/Heure</label>
                                <p x-text="selectedLog?.created_at" class="mt-1 text-sm text-gray-900"></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Utilisateur</label>
                                <p x-text="selectedLog?.user_email" class="mt-1 text-sm text-gray-900"></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Action</label>
                                <p x-text="selectedLog?.action" class="mt-1 text-sm text-gray-900"></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Niveau de risque</label>
                                <span x-text="selectedLog?.risk_level"
                                      :class="getRiskColor(selectedLog?.risk_level)"
                                      class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"></span>
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Description</label>
                            <p x-text="selectedLog?.description" class="mt-1 text-sm text-gray-900"></p>
                        </div>

                        <!-- Anciennes valeurs -->
                        <div x-show="selectedLog?.old_values">
                            <label class="block text-sm font-medium text-gray-700">Anciennes valeurs</label>
                            <pre x-text="JSON.stringify(selectedLog?.old_values, null, 2)"
                                 class="mt-1 bg-gray-100 p-3 rounded text-xs overflow-auto max-h-40"></pre>
                        </div>

                        <!-- Nouvelles valeurs -->
                        <div x-show="selectedLog?.new_values">
                            <label class="block text-sm font-medium text-gray-700">Nouvelles valeurs</label>
                            <pre x-text="JSON.stringify(selectedLog?.new_values, null, 2)"
                                 class="mt-1 bg-gray-100 p-3 rounded text-xs overflow-auto max-h-40"></pre>
                        </div>

                        <!-- Métadonnées -->
                        <div x-show="selectedLog?.metadata">
                            <label class="block text-sm font-medium text-gray-700">Métadonnées</label>
                            <pre x-text="JSON.stringify(selectedLog?.metadata, null, 2)"
                                 class="mt-1 bg-gray-100 p-3 rounded text-xs overflow-auto max-h-40"></pre>
                        </div>
                    </div>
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
function auditApp() {
    return {
        showModal: false,
        selectedLog: null,
        showToast: false,
        toastMessage: '',
        toastClass: '',
        toastIcon: '',
        filters: {
            event_type: '',
            risk_level: '',
            date_from: '',
            date_to: '',
            search: ''
        },

        async applyFilters() {
            try {
                const params = new URLSearchParams();
                Object.keys(this.filters).forEach(key => {
                    if (this.filters[key]) {
                        params.append(key, this.filters[key]);
                    }
                });

                const response = await fetch(`{{ route('securite.audit-logs') }}?${params}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();
                document.getElementById('audit-table-container').innerHTML = data.html;

            } catch (error) {
                this.showNotification('Erreur lors du filtrage', 'error');
            }
        },

        resetFilters() {
            this.filters = {
                event_type: '',
                risk_level: '',
                date_from: '',
                date_to: '',
                search: ''
            };
            this.applyFilters();
        },

        async showDetail(logId) {
            try {
                const response = await fetch(`{{ url('securite/audit-logs') }}/${logId}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();
                this.selectedLog = data.log;
                this.showModal = true;

            } catch (error) {
                this.showNotification('Erreur lors du chargement des détails', 'error');
            }
        },

        async exportLogs() {
            try {
                this.showNotification('Préparation de l\'export...', 'info');

                const params = new URLSearchParams();
                Object.keys(this.filters).forEach(key => {
                    if (this.filters[key]) {
                        params.append(key, this.filters[key]);
                    }
                });

                const response = await fetch('{{ route("securite.export-audit-logs") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(Object.fromEntries(params))
                });

                const data = await response.json();

                if (data.success) {
                    window.location.href = data.download_url;
                    this.showNotification('Export téléchargé avec succès!', 'success');
                } else {
                    this.showNotification('Erreur: ' + data.message, 'error');
                }
            } catch (error) {
                this.showNotification('Erreur lors de l\'export', 'error');
            }
        },

        getRiskColor(level) {
            const colors = {
                'low': 'bg-green-100 text-green-800',
                'medium': 'bg-yellow-100 text-yellow-800',
                'high': 'bg-orange-100 text-orange-800',
                'critical': 'bg-red-100 text-red-800'
            };
            return colors[level] || 'bg-gray-100 text-gray-800';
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

// Fonction globale pour les détails depuis le tableau
function showAuditDetail(logId) {
    window.auditAppInstance.showDetail(logId);
}

// Initialiser l'instance globale
document.addEventListener('DOMContentLoaded', function() {
    window.auditAppInstance = auditApp();
});
</script>
@endsection
