@extends('layouts.app')

@section('title', 'Dashboard Performance')

@section('content')
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8" x-data="performanceDashboard()">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                    📊 Dashboard Performance
                </h1>
                <p class="mt-2 text-gray-600 dark:text-gray-400">
                    Vue d'ensemble optimisée des performances du système
                </p>
            </div>
            <div class="flex space-x-2">
                <button @click="refreshData()"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Actualiser
                </button>
            </div>
        </div>
    </div>

    <!-- Métriques Principales -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Produits -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Produits</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['total_produits'] ?? 0 }}</p>
                </div>
                <div class="p-3 bg-blue-100 dark:bg-blue-900 rounded-full">
                    <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm">
                    <span class="text-green-600 dark:text-green-400 font-medium">
                        {{ $stats['lots_valides'] ?? 0 }} lots valides
                    </span>
                </div>
            </div>
        </div>

        <!-- Valeur Stock -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Valeur Stock</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">
                        {{ number_format($stats['valeur_stock_total'] ?? 0, 0, ',', ' ') }} FCFA
                    </p>
                </div>
                <div class="p-3 bg-green-100 dark:bg-green-900 rounded-full">
                    <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm">
                    <span class="text-blue-600 dark:text-blue-400 font-medium">
                        {{ $stats['total_lots'] ?? 0 }} lots total
                    </span>
                </div>
            </div>
        </div>

        <!-- Alertes Actives -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Alertes Actives</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['alertes_actives'] ?? 0 }}</p>
                </div>
                <div class="p-3 bg-red-100 dark:bg-red-900 rounded-full">
                    <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 18.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm">
                    @if(($stats['alertes_actives'] ?? 0) > 0)
                        <span class="text-red-600 dark:text-red-400 font-medium">Attention requise</span>
                    @else
                        <span class="text-green-600 dark:text-green-400 font-medium">Système OK</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Mouvements Aujourd'hui -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Mouvements Jour</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['mouvements_jour'] ?? 0 }}</p>
                </div>
                <div class="p-3 bg-purple-100 dark:bg-purple-900 rounded-full">
                    <svg class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm">
                    <span class="text-purple-600 dark:text-purple-400 font-medium">Activité du jour</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Alertes Critiques -->
    @if(count($criticalAlerts) > 0)
    <div class="mb-8">
        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl p-6">
            <div class="flex items-center mb-4">
                <svg class="w-6 h-6 text-red-600 dark:text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 18.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
                <h3 class="text-lg font-semibold text-red-800 dark:text-red-200">Alertes Critiques</h3>
            </div>
            <div class="space-y-3">
                @foreach($criticalAlerts as $alert)
                <div class="flex items-center justify-between bg-white dark:bg-gray-800 p-3 rounded-lg border border-red-200 dark:border-red-700">
                    <div class="flex items-center">
                        <span class="px-2 py-1 text-xs font-semibold bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded-full mr-3">
                            {{ strtoupper($alert['type_alerte']) }}
                        </span>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $alert['lot']['produit']['nom'] ?? 'Produit inconnu' }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $alert['message'] }}</p>
                        </div>
                    </div>
                    <a href="{{ route('alertes.show', $alert['id']) }}"
                       class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-200 font-medium text-sm">
                        Traiter →
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Section Principale -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Mouvements Récents -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Mouvements Récents</h3>
                    <a href="{{ route('mouvements.index') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-200 text-sm font-medium">
                        Voir tout →
                    </a>
                </div>
            </div>
            <div class="p-6">
                @if(count($recentMovements) > 0)
                    <div class="space-y-4">
                        @foreach($recentMovements as $movement)
                        <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center mr-3
                                    {{ $movement['type_mouvement'] === 'entree' ? 'bg-green-100 dark:bg-green-900' : 'bg-red-100 dark:bg-red-900' }}">
                                    @if($movement['type_mouvement'] === 'entree')
                                        <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                    @else
                                        <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                        </svg>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white">{{ $movement['lot']['produit']['nom'] ?? 'Produit inconnu' }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">
                                        {{ ucfirst($movement['type_mouvement']) }} - {{ $movement['quantite'] }} unités
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    {{ \Carbon\Carbon::parse($movement['created_at'])->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg class="w-16 h-16 text-gray-400 dark:text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                        </svg>
                        <p class="text-gray-600 dark:text-gray-400">Aucun mouvement récent</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Lots Expirant -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Lots Expirant (7 jours)</h3>
                    <a href="{{ route('lots.index', ['expiration_filter' => 'expires']) }}" class="text-orange-600 dark:text-orange-400 hover:text-orange-800 dark:hover:text-orange-200 text-sm font-medium">
                        Voir tout →
                    </a>
                </div>
            </div>
            <div class="p-6">
                @if(count($expiringLots) > 0)
                    <div class="space-y-4">
                        @foreach($expiringLots as $lot)
                        <div class="flex items-center justify-between p-3 bg-orange-50 dark:bg-orange-900/20 rounded-lg border border-orange-200 dark:border-orange-800">
                            <div>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $lot['produit']['nom'] ?? 'Produit inconnu' }}</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    Lot: {{ $lot['numero_lot'] }} - {{ $lot['quantite_actuelle'] }} unités
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium text-orange-600 dark:text-orange-400">
                                    {{ \Carbon\Carbon::parse($lot['date_peremption'])->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg class="w-16 h-16 text-gray-400 dark:text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-gray-600 dark:text-gray-400">Aucun lot expirant prochainement</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recherche Globale -->
    <div class="mb-8">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">🔍 Recherche Globale Optimisée</h3>
            <div class="relative">
                <input type="text"
                       x-model="searchQuery"
                       @input.debounce.300ms="performGlobalSearch()"
                       placeholder="Rechercher produits, lots, mouvements..."
                       class="w-full pl-10 pr-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>

            <!-- Résultats de recherche -->
            <div x-show="searchResults.show" class="mt-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Produits -->
                <div x-show="searchResults.produits.length > 0" class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4">
                    <h4 class="font-semibold text-blue-800 dark:text-blue-200 mb-2">Produits</h4>
                    <template x-for="produit in searchResults.produits" :key="produit.id">
                        <div class="text-sm text-blue-700 dark:text-blue-300 mb-1">
                            <span x-text="produit.nom"></span> (<span x-text="produit.code"></span>)
                        </div>
                    </template>
                </div>

                <!-- Lots -->
                <div x-show="searchResults.lots.length > 0" class="bg-green-50 dark:bg-green-900/20 rounded-lg p-4">
                    <h4 class="font-semibold text-green-800 dark:text-green-200 mb-2">Lots</h4>
                    <template x-for="lot in searchResults.lots" :key="lot.id">
                        <div class="text-sm text-green-700 dark:text-green-300 mb-1">
                            Lot <span x-text="lot.numero_lot"></span> - <span x-text="lot.produit"></span>
                        </div>
                    </template>
                </div>

                <!-- Mouvements -->
                <div x-show="searchResults.mouvements.length > 0" class="bg-purple-50 dark:bg-purple-900/20 rounded-lg p-4">
                    <h4 class="font-semibold text-purple-800 dark:text-purple-200 mb-2">Mouvements</h4>
                    <template x-for="mouvement in searchResults.mouvements" :key="mouvement.id">
                        <div class="text-sm text-purple-700 dark:text-purple-300 mb-1">
                            <span x-text="mouvement.type_mouvement"></span> - <span x-text="mouvement.produit"></span>
                        </div>
                    </template>
                </div>

                <!-- Alertes -->
                <div x-show="searchResults.alertes.length > 0" class="bg-red-50 dark:bg-red-900/20 rounded-lg p-4">
                    <h4 class="font-semibold text-red-800 dark:text-red-200 mb-2">Alertes</h4>
                    <template x-for="alerte in searchResults.alertes" :key="alerte.id">
                        <div class="text-sm text-red-700 dark:text-red-300 mb-1">
                            <span x-text="alerte.type_alerte"></span> - <span x-text="alerte.produit"></span>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions Rapides -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="{{ route('produits.index') }}"
           class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white rounded-xl p-6 block transition-all duration-200 transform hover:scale-105">
            <div class="flex items-center">
                <svg class="w-8 h-8 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                <div>
                    <h3 class="text-lg font-semibold">Gestion Produits</h3>
                    <p class="text-blue-100">Consulter et gérer les produits</p>
                </div>
            </div>
        </a>

        <a href="{{ route('lots.index') }}"
           class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white rounded-xl p-6 block transition-all duration-200 transform hover:scale-105">
            <div class="flex items-center">
                <svg class="w-8 h-8 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
                <div>
                    <h3 class="text-lg font-semibold">Gestion Lots</h3>
                    <p class="text-green-100">Suivre les lots et stock</p>
                </div>
            </div>
        </a>

        <a href="{{ route('alertes.index') }}"
           class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white rounded-xl p-6 block transition-all duration-200 transform hover:scale-105">
            <div class="flex items-center">
                <svg class="w-8 h-8 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 18.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
                <div>
                    <h3 class="text-lg font-semibold">Gestion Alertes</h3>
                    <p class="text-red-100">Traiter les alertes système</p>
                </div>
            </div>
        </a>
    </div>
</div>

<script>
function performanceDashboard() {
    return {
        searchQuery: '',
        searchResults: {
            show: false,
            produits: [],
            lots: [],
            mouvements: [],
            alertes: []
        },

        async performGlobalSearch() {
            if (this.searchQuery.length < 2) {
                this.searchResults.show = false;
                return;
            }

            try {
                const response = await fetch(`/performance/search?q=${encodeURIComponent(this.searchQuery)}`);
                const results = await response.json();

                this.searchResults = {
                    show: true,
                    ...results
                };
            } catch (error) {
                console.error('Erreur de recherche:', error);
            }
        },

        async refreshData() {
            // Actualiser la page pour récupérer les dernières données
            window.location.reload();
        }
    }
}
</script>
@endsection
