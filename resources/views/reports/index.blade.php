<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📊 {{ __('Rapports & Exports') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- En-tête -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold">Centre de Rapports</h3>
                            <p class="text-sm text-gray-600">Générez vos rapports PDF et exports Excel en quelques clics</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-500">{{ now()->format('d/m/Y à H:i') }}</p>
                            <p class="text-xs text-gray-400">{{ auth()->user()->name }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Catégories de rapports -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- Rapports de Stock -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-blue-500 text-white p-4">
                        <div class="flex items-center">
                            <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            <h3 class="text-lg font-semibold">Rapports de Stock</h3>
                        </div>
                    </div>
                    <div class="p-4 space-y-3">
                        <a href="{{ route('reports.inventory') }}"
                           class="block w-full text-left p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors duration-200">
                            <div class="font-medium text-blue-800">📋 Inventaire Général</div>
                            <div class="text-sm text-blue-600">État complet du stock avec valorisation</div>
                        </a>

                        <a href="{{ route('reports.stock') }}"
                           class="block w-full text-left p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors duration-200">
                            <div class="font-medium text-blue-800">📈 Rapport de Stock Détaillé</div>
                            <div class="text-sm text-blue-600">Analyse par catégorie et seuils d'alerte</div>
                        </a>

                        <a href="{{ route('reports.products.export.csv') }}"
                           class="block w-full text-left p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors duration-200">
                            <div class="font-medium text-green-800">📊 Export CSV Produits</div>
                            <div class="text-sm text-green-600">Liste complète des produits</div>
                        </a>

                        <a href="{{ route('reports.stock.excel') }}"
                           class="block w-full text-left p-3 bg-emerald-50 hover:bg-emerald-100 rounded-lg transition-colors duration-200">
                            <div class="font-medium text-emerald-800">📈 Export Excel Stock Avancé</div>
                            <div class="text-sm text-emerald-600">Rapport multi-feuilles avec analyse critique</div>
                        </a>
                    </div>
                </div>

                <!-- Rapports de Péremption -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-red-500 text-white p-4">
                        <div class="flex items-center">
                            <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h3 class="text-lg font-semibold">Rapports de Péremption</h3>
                        </div>
                    </div>
                    <div class="p-4 space-y-3">
                        <a href="{{ route('reports.peremption') }}"
                           class="block w-full text-left p-3 bg-red-50 hover:bg-red-100 rounded-lg transition-colors duration-200">
                            <div class="font-medium text-red-800">⏰ Rapport de Péremption</div>
                            <div class="text-sm text-red-600">Lots expirés et proches expiration</div>
                        </a>

                        <a href="{{ route('perimes.export.csv') }}"
                           class="block w-full text-left p-3 bg-red-50 hover:bg-red-100 rounded-lg transition-colors duration-200">
                            <div class="font-medium text-red-800">📋 Export Registre Périmés</div>
                            <div class="text-sm text-red-600">Données CSV pour audit</div>
                        </a>

                        <a href="{{ route('bordereaux.export.csv') }}"
                           class="block w-full text-left p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors duration-200">
                            <div class="font-medium text-purple-800">📄 Export Bordereaux</div>
                            <div class="text-sm text-purple-600">Bordereaux de destruction/retour</div>
                        </a>
                    </div>
                </div>

                <!-- Rapports Financiers -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-green-500 text-white p-4">
                        <div class="flex items-center">
                            <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                            <h3 class="text-lg font-semibold">Rapports Financiers</h3>
                        </div>
                    </div>
                    <div class="p-4 space-y-3">
                        <a href="{{ route('reports.financier') }}"
                           class="block w-full text-left p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors duration-200">
                            <div class="font-medium text-green-800">💰 Rapport Financier</div>
                            <div class="text-sm text-green-600">CA, marges et évolution</div>
                        </a>

                        <a href="{{ route('reports.mouvements') }}"
                           class="block w-full text-left p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors duration-200">
                            <div class="font-medium text-blue-800">🔄 Rapport de Mouvements</div>
                            <div class="text-sm text-blue-600">Traçabilité des opérations</div>
                        </a>

                        <a href="{{ route('reports.mouvements.excel') }}"
                           class="block w-full text-left p-3 bg-orange-50 hover:bg-orange-100 rounded-lg transition-colors duration-200">
                            <div class="font-medium text-orange-800">📊 Export Excel Mouvements</div>
                            <div class="text-sm text-orange-600">Données détaillées pour analyse</div>
                        </a>

                        <a href="{{ route('reports.mouvements.excel.avance') }}"
                           class="block w-full text-left p-3 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition-colors duration-200">
                            <div class="font-medium text-indigo-800">🚀 Export Excel Mouvements Avancé</div>
                            <div class="text-sm text-indigo-600">Multi-feuilles avec synthèse quotidienne</div>
                        </a>

                        <a href="{{ route('reports.financier.excel') }}"
                           class="block w-full text-left p-3 bg-emerald-50 hover:bg-emerald-100 rounded-lg transition-colors duration-200">
                            <div class="font-medium text-emerald-800">💎 Export Excel Financier</div>
                            <div class="text-sm text-emerald-600">Analyse complète : CA, marges, top produits</div>
                        </a>
                    </div>
                </div>

                <!-- Rapports d'Alertes -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-yellow-500 text-white p-4">
                        <div class="flex items-center">
                            <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                            <h3 class="text-lg font-semibold">Rapports d'Alertes</h3>
                        </div>
                    </div>
                    <div class="p-4 space-y-3">
                        <a href="{{ route('alertes.export') }}"
                           class="block w-full text-left p-3 bg-yellow-50 hover:bg-yellow-100 rounded-lg transition-colors duration-200">
                            <div class="font-medium text-yellow-800">⚠️ Export Alertes CSV</div>
                            <div class="text-sm text-yellow-600">Historique des alertes système</div>
                        </a>

                        <a href="{{ route('alertes.index') }}"
                           class="block w-full text-left p-3 bg-yellow-50 hover:bg-yellow-100 rounded-lg transition-colors duration-200">
                            <div class="font-medium text-yellow-800">📋 Dashboard Alertes</div>
                            <div class="text-sm text-yellow-600">Vue d'ensemble des alertes actives</div>
                        </a>
                    </div>
                </div>

                <!-- Configuration -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-gray-500 text-white p-4">
                        <div class="flex items-center">
                            <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <h3 class="text-lg font-semibold">Configuration</h3>
                        </div>
                    </div>
                    <div class="p-4 space-y-3">
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <div class="font-medium text-gray-800">⚙️ Paramètres Rapports</div>
                            <div class="text-sm text-gray-600">Configuration à venir</div>
                        </div>

                        <div class="p-3 bg-gray-50 rounded-lg">
                            <div class="font-medium text-gray-800">📅 Programmation</div>
                            <div class="text-sm text-gray-600">Rapports automatiques</div>
                        </div>
                    </div>
                </div>

                <!-- Statistiques rapides -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-indigo-500 text-white p-4">
                        <div class="flex items-center">
                            <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <h3 class="text-lg font-semibold">Statistiques</h3>
                        </div>
                    </div>
                    <div class="p-4 space-y-3">
                        @php
                            $stats = [
                                'produits' => \App\Models\Produit::count(),
                                'lots_valides' => \App\Models\Lot::where('statut', 'valide')->count(),
                                'alertes_actives' => \App\Models\Alerte::actives()->count(),
                                'bordereaux_mois' => \App\Models\Bordereau::whereMonth('created_at', now()->month)->count(),
                            ];
                        @endphp

                        <div class="grid grid-cols-2 gap-2">
                            <div class="text-center p-2 bg-indigo-50 rounded">
                                <div class="text-lg font-bold text-indigo-800">{{ $stats['produits'] }}</div>
                                <div class="text-xs text-indigo-600">Produits</div>
                            </div>
                            <div class="text-center p-2 bg-green-50 rounded">
                                <div class="text-lg font-bold text-green-800">{{ $stats['lots_valides'] }}</div>
                                <div class="text-xs text-green-600">Lots Valides</div>
                            </div>
                            <div class="text-center p-2 bg-yellow-50 rounded">
                                <div class="text-lg font-bold text-yellow-800">{{ $stats['alertes_actives'] }}</div>
                                <div class="text-xs text-yellow-600">Alertes</div>
                            </div>
                            <div class="text-center p-2 bg-purple-50 rounded">
                                <div class="text-lg font-bold text-purple-800">{{ $stats['bordereaux_mois'] }}</div>
                                <div class="text-xs text-purple-600">Bordereaux</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Export Complet -->
            <div class="mt-8 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-lg shadow-lg overflow-hidden">
                <div class="p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-bold mb-2">🚀 Export Complet</h3>
                            <p class="text-purple-100 mb-4">Téléchargez tous les rapports en un seul fichier Excel avec 12 feuilles d'analyse</p>
                            <div class="flex flex-wrap gap-2 text-xs">
                                <span class="bg-white/20 px-2 py-1 rounded">Stock Global</span>
                                <span class="bg-white/20 px-2 py-1 rounded">Produits Critiques</span>
                                <span class="bg-white/20 px-2 py-1 rounded">Mouvements Détaillés</span>
                                <span class="bg-white/20 px-2 py-1 rounded">Analyse Financière</span>
                                <span class="bg-white/20 px-2 py-1 rounded">Top Produits</span>
                                <span class="bg-white/20 px-2 py-1 rounded">+ 7 autres feuilles</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <a href="{{ route('reports.export.complet') }}"
                               class="inline-flex items-center px-6 py-3 bg-white text-purple-600 font-semibold rounded-lg hover:bg-purple-50 transition-colors duration-200 shadow-lg">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Télécharger Rapport Complet
                            </a>
                            <div class="text-xs text-purple-200 mt-1">Format Excel • ~2-5 MB</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Aide et informations -->
            <div class="mt-8 bg-blue-50 rounded-lg p-6">
                <div class="flex items-start">
                    <svg class="w-6 h-6 text-blue-500 mr-3 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <h4 class="text-lg font-semibold text-blue-800 mb-2">Aide & Informations</h4>
                        <ul class="text-sm text-blue-700 space-y-1">
                            <li>• Les rapports PDF sont générés en temps réel avec les données actuelles</li>
                            <li>• Les exports CSV incluent l'encodage UTF-8 pour Excel</li>
                            <li>• <strong>Nouveauté:</strong> Les exports Excel avancés proposent plusieurs feuilles avec analyses</li>
                            <li>• L'export complet regroupe tous les rapports en un seul fichier de 12 feuilles</li>
                            <li>• Vous pouvez filtrer les données par période pour la plupart des rapports</li>
                            <li>• Les rapports financiers calculent automatiquement les marges et rotations</li>
                            <li>• <strong>Performance:</strong> Les exports Excel utilisent des couleurs et mise en forme automatique</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
