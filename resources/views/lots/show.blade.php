<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Lot {{ $lot->numero_lot }}
            </h2>
            <div class="flex space-x-2">
                @if($lot->statut === 'valide')
                    <a href="{{ route('lots.edit', $lot) }}" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                        Éditer
                    </a>
                @endif
                <a href="{{ route('lots.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Retour à la liste
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Informations principales du lot -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations du lot</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Colonne 1 -->
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Numéro de lot</label>
                                <p class="mt-1 text-lg font-semibold text-gray-900">{{ $lot->numero_lot }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Produit</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $lot->produit->nom ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-500">{{ $lot->produit->code_produit ?? '' }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Catégorie</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $lot->produit->category->nom ?? 'N/A' }}</p>
                            </div>
                        </div>

                        <!-- Colonne 2 -->
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Fournisseur</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $lot->fournisseur->nom ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-500">{{ $lot->fournisseur->code_fournisseur ?? '' }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Date de réception</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $lot->date_reception?->format('d/m/Y') ?? 'N/A' }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Date de péremption</label>
                                <p class="mt-1 text-sm @if($lot->est_expire) text-red-600 font-bold @elseif($lot->jours_restants <= 30) text-yellow-600 font-semibold @else text-gray-900 @endif">
                                    {{ $lot->date_peremption?->format('d/m/Y') ?? 'N/A' }}
                                    @if($lot->est_expire)
                                        <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded-full ml-2">Expiré</span>
                                    @elseif($lot->jours_restants <= 30)
                                        <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full ml-2">{{ $lot->jours_restants }} jours</span>
                                    @else
                                        <span class="text-xs text-gray-500 ml-2">({{ $lot->jours_restants }} jours)</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Colonne 3 -->
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Statut</label>
                                <p class="mt-1">
                                    @switch($lot->statut)
                                        @case('valide')
                                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                Valide
                                            </span>
                                            @break
                                        @case('quarantaine')
                                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                Quarantaine
                                            </span>
                                            @break
                                        @case('retourne')
                                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                Retourné
                                            </span>
                                            @break
                                        @case('detruit')
                                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                Détruit
                                            </span>
                                            @break
                                    @endswitch
                                </p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Quantités</label>
                                <p class="mt-1 text-sm text-gray-900">
                                    <span class="font-semibold">{{ $lot->quantite_actuelle }}</span> / {{ $lot->quantite_initiale }}
                                    <span class="text-gray-500">{{ $lot->produit->unite_mesure ?? '' }}</span>
                                </p>
                                <div class="mt-1 w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $lot->quantite_initiale > 0 ? ($lot->quantite_actuelle / $lot->quantite_initiale * 100) : 0 }}%"></div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Valeur</label>
                                <p class="mt-1 text-lg font-semibold text-gray-900">{{ number_format($lot->valeur_totale, 2) }} €</p>
                                <p class="text-xs text-gray-500">{{ number_format($lot->prix_achat_unitaire, 2) }} € / unité</p>
                            </div>
                        </div>
                    </div>

                    <!-- Notes -->
                    @if($lot->notes)
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Notes / Observations</label>
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <p class="text-sm text-gray-900">{{ $lot->notes }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Actions rapides -->
            @if($lot->statut === 'valide' && Auth::user()->isGerante())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions</h3>
                        <div class="flex space-x-3">
                            <form action="{{ route('lots.quarantaine', $lot) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded"
                                        onclick="return confirm('Mettre ce lot en quarantaine ?')">
                                    Mettre en quarantaine
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Historique des mouvements -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Historique des mouvements</h3>

                    @if($lot->mouvements->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Date
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Type
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Quantité
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Motif
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Utilisateur
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($lot->mouvements->sortByDesc('date_mouvement') as $mouvement)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $mouvement->date_mouvement->format('d/m/Y H:i') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @switch($mouvement->type_mouvement)
                                                    @case('entree')
                                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                            Entrée
                                                        </span>
                                                        @break
                                                    @case('sortie')
                                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                            Sortie
                                                        </span>
                                                        @break
                                                    @case('ajustement')
                                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                            Ajustement
                                                        </span>
                                                        @break
                                                    @case('retour')
                                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                                            Retour
                                                        </span>
                                                        @break
                                                    @case('peremption')
                                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                                            Péremption
                                                        </span>
                                                        @break
                                                @endswitch
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                <span class="@if($mouvement->quantite > 0) text-green-600 @else text-red-600 @endif font-semibold">
                                                    {{ $mouvement->quantite > 0 ? '+' : '' }}{{ $mouvement->quantite }}
                                                </span>
                                                {{ $lot->produit->unite_mesure ?? '' }}
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-900">
                                                {{ $mouvement->motif ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $mouvement->user->name ?? 'N/A' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="text-gray-400 text-lg mb-2">📦</div>
                            <p class="text-gray-500">Aucun mouvement enregistré pour ce lot</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
