@extends('layouts.app')

@section('title', 'Performance & Optimisation')

@section('content')
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8" x-data="performanceManagement()">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                    ⚡ Performance & Optimisation
                </h1>
                <p class="mt-2 text-gray-600 dark:text-gray-400">
                    Gestion avancée des performances et du cache système
                </p>
            </div>
            <div class="flex space-x-2">
                <button @click="loadMetrics()"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Actualiser
                </button>
            </div>
        </div>
    </div>

    <!-- Statistiques du Cache -->
    <div class="mb-8">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">📊 Statistiques du Cache</h3>
                <div class="flex space-x-2">
                    <button @click="warmupCache()"
                            class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors">
                        Préchauffer
                    </button>
                    <button @click="clearCache()"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors">
                        Vider Cache
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-blue-800 dark:text-blue-200">Clés Totales</p>
                            <p class="text-2xl font-bold text-blue-900 dark:text-blue-100" x-text="cacheStats.total_keys">{{ $cacheStats['total_keys'] ?? 0 }}</p>
                        </div>
                        <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m0 0v6a2 2 0 01-2 2H9a2 2 0 01-2-2V9a2 2 0 012-2m6 0V5a2 2 0 00-2-2H9a2 2 0 00-2 2v2m6 0H9"></path>
                        </svg>
                    </div>
                </div>

                <div class="bg-green-50 dark:bg-green-900/20 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-green-800 dark:text-green-200">Clés en Cache</p>
                            <p class="text-2xl font-bold text-green-900 dark:text-green-100" x-text="cacheStats.cached_keys">{{ $cacheStats['cached_keys'] ?? 0 }}</p>
                        </div>
                        <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>

                <div class="bg-purple-50 dark:bg-purple-900/20 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-purple-800 dark:text-purple-200">Taux de Réussite</p>
                            <p class="text-2xl font-bold text-purple-900 dark:text-purple-100" x-text="cacheStats.hit_ratio + '%'">{{ $cacheStats['hit_ratio'] ?? 0 }}%</p>
                        </div>
                        <svg class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Détails du Cache -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Clé</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">État</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Taille</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($cacheStats['cache_details'] ?? [] as $key => $details)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $key }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($details['exists'])
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200">
                                        En cache
                                    </span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200">
                                        Absent
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                @if($details['exists'])
                                    {{ number_format($details['size'] / 1024, 2) }} KB
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Métriques Système -->
    <div class="mb-8">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">🖥️ Métriques Système</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Mémoire -->
                <div class="bg-orange-50 dark:bg-orange-900/20 rounded-lg p-4">
                    <h4 class="font-semibold text-orange-800 dark:text-orange-200 mb-2">Mémoire</h4>
                    <div class="space-y-1 text-sm">
                        <div class="flex justify-between">
                            <span class="text-orange-700 dark:text-orange-300">Actuelle:</span>
                            <span class="font-mono" x-text="formatBytes(systemMetrics.memory_usage?.current || 0)">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-orange-700 dark:text-orange-300">Pic:</span>
                            <span class="font-mono" x-text="formatBytes(systemMetrics.memory_usage?.peak || 0)">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-orange-700 dark:text-orange-300">Limite:</span>
                            <span class="font-mono" x-text="systemMetrics.memory_usage?.limit || '-'">-</span>
                        </div>
                    </div>
                </div>

                <!-- Base de données -->
                <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-lg p-4">
                    <h4 class="font-semibold text-indigo-800 dark:text-indigo-200 mb-2">Base de données</h4>
                    <div class="space-y-1 text-sm">
                        <div class="flex justify-between">
                            <span class="text-indigo-700 dark:text-indigo-300">Requêtes:</span>
                            <span class="font-mono" x-text="systemMetrics.database?.queries_count || 0">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-indigo-700 dark:text-indigo-300">Connexion:</span>
                            <span class="font-mono text-xs" x-text="systemMetrics.database?.connection_name || '-'">-</span>
                        </div>
                    </div>
                </div>

                <!-- Stockage -->
                <div class="bg-teal-50 dark:bg-teal-900/20 rounded-lg p-4">
                    <h4 class="font-semibold text-teal-800 dark:text-teal-200 mb-2">Stockage</h4>
                    <div class="space-y-1 text-sm">
                        <div class="flex justify-between">
                            <span class="text-teal-700 dark:text-teal-300">Logs:</span>
                            <span class="font-mono" x-text="formatBytes(systemMetrics.storage?.logs_size || 0)">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-teal-700 dark:text-teal-300">App:</span>
                            <span class="font-mono" x-text="formatBytes(systemMetrics.storage?.app_size || 0)">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-teal-700 dark:text-teal-300">Total:</span>
                            <span class="font-mono" x-text="formatBytes(systemMetrics.storage?.total_size || 0)">-</span>
                        </div>
                    </div>
                </div>

                <!-- PHP -->
                <div class="bg-cyan-50 dark:bg-cyan-900/20 rounded-lg p-4">
                    <h4 class="font-semibold text-cyan-800 dark:text-cyan-200 mb-2">PHP</h4>
                    <div class="space-y-1 text-sm">
                        <div class="flex justify-between">
                            <span class="text-cyan-700 dark:text-cyan-300">Version:</span>
                            <span class="font-mono" x-text="systemMetrics.php?.version || '-'">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-cyan-700 dark:text-cyan-300">Max exec:</span>
                            <span class="font-mono" x-text="systemMetrics.php?.max_execution_time + 's' || '-'">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-cyan-700 dark:text-cyan-300">Upload:</span>
                            <span class="font-mono" x-text="systemMetrics.php?.upload_max_filesize || '-'">-</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recommandations -->
    <div class="mb-8">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">💡 Recommandations d'Optimisation</h3>

            <div x-show="recommendations.length === 0" class="text-center py-8">
                <svg class="w-16 h-16 text-green-400 dark:text-green-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-gray-600 dark:text-gray-400">Aucune recommandation - Le système fonctionne de manière optimale</p>
            </div>

            <div class="space-y-4">
                <template x-for="recommendation in recommendations" :key="recommendation.message">
                    <div class="flex items-start p-4 rounded-lg border"
                         :class="{
                             'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800': recommendation.priority === 'critical',
                             'bg-yellow-50 dark:bg-yellow-900/20 border-yellow-200 dark:border-yellow-800': recommendation.priority === 'high',
                             'bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800': recommendation.priority === 'medium'
                         }">
                        <div class="flex-shrink-0 w-5 h-5 mt-0.5 mr-3">
                            <svg x-show="recommendation.priority === 'critical'" class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 18.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                            <svg x-show="recommendation.priority === 'high'" class="w-5 h-5 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 18.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                            <svg x-show="recommendation.priority === 'medium'" class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium"
                               :class="{
                                   'text-red-800 dark:text-red-200': recommendation.priority === 'critical',
                                   'text-yellow-800 dark:text-yellow-200': recommendation.priority === 'high',
                                   'text-blue-800 dark:text-blue-200': recommendation.priority === 'medium'
                               }"
                               x-text="recommendation.message"></p>
                            <p class="text-sm mt-1"
                               :class="{
                                   'text-red-600 dark:text-red-400': recommendation.priority === 'critical',
                                   'text-yellow-600 dark:text-yellow-400': recommendation.priority === 'high',
                                   'text-blue-600 dark:text-blue-400': recommendation.priority === 'medium'
                               }">
                                Type: <span x-text="recommendation.type"></span> |
                                Priorité: <span x-text="recommendation.priority"></span>
                            </p>
                        </div>
                        <button @click="executeRecommendation(recommendation.action)"
                                class="ml-4 px-3 py-1 text-sm font-medium rounded-lg transition-colors"
                                :class="{
                                    'bg-red-600 hover:bg-red-700 text-white': recommendation.priority === 'critical',
                                    'bg-yellow-600 hover:bg-yellow-700 text-white': recommendation.priority === 'high',
                                    'bg-blue-600 hover:bg-blue-700 text-white': recommendation.priority === 'medium'
                                }">
                            Appliquer
                        </button>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- Actions Avancées -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-6">
            <h4 class="font-semibold text-gray-900 dark:text-white mb-4">🔄 Gestion du Cache</h4>
            <div class="space-y-3">
                <button @click="invalidateDashboard()"
                        class="w-full px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white text-sm font-medium rounded-lg transition-colors">
                    Invalider Dashboard
                </button>
                <button @click="warmupCache()"
                        class="w-full px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors">
                    Préchauffer Cache
                </button>
                <button @click="clearCache()"
                        class="w-full px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors">
                    Vider Complètement
                </button>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-6">
            <h4 class="font-semibold text-gray-900 dark:text-white mb-4">📈 Rapports</h4>
            <div class="space-y-3">
                <a href="{{ route('performance.stock-rotation') }}"
                   class="w-full inline-flex justify-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors">
                    Rotation des Stocks
                </a>
                <button @click="loadTrends()"
                        class="w-full px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
                    Analyse Tendances
                </button>
                <button @click="exportMetrics()"
                        class="w-full px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition-colors">
                    Exporter Métriques
                </button>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-6">
            <h4 class="font-semibold text-gray-900 dark:text-white mb-4">⚙️ Maintenance</h4>
            <div class="space-y-3">
                <button @click="loadRecommendations()"
                        class="w-full px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white text-sm font-medium rounded-lg transition-colors">
                    Scan Recommandations
                </button>
                <button @click="loadMetrics()"
                        class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                    Actualiser Métriques
                </button>
                <a href="{{ route('securite.index') }}"
                   class="w-full inline-flex justify-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors">
                    Sécurité & Audit
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function performanceManagement() {
    return {
        cacheStats: @json($cacheStats),
        systemMetrics: {},
        recommendations: [],

        async init() {
            await this.loadMetrics();
            await this.loadRecommendations();
        },

        async loadMetrics() {
            try {
                const response = await fetch('/performance/system-metrics');
                this.systemMetrics = await response.json();
            } catch (error) {
                console.error('Erreur chargement métriques:', error);
            }
        },

        async loadRecommendations() {
            try {
                const response = await fetch('/performance/recommendations');
                this.recommendations = await response.json();
            } catch (error) {
                console.error('Erreur chargement recommandations:', error);
            }
        },

        async warmupCache() {
            try {
                const response = await fetch('/performance/warmup-cache', { method: 'POST' });
                const result = await response.json();

                if (result.success) {
                    this.showNotification('Cache préchauffé avec succès', 'success');
                    await this.loadCacheStats();
                } else {
                    this.showNotification(result.message, 'error');
                }
            } catch (error) {
                this.showNotification('Erreur lors du préchauffage du cache', 'error');
            }
        },

        async clearCache() {
            if (!confirm('Êtes-vous sûr de vouloir vider tout le cache ?')) return;

            try {
                const response = await fetch('/performance/clear-cache', { method: 'POST' });
                const result = await response.json();

                if (result.success) {
                    this.showNotification('Cache vidé avec succès', 'success');
                    await this.loadCacheStats();
                } else {
                    this.showNotification(result.message, 'error');
                }
            } catch (error) {
                this.showNotification('Erreur lors du nettoyage du cache', 'error');
            }
        },

        async invalidateDashboard() {
            try {
                const response = await fetch('/performance/invalidate-dashboard', { method: 'POST' });
                const result = await response.json();

                if (result.success) {
                    this.showNotification('Cache du dashboard invalidé', 'success');
                    await this.loadCacheStats();
                } else {
                    this.showNotification(result.message, 'error');
                }
            } catch (error) {
                this.showNotification('Erreur lors de l\'invalidation', 'error');
            }
        },

        async loadCacheStats() {
            try {
                const response = await fetch('/performance/cache-stats');
                this.cacheStats = await response.json();
            } catch (error) {
                console.error('Erreur chargement stats cache:', error);
            }
        },

        async executeRecommendation(action) {
            switch (action) {
                case 'warmup_cache':
                    await this.warmupCache();
                    break;
                case 'process_expired_lots':
                    window.location.href = '/lots?expiration_filter=expired';
                    break;
                case 'process_critical_alerts':
                    window.location.href = '/alertes?niveau_urgence=critique&statut=active';
                    break;
                case 'cleanup_logs':
                    this.showNotification('Fonctionnalité de nettoyage des logs à implémenter', 'info');
                    break;
                case 'create_backup':
                    window.location.href = '/securite/backups';
                    break;
                default:
                    this.showNotification('Action non reconnue: ' + action, 'warning');
            }

            // Recharger les recommandations après action
            setTimeout(() => this.loadRecommendations(), 2000);
        },

        async loadTrends() {
            try {
                const response = await fetch('/performance/trends?days=30');
                const trends = await response.json();
                this.showNotification('Tendances chargées (voir console pour détails)', 'info');
                console.log('Tendances 30 derniers jours:', trends);
            } catch (error) {
                this.showNotification('Erreur chargement tendances', 'error');
            }
        },

        async exportMetrics() {
            try {
                const metrics = {
                    cache: this.cacheStats,
                    system: this.systemMetrics,
                    recommendations: this.recommendations,
                    timestamp: new Date().toISOString()
                };

                const blob = new Blob([JSON.stringify(metrics, null, 2)], { type: 'application/json' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `metriques-performance-${new Date().toISOString().split('T')[0]}.json`;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(url);

                this.showNotification('Métriques exportées avec succès', 'success');
            } catch (error) {
                this.showNotification('Erreur lors de l\'export', 'error');
            }
        },

        formatBytes(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        },

        showNotification(message, type = 'info') {
            // Créer une notification toast simple
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 px-6 py-4 rounded-lg shadow-lg transition-all duration-300 transform translate-x-full`;

            const colors = {
                success: 'bg-green-500 text-white',
                error: 'bg-red-500 text-white',
                warning: 'bg-yellow-500 text-black',
                info: 'bg-blue-500 text-white'
            };

            notification.className += ` ${colors[type] || colors.info}`;
            notification.textContent = message;

            document.body.appendChild(notification);

            // Animation d'entrée
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);

            // Suppression automatique
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }
    }
}
</script>
@endsection
