@extends('layouts.app')

@section('title', 'Historique du Produit')

@section('header')
<div class="bg-gradient-to-r from-indigo-600 to-indigo-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold">Historique du Produit</h1>
                    <p class="mt-2 text-indigo-100">{{ $produit->nom }} ({{ $produit->code_produit }})</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('mouvements.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-indigo-700 hover:bg-indigo-800 rounded-lg font-medium transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                        Tous les mouvements
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <!-- Informations du produit -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Informations du produit</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Nom du produit</label>
                    <p class="text-lg font-semibold text-gray-900">{{ $produit->nom }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Code produit</label>
                    <p class="text-lg font-semibold text-gray-900">{{ $produit->code_produit }}</p>
                </div>

                @if($produit->categorie)
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Catégorie</label>
                    <p class="text-lg font-semibold text-gray-900">{{ $produit->categorie->nom }}</p>
                </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Stock actuel</label>
                    <p class="text-lg font-semibold text-gray-900">{{ $produit->stock_total }}</p>
                    @if($produit->seuil_minimum)
                        <p class="text-sm {{ $produit->stock_total <= $produit->seuil_minimum ? 'text-red-500' : 'text-gray-500' }}">
                            Seuil: {{ $produit->seuil_minimum }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques du produit -->
    @php
        $totalEntrees = $mouvements->where('type_mouvement', 'entree')->sum('quantite');
        $totalSorties = abs($mouvements->where('type_mouvement', 'sortie')->sum('quantite'));
        $valeurEntrees = $mouvements->where('type_mouvement', 'entree')->sum('valeur_totale');
        $valeurSorties = $mouvements->where('type_mouvement', 'sortie')->sum('valeur_totale');
        $lotsDistincts = $mouvements->groupBy('lot_id')->count();
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-indigo-100 rounded-lg">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total mouvements</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $mouvements->count() }}</p>
                    <p class="text-xs text-gray-500">{{ $lotsDistincts }} lot(s)</p>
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
                    <p class="text-sm font-medium text-gray-600">Total entrées</p>
                    <p class="text-2xl font-bold text-green-600">{{ $totalEntrees }}</p>
                    <p class="text-xs text-gray-500">{{ number_format($valeurEntrees, 2) }} €</p>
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
                    <p class="text-sm font-medium text-gray-600">Total sorties</p>
                    <p class="text-2xl font-bold text-red-600">{{ $totalSorties }}</p>
                    <p class="text-xs text-gray-500">{{ number_format($valeurSorties, 2) }} €</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Valeur totale</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($valeurEntrees + $valeurSorties, 2) }} €</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Historique des mouvements -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Historique des mouvements</h2>
        </div>
        @if($mouvements->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Date/Heure
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Numéro de lot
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

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $mouvement->lot->numero_lot ?? 'N/A' }}
                                    </div>
                                    @if($mouvement->lot->date_peremption)
                                        <div class="text-xs text-gray-500">
                                            Exp: {{ $mouvement->lot->date_peremption->format('d/m/Y') }}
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
                                       class="text-indigo-600 hover:text-indigo-900 mr-3">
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
                <p class="text-gray-500">Ce produit n'a encore aucun mouvement enregistré.</p>
            </div>
        @endif
    </div>

    <!-- Actions -->
    <div class="flex items-center justify-between bg-white rounded-lg shadow-md p-6">
        <a href="{{ route('mouvements.index') }}"
           class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 font-medium transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            Tous les mouvements
        </a>

        <div class="flex space-x-3">
            <a href="{{ route('produits.show', $produit) }}"
               class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-medium transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                Voir le produit
            </a>

            <a href="{{ route('mouvements.export', ['produit_id' => $produit->id]) }}"
               class="inline-flex items-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Export CSV
            </a>
        </div>
    </div>
</div>
@endsection
