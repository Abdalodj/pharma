@extends('layouts.app')

@section('title', 'Historique des Mouvements')

@section('header')
<div class="bg-gradient-to-r from-purple-600 to-purple-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold">Historique des Mouvements</h1>
                    <p class="mt-2 text-purple-100">Traçabilité complète des opérations de stock</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('mouvements.export', request()->query()) }}"
                       class="inline-flex items-center px-4 py-2 bg-white text-purple-700 hover:bg-purple-50 rounded-lg font-medium transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Export CSV
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Statistiques rapides -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total mouvements</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_mouvements']) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Entrées</p>
                    <p class="text-2xl font-bold text-green-600">{{ number_format($stats['entrees']) }}</p>
                    <p class="text-xs text-gray-500">{{ number_format($stats['valeur_entrees'], 2) }} €</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-red-100 rounded-lg">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Sorties</p>
                    <p class="text-2xl font-bold text-red-600">{{ number_format($stats['sorties']) }}</p>
                    <p class="text-xs text-gray-500">{{ number_format($stats['valeur_sorties'], 2) }} €</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Aujourd'hui</p>
                    <p class="text-2xl font-bold text-blue-600">{{ number_format($stats['mouvements_aujourd_hui']) }}</p>
                    <p class="text-xs text-gray-500">{{ number_format($stats['produits_distinct']) }} produit(s)</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres et recherche -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Recherche</label>
                <input type="text"
                       id="search"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Produit, lot, référence..."
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
            </div>

            <div>
                <label for="type_mouvement" class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                <select id="type_mouvement"
                        name="type_mouvement"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    <option value="">Tous les types</option>
                    @foreach($typesMovement as $type)
                        <option value="{{ $type }}" {{ request('type_mouvement') == $type ? 'selected' : '' }}>
                            {{ ucfirst($type) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="produit_id" class="block text-sm font-medium text-gray-700 mb-1">Produit</label>
                <select id="produit_id"
                        name="produit_id"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    <option value="">Tous les produits</option>
                    @foreach($produits as $produit)
                        <option value="{{ $produit->id }}" {{ request('produit_id') == $produit->id ? 'selected' : '' }}>
                            {{ $produit->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label for="date_debut" class="block text-sm font-medium text-gray-700 mb-1">Du</label>
                    <input type="date"
                           id="date_debut"
                           name="date_debut"
                           value="{{ request('date_debut') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                </div>
                <div>
                    <label for="date_fin" class="block text-sm font-medium text-gray-700 mb-1">Au</label>
                    <input type="date"
                           id="date_fin"
                           name="date_fin"
                           value="{{ request('date_fin') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                </div>
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit"
                        class="flex-1 px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors">
                    Filtrer
                </button>
                <a href="{{ route('mouvements.index') }}"
                   class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-700 rounded-lg font-medium transition-colors">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Liste des mouvements -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        @if($mouvements->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Date/Heure
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Produit/Lot
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Type
                            </th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Quantité
                            </th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Valeur
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Référence
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Utilisateur
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($mouvements as $mouvement)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $mouvement->date_mouvement->format('d/m/Y') }}
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ $mouvement->date_mouvement->format('H:i:s') }}
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $mouvement->lot->produit->nom ?? 'N/A' }}
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        Lot: {{ $mouvement->lot->numero_lot ?? 'N/A' }}
                                    </div>
                                    @if($mouvement->lot->produit->code_produit)
                                        <div class="text-xs text-gray-400">
                                            {{ $mouvement->lot->produit->code_produit }}
                                        </div>
                                    @endif
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $typeColors = [
                                            'entree' => 'bg-green-100 text-green-800',
                                            'sortie' => 'bg-red-100 text-red-800',
                                            'ajustement' => 'bg-blue-100 text-blue-800',
                                            'peremption' => 'bg-orange-100 text-orange-800',
                                            'retour' => 'bg-purple-100 text-purple-800',
                                        ];
                                        $colorClass = $typeColors[$mouvement->type_mouvement] ?? 'bg-gray-100 text-gray-800';
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $colorClass }}">
                                        {{ ucfirst($mouvement->type_mouvement) }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="text-sm font-medium {{ $mouvement->quantite > 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $mouvement->quantite > 0 ? '+' : '' }}{{ $mouvement->quantite }}
                                    </div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @if($mouvement->prix_unitaire)
                                        <div class="text-sm text-gray-900">
                                            {{ number_format($mouvement->valeur_totale, 2) }} €
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ number_format($mouvement->prix_unitaire, 2) }} €/u
                                        </div>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    @if($mouvement->reference_document)
                                        <div class="text-sm text-gray-900">{{ $mouvement->reference_document }}</div>
                                    @endif
                                    @if($mouvement->motif)
                                        <div class="text-xs text-gray-500">{{ $mouvement->motif }}</div>
                                    @endif
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $mouvement->user->name ?? 'Système' }}</div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('mouvements.show', $mouvement) }}"
                                       class="text-purple-600 hover:text-purple-900 mr-3">
                                        Voir
                                    </a>
                                    <a href="{{ route('mouvements.par-lot', $mouvement->lot) }}"
                                       class="text-blue-600 hover:text-blue-900">
                                        Lot
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $mouvements->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="w-12 h-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun mouvement trouvé</h3>
                <p class="text-gray-500 mb-6">Aucun mouvement ne correspond aux critères de recherche.</p>
                <a href="{{ route('mouvements.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors">
                    Voir tous les mouvements
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
