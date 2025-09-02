@extends('layouts.app')

@section('title', 'Sécurité & Audit')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8" x-data="securiteApp()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-shield-alt text-blue-600 mr-3"></i>
                        Sécurité & Audit
                    </h1>
                    <p class="text-gray-600 mt-2">Surveillance et protection du système</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('securite.audit-logs') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                        <i class="fas fa-list mr-2"></i>
                        Journal d'audit
                    </a>
                    <a href="{{ route('securite.backups') }}"
                       class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center">
                        <i class="fas fa-save mr-2"></i>
                        Sauvegardes
                    </a>
                </div>
            </div>
        </div>

        <!-- Statistiques de sécurité -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total événements -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 rounded-full">
                        <i class="fas fa-chart-line text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Événements (30j)</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_events']) }}</p>
                    </div>
                </div>
            </div>

            <!-- Événements critiques -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-red-100 rounded-full">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Critiques</p>
                        <p class="text-2xl font-bold text-red-600">{{ number_format($stats['critical_events']) }}</p>
                    </div>
                </div>
            </div>

            <!-- Utilisateurs actifs -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 rounded-full">
                        <i class="fas fa-users text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Utilisateurs actifs</p>
                        <p class="text-2xl font-bold text-green-600">{{ number_format($stats['unique_users']) }}</p>
                    </div>
                </div>
            </div>

            <!-- Dernière sauvegarde -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 {{ $latestBackup ? 'bg-green-100' : 'bg-yellow-100' }} rounded-full">
                        <i class="fas fa-save {{ $latestBackup ? 'text-green-600' : 'text-yellow-600' }} text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Dernière sauvegarde</p>
                        <p class="text-sm font-medium {{ $latestBackup ? 'text-green-600' : 'text-yellow-600' }}">
                            @if($latestBackup)
                                {{ \Carbon\Carbon::createFromTimestamp($latestBackup['created_at'])->diffForHumans() }}
                            @else
                                Aucune sauvegarde
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphiques et répartition -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Répartition par niveau de risque -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-chart-pie text-blue-600 mr-2"></i>
                    Niveau de risque (30 derniers jours)
                </h3>
                <div class="space-y-3">
                    @foreach(['critical' => 'Critique', 'high' => 'Élevé', 'medium' => 'Moyen', 'low' => 'Faible'] as $level => $label)
                        @php
                            $count = $stats['by_risk_level'][$level] ?? 0;
                            $percentage = $stats['total_events'] > 0 ? ($count / $stats['total_events']) * 100 : 0;
                            $color = match($level) {
                                'critical' => 'bg-red-500',
                                'high' => 'bg-orange-500',
                                'medium' => 'bg-yellow-500',
                                'low' => 'bg-green-500'
                            };
                        @endphp
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-3 h-3 {{ $color }} rounded-full mr-3"></div>
                                <span class="text-gray-700">{{ $label }}</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-32 bg-gray-200 rounded-full h-2 mr-3">
                                    <div class="{{ $color }} h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                </div>
                                <span class="text-sm text-gray-600 w-12 text-right">{{ $count }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Répartition par type d'événement -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-chart-bar text-green-600 mr-2"></i>
                    Types d'événements (30 derniers jours)
                </h3>
                <div class="space-y-3">
                    @foreach($stats['by_event_type'] as $type => $count)
                        @php
                            $percentage = $stats['total_events'] > 0 ? ($count / $stats['total_events']) * 100 : 0;
                            $icon = match($type) {
                                'auth' => 'fa-sign-in-alt',
                                'crud' => 'fa-edit',
                                'export' => 'fa-download',
                                'config' => 'fa-cog',
                                'backup' => 'fa-save',
                                'security' => 'fa-shield-alt',
                                default => 'fa-info-circle'
                            };
                        @endphp
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas {{ $icon }} text-blue-600 w-4 mr-3"></i>
                                <span class="text-gray-700 capitalize">{{ $type }}</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-32 bg-gray-200 rounded-full h-2 mr-3">
                                    <div class="bg-blue-500 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                </div>
                                <span class="text-sm text-gray-600 w-12 text-right">{{ $count }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Événements critiques récents -->
        @if($recentCritical->count() > 0)
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-exclamation-triangle text-red-600 mr-2"></i>
                Événements critiques récents
            </h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Utilisateur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($recentCritical as $log)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $log->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8">
                                        <div class="h-8 w-8 rounded-full bg-red-100 flex items-center justify-center">
                                            <i class="fas fa-user text-red-600 text-xs"></i>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $log->user?->name ?? 'Système' }}
                                        </div>
                                        <div class="text-sm text-gray-500">{{ $log->user_email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="{{ $log->icon }} mr-1"></i>
                                    {{ ucfirst($log->action) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 max-w-xs truncate">
                                {{ $log->description }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $log->ip_address }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4 text-center">
                <a href="{{ route('securite.audit-logs', ['risk_level' => 'critical']) }}"
                   class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Voir tous les événements critiques →
                </a>
            </div>
        </div>
        @endif

        <!-- Actions rapides -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-bolt text-yellow-600 mr-2"></i>
                Actions rapides
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <button @click="createBackup()"
                        class="flex items-center justify-center p-4 border-2 border-dashed border-green-300 rounded-lg hover:border-green-500 hover:bg-green-50 transition-colors">
                    <div class="text-center">
                        <i class="fas fa-save text-green-600 text-2xl mb-2"></i>
                        <p class="text-sm font-medium text-green-600">Créer une sauvegarde</p>
                    </div>
                </button>

                <a href="{{ route('securite.audit-logs') }}"
                   class="flex items-center justify-center p-4 border-2 border-dashed border-blue-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                    <div class="text-center">
                        <i class="fas fa-search text-blue-600 text-2xl mb-2"></i>
                        <p class="text-sm font-medium text-blue-600">Analyser les logs</p>
                    </div>
                </a>

                <button @click="scheduleBackup()"
                        class="flex items-center justify-center p-4 border-2 border-dashed border-purple-300 rounded-lg hover:border-purple-500 hover:bg-purple-50 transition-colors">
                    <div class="text-center">
                        <i class="fas fa-clock text-purple-600 text-2xl mb-2"></i>
                        <p class="text-sm font-medium text-purple-600">Programmer sauvegarde</p>
                    </div>
                </button>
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
function securiteApp() {
    return {
        showToast: false,
        toastMessage: '',
        toastClass: '',
        toastIcon: '',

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
        },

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

        async scheduleBackup() {
            try {
                const response = await fetch('{{ route("securite.schedule-backup") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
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
        }
    }
}
</script>
@endsection
