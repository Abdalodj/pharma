<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                ⏰ Rapport des Produits Proches de l'Expiration
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('perimes.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Retour
                </a>
                <button onclick="window.print()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Imprimer
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Filtres -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('perimes.rapport.proches-expiration') }}" class="flex items-end space-x-4">
                        <div>
                            <label for="jours" class="block text-sm font-medium text-gray-700 mb-2">
                                Nombre de jours avant expiration
                            </label>
                            <select name="jours" id="jours" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="7" {{ $joursAvant == 7 ? 'selected' : '' }}>7 jours</option>
                                <option value="15" {{ $joursAvant == 15 ? 'selected' : '' }}>15 jours</option>
                                <option value="30" {{ $joursAvant == 30 ? 'selected' : '' }}>30 jours</option>
                                <option value="60" {{ $joursAvant == 60 ? 'selected' : '' }}>60 jours</option>
                                <option value="90" {{ $joursAvant == 90 ? 'selected' : '' }}>90 jours</option>
                            </select>
                        </div>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                            Actualiser
                        </button>
                    </form>
                </div>
            </div>

            <!-- Résumé statistiques -->
            @if(isset($rapport['statistiques']))
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-2 rounded-md bg-red-500">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Total Lots</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $rapport['statistiques']['total_lots'] ?? 0 }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-2 rounded-md bg-orange-500">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Produits Uniques</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $rapport['statistiques']['produits_uniques'] ?? 0 }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-2 rounded-md bg-yellow-500">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Quantité Totale</p>
                                <p class="text-lg font-semibold text-gray-900">{{ number_format($rapport['statistiques']['quantite_totale'] ?? 0) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-2 rounded-md bg-green-500">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Valeur Estimée</p>
                                <p class="text-lg font-semibold text-gray-900">{{ number_format($rapport['statistiques']['valeur_totale'] ?? 0, 2) }} €</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Liste des lots -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Lots expirant dans les {{ $joursAvant }} prochains jours
                        </h3>
                        <span class="text-sm text-gray-500">
                            {{ isset($rapport['lots']) ? count($rapport['lots']) : 0 }} lot(s) trouvé(s)
                        </span>
                    </div>

                    @if(isset($rapport['lots']) && count($rapport['lots']) > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Produit
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Lot
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Date Expiration
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Jours Restants
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Quantité
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Valeur
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Urgence
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($rapport['lots'] as $lot)
                                @php
                                    $joursRestants = now()->diffInDays($lot->date_peremption, false);
                                    $urgenceClass = match(true) {
                                        $joursRestants <= 7 => 'bg-red-100 text-red-800',
                                        $joursRestants <= 15 => 'bg-orange-100 text-orange-800',
                                        $joursRestants <= 30 => 'bg-yellow-100 text-yellow-800',
                                        default => 'bg-green-100 text-green-800'
                                    };
                                    $urgenceLabel = match(true) {
                                        $joursRestants <= 7 => 'CRITIQUE',
                                        $joursRestants <= 15 => 'URGENT',
                                        $joursRestants <= 30 => 'ATTENTION',
                                        default => 'NORMAL'
                                    };
                                @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $lot->produit->nom }}</div>
                                        <div class="text-sm text-gray-500">{{ $lot->produit->category->nom ?? 'Sans catégorie' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $lot->numero_lot }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $lot->date_peremption->format('d/m/Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $joursRestants }} jour(s)
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ number_format($lot->quantite_actuelle) }} {{ $lot->produit->unite_mesure }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ number_format($lot->quantite_actuelle * $lot->prix_achat_unitaire, 2) }} €
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $urgenceClass }}">
                                            {{ $urgenceLabel }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-8">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun lot trouvé</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Aucun lot n'expire dans les {{ $joursAvant }} prochains jours.
                        </p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="mt-6 flex justify-center space-x-4">
                <a href="{{ route('perimes.export.csv') }}"
                   class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Exporter en CSV
                </a>
                <a href="{{ route('bordereaux.create', ['type' => 'destruction']) }}"
                   class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                    Créer un Bordereau de Destruction
                </a>
            </div>
        </div>
    </div>

    <style media="print">
        .no-print {
            display: none !important;
        }

        body {
            background: white !important;
        }

        .bg-gray-50 {
            background: #f9fafb !important;
        }
    </style>
</x-app-layout>
