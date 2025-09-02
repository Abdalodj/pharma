@extends('layouts.app')

@section('title', 'Rotation des Stocks')

@section('content')
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8" x-data="stockRotation()">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                    🔄 Rotation des Stocks
                </h1>
                <p class="mt-2 text-gray-600 dark:text-gray-400">
                    Analyse des performances de rotation et optimisation des stocks
                </p>
            </div>
            <div class="flex space-x-2">
                <select x-model="selectedPeriod" @change="loadRotationData()"
                        class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                    <option value="30">30 jours</option>
                    <option value="60">60 jours</option>
                    <option value="90" selected>90 jours</option>
                    <option value="180">180 jours</option>
                </select>
                <button @click="exportData()"
                        class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Exporter
                </button>
            </div>
        </div>
    </div>

    <!-- Indicateurs Clés -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Produits Analysés</p>
                    <p class="text-3xl font-bold" x-text="rotationData.length">0</p>
                </div>
                <svg class="w-10 h-10 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
            </div>
        </div>

        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Rotation Moyenne</p>
                    <p class="text-3xl font-bold" x-text="averageRotation.toFixed(2)">0.00</p>
                </div>
                <svg class="w-10 h-10 text-green-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                </svg>
            </div>
        </div>

        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 text-white rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm font-medium">Jours Stock Moyen</p>
                    <p class="text-3xl font-bold" x-text="averageStockDays.toFixed(0)">0</p>
                </div>
                <svg class="w-10 h-10 text-yellow-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Produits Actifs</p>
                    <p class="text-3xl font-bold" x-text="activeProducts">0</p>
                </div>
                <svg class="w-10 h-10 text-purple-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Filtres et Tri -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Recherche</label>
                <input type="text" x-model="searchTerm" @input.debounce.300ms="filterData()"
                       placeholder="Nom ou code produit..."
                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Catégorie</label>
                <select x-model="selectedCategory" @change="filterData()"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                    <option value="">Toutes les catégories</option>
                    <template x-for="category in categories" :key="category">
                        <option :value="category" x-text="category"></option>
                    </template>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Performance</label>
                <select x-model="selectedPerformance" @change="filterData()"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                    <option value="">Toutes</option>
                    <option value="excellent">Excellente (rotation > 2)</option>
                    <option value="good">Bonne (rotation 1-2)</option>
                    <option value="average">Moyenne (rotation 0.5-1)</option>
                    <option value="poor">Faible (rotation < 0.5)</option>
                    <option value="inactive">Inactive (aucune sortie)</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tri</label>
                <select x-model="sortBy" @change="sortData()"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                    <option value="taux_rotation_desc">Taux rotation (↓)</option>
                    <option value="taux_rotation_asc">Taux rotation (↑)</option>
                    <option value="jours_stock_asc">Jours stock (↑)</option>
                    <option value="jours_stock_desc">Jours stock (↓)</option>
                    <option value="total_sorties_desc">Sorties totales (↓)</option>
                    <option value="nom_asc">Nom produit (A-Z)</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Graphique de Performance -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">📊 Distribution des Performances</h3>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Graphique en barres des catégories de performance -->
            <div>
                <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-4">Répartition par Performance</h4>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-green-50 dark:bg-green-900/20 rounded-lg">
                        <span class="text-green-800 dark:text-green-200 font-medium">Excellente (> 2.0)</span>
                        <div class="flex items-center">
                            <div class="w-32 bg-green-200 dark:bg-green-800 rounded-full h-4 mr-3">
                                <div class="bg-green-500 h-4 rounded-full" :style="`width: ${(excellentCount / rotationData.length * 100) || 0}%`"></div>
                            </div>
                            <span class="text-green-800 dark:text-green-200 font-mono text-sm" x-text="excellentCount">0</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                        <span class="text-blue-800 dark:text-blue-200 font-medium">Bonne (1.0 - 2.0)</span>
                        <div class="flex items-center">
                            <div class="w-32 bg-blue-200 dark:bg-blue-800 rounded-full h-4 mr-3">
                                <div class="bg-blue-500 h-4 rounded-full" :style="`width: ${(goodCount / rotationData.length * 100) || 0}%`"></div>
                            </div>
                            <span class="text-blue-800 dark:text-blue-200 font-mono text-sm" x-text="goodCount">0</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg">
                        <span class="text-yellow-800 dark:text-yellow-200 font-medium">Moyenne (0.5 - 1.0)</span>
                        <div class="flex items-center">
                            <div class="w-32 bg-yellow-200 dark:bg-yellow-800 rounded-full h-4 mr-3">
                                <div class="bg-yellow-500 h-4 rounded-full" :style="`width: ${(averageCount / rotationData.length * 100) || 0}%`"></div>
                            </div>
                            <span class="text-yellow-800 dark:text-yellow-200 font-mono text-sm" x-text="averageCount">0</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-red-50 dark:bg-red-900/20 rounded-lg">
                        <span class="text-red-800 dark:text-red-200 font-medium">Faible (< 0.5)</span>
                        <div class="flex items-center">
                            <div class="w-32 bg-red-200 dark:bg-red-800 rounded-full h-4 mr-3">
                                <div class="bg-red-500 h-4 rounded-full" :style="`width: ${(poorCount / rotationData.length * 100) || 0}%`"></div>
                            </div>
                            <span class="text-red-800 dark:text-red-200 font-mono text-sm" x-text="poorCount">0</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <span class="text-gray-800 dark:text-gray-200 font-medium">Inactive (0)</span>
                        <div class="flex items-center">
                            <div class="w-32 bg-gray-200 dark:bg-gray-600 rounded-full h-4 mr-3">
                                <div class="bg-gray-500 h-4 rounded-full" :style="`width: ${(inactiveCount / rotationData.length * 100) || 0}%`"></div>
                            </div>
                            <span class="text-gray-800 dark:text-gray-200 font-mono text-sm" x-text="inactiveCount">0</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Performers -->
            <div>
                <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-4">Top 5 Produits</h4>
                <div class="space-y-3">
                    <template x-for="(product, index) in topPerformers" :key="product.id">
                        <div class="flex items-center justify-between p-3 bg-gradient-to-r from-green-50 to-blue-50 dark:from-green-900/20 dark:to-blue-900/20 rounded-lg border border-green-200 dark:border-green-800">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-green-500 text-white rounded-full flex items-center justify-center text-sm font-bold mr-3" x-text="index + 1"></div>
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white" x-text="product.nom"></p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400" x-text="product.code"></p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-green-600 dark:text-green-400" x-text="product.taux_rotation.toFixed(2)"></p>
                                <p class="text-sm text-gray-600 dark:text-gray-400" x-text="product.jours_stock + ' jours'"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau des Données -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Détail des Performances</h3>
                <span class="text-sm text-gray-600 dark:text-gray-400" x-text="`${filteredData.length} produit(s) affiché(s)`"></span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Produit</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Catégorie</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Stock Actuel</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Total Sorties</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Taux Rotation</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Jours Stock</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Performance</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    <template x-for="product in paginatedData" :key="product.id">
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm font-medium text-gray-900 dark:text-white" x-text="product.nom"></div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400" x-text="product.code"></div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400" x-text="product.categorie || 'Non classé'"></td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-medium text-gray-900 dark:text-white" x-text="parseFloat(product.stock_actuel).toLocaleString()"></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-medium text-gray-900 dark:text-white" x-text="parseFloat(product.total_sorties).toLocaleString()"></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <span class="text-sm font-medium text-gray-900 dark:text-white mr-2" x-text="parseFloat(product.taux_rotation).toFixed(2)"></span>
                                    <div class="w-16 bg-gray-200 dark:bg-gray-600 rounded-full h-2">
                                        <div class="h-2 rounded-full"
                                             :class="getRotationColor(product.taux_rotation)"
                                             :style="`width: ${Math.min(product.taux_rotation * 25, 100)}%`"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-900 dark:text-white" x-text="parseFloat(product.jours_stock).toFixed(0) + ' jours'"></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                                      :class="getPerformanceBadge(product.taux_rotation)"
                                      x-text="getPerformanceLabel(product.taux_rotation)"></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a :href="`/produits/${product.id}`" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-200">Détails</a>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="bg-white dark:bg-gray-800 px-4 py-3 border-t border-gray-200 dark:border-gray-700 sm:px-6">
            <div class="flex items-center justify-between">
                <div class="flex-1 flex justify-between sm:hidden">
                    <button @click="previousPage()" :disabled="currentPage === 1"
                            class="relative inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 disabled:opacity-50">
                        Précédent
                    </button>
                    <button @click="nextPage()" :disabled="currentPage === totalPages"
                            class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 disabled:opacity-50">
                        Suivant
                    </button>
                </div>
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            Affichage de <span class="font-medium" x-text="((currentPage - 1) * itemsPerPage) + 1"></span> à
                            <span class="font-medium" x-text="Math.min(currentPage * itemsPerPage, filteredData.length)"></span> sur
                            <span class="font-medium" x-text="filteredData.length"></span> résultats
                        </p>
                    </div>
                    <div>
                        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                            <button @click="previousPage()" :disabled="currentPage === 1"
                                    class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 disabled:opacity-50">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            </button>

                            <template x-for="page in visiblePages" :key="page">
                                <button @click="goToPage(page)"
                                        :class="page === currentPage ? 'bg-blue-50 dark:bg-blue-900 border-blue-500 dark:border-blue-400 text-blue-600 dark:text-blue-200' : 'bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600 text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700'"
                                        class="relative inline-flex items-center px-4 py-2 border text-sm font-medium"
                                        x-text="page"></button>
                            </template>

                            <button @click="nextPage()" :disabled="currentPage === totalPages"
                                    class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 disabled:opacity-50">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function stockRotation() {
    return {
        selectedPeriod: 90,
        searchTerm: '',
        selectedCategory: '',
        selectedPerformance: '',
        sortBy: 'taux_rotation_desc',
        currentPage: 1,
        itemsPerPage: 20,

        rotationData: @json($rotation),
        filteredData: [],
        paginatedData: [],

        categories: [],

        // Statistiques calculées
        averageRotation: 0,
        averageStockDays: 0,
        activeProducts: 0,
        excellentCount: 0,
        goodCount: 0,
        averageCount: 0,
        poorCount: 0,
        inactiveCount: 0,
        topPerformers: [],

        get totalPages() {
            return Math.ceil(this.filteredData.length / this.itemsPerPage);
        },

        get visiblePages() {
            const pages = [];
            const start = Math.max(1, this.currentPage - 2);
            const end = Math.min(this.totalPages, this.currentPage + 2);

            for (let i = start; i <= end; i++) {
                pages.push(i);
            }

            return pages;
        },

        init() {
            this.filteredData = [...this.rotationData];
            this.extractCategories();
            this.calculateStatistics();
            this.sortData();
        },

        extractCategories() {
            const cats = [...new Set(this.rotationData.map(item => item.categorie).filter(Boolean))];
            this.categories = cats.sort();
        },

        calculateStatistics() {
            if (this.filteredData.length === 0) return;

            this.averageRotation = this.filteredData.reduce((sum, item) => sum + parseFloat(item.taux_rotation), 0) / this.filteredData.length;
            this.averageStockDays = this.filteredData.reduce((sum, item) => sum + parseFloat(item.jours_stock), 0) / this.filteredData.length;
            this.activeProducts = this.filteredData.filter(item => parseFloat(item.total_sorties) > 0).length;

            // Comptage par performance
            this.excellentCount = this.filteredData.filter(item => parseFloat(item.taux_rotation) > 2).length;
            this.goodCount = this.filteredData.filter(item => parseFloat(item.taux_rotation) >= 1 && parseFloat(item.taux_rotation) <= 2).length;
            this.averageCount = this.filteredData.filter(item => parseFloat(item.taux_rotation) >= 0.5 && parseFloat(item.taux_rotation) < 1).length;
            this.poorCount = this.filteredData.filter(item => parseFloat(item.taux_rotation) > 0 && parseFloat(item.taux_rotation) < 0.5).length;
            this.inactiveCount = this.filteredData.filter(item => parseFloat(item.taux_rotation) === 0).length;

            // Top performers
            this.topPerformers = [...this.filteredData]
                .filter(item => parseFloat(item.total_sorties) > 0)
                .sort((a, b) => parseFloat(b.taux_rotation) - parseFloat(a.taux_rotation))
                .slice(0, 5);
        },

        filterData() {
            this.filteredData = this.rotationData.filter(item => {
                const matchesSearch = !this.searchTerm ||
                    item.nom.toLowerCase().includes(this.searchTerm.toLowerCase()) ||
                    item.code.toLowerCase().includes(this.searchTerm.toLowerCase());

                const matchesCategory = !this.selectedCategory || item.categorie === this.selectedCategory;

                let matchesPerformance = true;
                if (this.selectedPerformance) {
                    const rotation = parseFloat(item.taux_rotation);
                    switch (this.selectedPerformance) {
                        case 'excellent':
                            matchesPerformance = rotation > 2;
                            break;
                        case 'good':
                            matchesPerformance = rotation >= 1 && rotation <= 2;
                            break;
                        case 'average':
                            matchesPerformance = rotation >= 0.5 && rotation < 1;
                            break;
                        case 'poor':
                            matchesPerformance = rotation > 0 && rotation < 0.5;
                            break;
                        case 'inactive':
                            matchesPerformance = rotation === 0;
                            break;
                    }
                }

                return matchesSearch && matchesCategory && matchesPerformance;
            });

            this.calculateStatistics();
            this.currentPage = 1;
            this.sortData();
        },

        sortData() {
            const [field, direction] = this.sortBy.split('_');

            this.filteredData.sort((a, b) => {
                let aVal = a[field];
                let bVal = b[field];

                if (field === 'taux_rotation' || field === 'jours_stock' || field === 'total_sorties') {
                    aVal = parseFloat(aVal);
                    bVal = parseFloat(bVal);
                }

                if (direction === 'desc') {
                    return bVal > aVal ? 1 : -1;
                } else {
                    return aVal > bVal ? 1 : -1;
                }
            });

            this.updatePagination();
        },

        updatePagination() {
            const start = (this.currentPage - 1) * this.itemsPerPage;
            const end = start + this.itemsPerPage;
            this.paginatedData = this.filteredData.slice(start, end);
        },

        goToPage(page) {
            this.currentPage = page;
            this.updatePagination();
        },

        previousPage() {
            if (this.currentPage > 1) {
                this.currentPage--;
                this.updatePagination();
            }
        },

        nextPage() {
            if (this.currentPage < this.totalPages) {
                this.currentPage++;
                this.updatePagination();
            }
        },

        getPerformanceLabel(rotation) {
            const r = parseFloat(rotation);
            if (r > 2) return 'Excellente';
            if (r >= 1) return 'Bonne';
            if (r >= 0.5) return 'Moyenne';
            if (r > 0) return 'Faible';
            return 'Inactive';
        },

        getPerformanceBadge(rotation) {
            const r = parseFloat(rotation);
            if (r > 2) return 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200';
            if (r >= 1) return 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200';
            if (r >= 0.5) return 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200';
            if (r > 0) return 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200';
            return 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200';
        },

        getRotationColor(rotation) {
            const r = parseFloat(rotation);
            if (r > 2) return 'bg-green-500';
            if (r >= 1) return 'bg-blue-500';
            if (r >= 0.5) return 'bg-yellow-500';
            if (r > 0) return 'bg-red-500';
            return 'bg-gray-400';
        },

        async loadRotationData() {
            try {
                const response = await fetch(`/performance/stock-rotation?days=${this.selectedPeriod}&ajax=1`);
                this.rotationData = await response.json();
                this.filterData();
            } catch (error) {
                console.error('Erreur chargement données:', error);
            }
        },

        exportData() {
            const csvData = [
                ['Produit', 'Code', 'Catégorie', 'Stock Actuel', 'Total Sorties', 'Taux Rotation', 'Jours Stock', 'Performance'],
                ...this.filteredData.map(item => [
                    item.nom,
                    item.code,
                    item.categorie || '',
                    parseFloat(item.stock_actuel),
                    parseFloat(item.total_sorties),
                    parseFloat(item.taux_rotation).toFixed(2),
                    parseFloat(item.jours_stock).toFixed(0),
                    this.getPerformanceLabel(item.taux_rotation)
                ])
            ];

            const csvContent = csvData.map(row => row.map(cell => `"${cell}"`).join(',')).join('\n');
            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', `rotation-stocks-${this.selectedPeriod}j-${new Date().toISOString().split('T')[0]}.csv`);
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    }
}
</script>
@endsection
