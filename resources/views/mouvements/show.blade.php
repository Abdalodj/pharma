@extends('layouts.app')

@section('title', 'Détail du Mouvement')

@section('header')
<div class="bg-gradient-to-r from-purple-600 to-purple-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold">Détail du Mouvement</h1>
                    <p class="mt-2 text-purple-100">{{ $mouvement->date_mouvement->format('d/m/Y à H:i:s') }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('mouvements.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-purple-700 hover:bg-purple-800 rounded-lg font-medium transition-colors">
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
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Informations principales -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Informations du mouvement</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Type de mouvement</label>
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
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $colorClass }}">
                        {{ ucfirst($mouvement->type_mouvement) }}
                    </span>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Date et heure</label>
                    <p class="text-lg font-semibold text-gray-900">{{ $mouvement->date_mouvement->format('d/m/Y à H:i:s') }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Quantité</label>
                    <p class="text-lg font-semibold {{ $mouvement->quantite > 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $mouvement->quantite > 0 ? '+' : '' }}{{ $mouvement->quantite }}
                    </p>
                </div>

                @if($mouvement->prix_unitaire)
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Valeur</label>
                    <p class="text-lg font-semibold text-gray-900">{{ number_format($mouvement->valeur_totale, 2) }} €</p>
                    <p class="text-sm text-gray-500">{{ number_format($mouvement->prix_unitaire, 2) }} € par unité</p>
                </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Utilisateur</label>
                    <p class="text-lg font-semibold text-gray-900">{{ $mouvement->user->name ?? 'Système' }}</p>
                </div>

                @if($mouvement->reference_document)
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Référence document</label>
                    <p class="text-lg font-semibold text-gray-900">{{ $mouvement->reference_document }}</p>
                </div>
                @endif
            </div>

            @if($mouvement->motif || $mouvement->notes)
            <div class="mt-6 space-y-4">
                @if($mouvement->motif)
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-2">Motif</label>
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-gray-700">{{ $mouvement->motif }}</p>
                    </div>
                </div>
                @endif

                @if($mouvement->notes)
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-2">Notes</label>
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-gray-700">{{ $mouvement->notes }}</p>
                    </div>
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>

    <!-- Informations du produit et du lot -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Produit et lot concernés</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Informations produit -->
                <div>
                    <h3 class="text-md font-medium text-gray-900 mb-4">Produit</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Nom</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $mouvement->lot->produit->nom ?? 'N/A' }}</p>
                        </div>

                        @if($mouvement->lot->produit->code_produit)
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Code produit</label>
                            <p class="text-gray-700">{{ $mouvement->lot->produit->code_produit }}</p>
                        </div>
                        @endif

                        @if($mouvement->lot->produit->categorie)
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Catégorie</label>
                            <p class="text-gray-700">{{ $mouvement->lot->produit->categorie->nom }}</p>
                        </div>
                        @endif

                        <div>
                            <label class="block text-sm font-medium text-gray-500">Stock actuel du produit</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $mouvement->lot->produit->stock_total }}</p>
                        </div>
                    </div>
                </div>

                <!-- Informations lot -->
                <div>
                    <h3 class="text-md font-medium text-gray-900 mb-4">Lot</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Numéro de lot</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $mouvement->lot->numero_lot ?? 'N/A' }}</p>
                        </div>

                        @if($mouvement->lot->date_peremption)
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Date de péremption</label>
                            <p class="text-gray-700">{{ $mouvement->lot->date_peremption->format('d/m/Y') }}</p>
                            @php
                                $joursAvantPeremption = now()->diffInDays($mouvement->lot->date_peremption, false);
                            @endphp
                            @if($joursAvantPeremption < 0)
                                <span class="text-xs text-red-600">Expiré depuis {{ abs($joursAvantPeremption) }} jour(s)</span>
                            @elseif($joursAvantPeremption <= 30)
                                <span class="text-xs text-orange-600">Expire dans {{ $joursAvantPeremption }} jour(s)</span>
                            @else
                                <span class="text-xs text-green-600">{{ $joursAvantPeremption }} jour(s) avant expiration</span>
                            @endif
                        </div>
                        @endif

                        <div>
                            <label class="block text-sm font-medium text-gray-500">Quantité actuelle du lot</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $mouvement->lot->quantite_actuelle }}</p>
                        </div>

                        @if($mouvement->lot->fournisseur)
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Fournisseur</label>
                            <p class="text-gray-700">{{ $mouvement->lot->fournisseur->nom }}</p>
                        </div>
                        @endif

                        <div>
                            <label class="block text-sm font-medium text-gray-500">Statut du lot</label>
                            @php
                                $statutColors = [
                                    'valide' => 'bg-green-100 text-green-800',
                                    'quarantaine' => 'bg-yellow-100 text-yellow-800',
                                    'retourne' => 'bg-orange-100 text-orange-800',
                                    'detruit' => 'bg-red-100 text-red-800',
                                ];
                                $statutClass = $statutColors[$mouvement->lot->statut] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statutClass }}">
                                {{ ucfirst($mouvement->lot->statut) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex items-center justify-between bg-white rounded-lg shadow-md p-6">
        <a href="{{ route('mouvements.index') }}"
           class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 font-medium transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            Retour à l'historique
        </a>

        <div class="flex space-x-3">
            <a href="{{ route('mouvements.par-lot', $mouvement->lot) }}"
               class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Historique du lot
            </a>

            <a href="{{ route('mouvements.par-produit', $mouvement->lot->produit) }}"
               class="inline-flex items-center px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
                Historique du produit
            </a>
        </div>
    </div>
</div>
@endsection
