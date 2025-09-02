@extends('layouts.app')

@section('title', 'Détail Réception')

@section('header')
<div class="bg-gradient-to-r from-green-600 to-green-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold">Détail de la Réception</h1>
                    <p class="mt-2 text-green-100">{{ $reference }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('receptions.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-green-700 hover:bg-green-800 rounded-lg font-medium transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                        Retour
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Informations générales de la réception -->
    @php
        $premierMouvement = $mouvements->first();
        $fournisseur = $premierMouvement->lot->fournisseur;
        $utilisateur = $premierMouvement->user;
        $dateReception = $premierMouvement->date_mouvement;
        $totalValeur = $mouvements->sum(function($mv) { return $mv->quantite * $mv->prix_unitaire; });
        $totalQuantite = $mouvements->sum('quantite');
    @endphp

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Informations de la réception</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Référence</label>
                    <p class="text-lg font-semibold text-gray-900">{{ $reference }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Date de réception</label>
                    <p class="text-lg font-semibold text-gray-900">{{ $dateReception->format('d/m/Y H:i') }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Fournisseur</label>
                    <p class="text-lg font-semibold text-gray-900">{{ $fournisseur->nom }}</p>
                    @if($fournisseur->telephone)
                        <p class="text-sm text-gray-500">{{ $fournisseur->telephone }}</p>
                    @endif
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Enregistré par</label>
                    <p class="text-lg font-semibold text-gray-900">{{ $utilisateur->name }}</p>
                </div>
            </div>

            <!-- Notes éventuelles -->
            @if($premierMouvement->notes && !str_starts_with($premierMouvement->notes, 'Réception - Ref:'))
                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-500 mb-2">Notes</label>
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-gray-700">{{ $premierMouvement->notes }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Résumé de la réception -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m13-8V4a1 1 0 00-1-1H7a1 1 0 00-1 1v1m8 0V4.5"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Lots reçus</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $mouvements->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Quantité totale</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalQuantite }}</p>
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
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalValeur, 2) }} €</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Détail des lots reçus -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Détail des lots reçus</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Produit
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Numéro de lot
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Date péremption
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Quantité
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Prix unitaire
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Valeur totale
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Statut
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($mouvements as $mouvement)
                        @php
                            $lot = $mouvement->lot;
                            $produit = $lot->produit;
                            $valeurLot = $mouvement->quantite * $mouvement->prix_unitaire;

                            // Calcul du statut de péremption
                            $joursAvantPeremption = now()->diffInDays($lot->date_peremption, false);
                            $statutPeremption = '';
                            $couleurStatut = '';

                            if ($joursAvantPeremption < 0) {
                                $statutPeremption = 'Expiré';
                                $couleurStatut = 'text-red-700 bg-red-50 border-red-200';
                            } elseif ($joursAvantPeremption <= 30) {
                                $statutPeremption = 'Expire bientôt';
                                $couleurStatut = 'text-orange-700 bg-orange-50 border-orange-200';
                            } elseif ($joursAvantPeremption <= 90) {
                                $statutPeremption = 'À surveiller';
                                $couleurStatut = 'text-yellow-700 bg-yellow-50 border-yellow-200';
                            } else {
                                $statutPeremption = 'Valide';
                                $couleurStatut = 'text-green-700 bg-green-50 border-green-200';
                            }
                        @endphp

                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $produit->nom }}</div>
                                    <div class="text-sm text-gray-500">{{ $produit->code_produit }}</div>
                                    @if($produit->categorie)
                                        <div class="text-xs text-gray-400">{{ $produit->categorie->nom }}</div>
                                    @endif
                                </div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $lot->numero_lot }}</div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $lot->date_peremption->format('d/m/Y') }}</div>
                                <div class="text-xs text-gray-500">
                                    @if($joursAvantPeremption >= 0)
                                        Dans {{ $joursAvantPeremption }} jour(s)
                                    @else
                                        Expiré depuis {{ abs($joursAvantPeremption) }} jour(s)
                                    @endif
                                </div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="text-sm font-medium text-green-600">{{ $mouvement->quantite }}</div>
                                <div class="text-xs text-gray-500">{{ $produit->unite_mesure ?? 'unité' }}</div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="text-sm text-gray-900">{{ number_format($mouvement->prix_unitaire, 2) }} €</div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="text-sm font-medium text-gray-900">{{ number_format($valeurLot, 2) }} €</div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $couleurStatut }}">
                                    {{ $statutPeremption }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="3" class="px-6 py-3 text-sm font-medium text-gray-900">
                            Total de la réception
                        </td>
                        <td class="px-6 py-3 text-center text-sm font-bold text-gray-900">
                            {{ $totalQuantite }}
                        </td>
                        <td class="px-6 py-3 text-center text-sm text-gray-500">
                            -
                        </td>
                        <td class="px-6 py-3 text-center text-sm font-bold text-gray-900">
                            {{ number_format($totalValeur, 2) }} €
                        </td>
                        <td class="px-6 py-3"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex items-center justify-between bg-white rounded-lg shadow-md p-6">
        <a href="{{ route('receptions.index') }}"
           class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 font-medium transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            Retour à l'historique
        </a>

        <div class="flex space-x-3">
            <button onclick="window.print()"
                    class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Imprimer
            </button>

            <a href="{{ route('receptions.create') }}"
               class="inline-flex items-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Nouvelle réception
            </a>
        </div>
    </div>
</div>

<!-- Styles d'impression -->
<style>
@media print {
    .no-print {
        display: none !important;
    }

    body {
        -webkit-print-color-adjust: exact;
        color-adjust: exact;
    }

    .bg-gradient-to-r {
        background: #059669 !important;
        -webkit-print-color-adjust: exact;
    }
}
</style>
@endsection
