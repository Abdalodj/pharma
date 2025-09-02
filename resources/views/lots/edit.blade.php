<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Édition du Lot {{ $lot->numero_lot }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('lots.show', $lot) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Voir le lot
                </a>
                <a href="{{ route('lots.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Retour
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('lots.update', $lot) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <!-- Informations non modifiables -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Informations du lot</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                <div>
                                    <span class="font-medium text-gray-700">Produit :</span>
                                    <span class="text-gray-900">{{ $lot->produit->nom ?? 'N/A' }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-700">Fournisseur :</span>
                                    <span class="text-gray-900">{{ $lot->fournisseur->nom ?? 'N/A' }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-700">Date de réception :</span>
                                    <span class="text-gray-900">{{ $lot->date_reception?->format('d/m/Y') ?? 'N/A' }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-700">Quantité initiale :</span>
                                    <span class="text-gray-900">{{ $lot->quantite_initiale }} {{ $lot->produit->unite_mesure ?? '' }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-700">Quantité actuelle :</span>
                                    <span class="text-gray-900 @if($lot->quantite_actuelle <= 0) text-red-600 font-bold @endif">
                                        {{ $lot->quantite_actuelle }} {{ $lot->produit->unite_mesure ?? '' }}
                                    </span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-700">Valeur totale :</span>
                                    <span class="text-gray-900">{{ number_format($lot->valeur_totale, 2) }} €</span>
                                </div>
                            </div>
                        </div>

                        <!-- Champs modifiables -->
                        <div class="space-y-6">
                            <!-- Numéro de lot -->
                            <div>
                                <label for="numero_lot" class="block text-sm font-medium text-gray-700">Numéro de lot *</label>
                                <input type="text" name="numero_lot" id="numero_lot" value="{{ old('numero_lot', $lot->numero_lot) }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                       required>
                                @error('numero_lot')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Date de péremption -->
                            <div>
                                <label for="date_peremption" class="block text-sm font-medium text-gray-700">Date de péremption *</label>
                                <input type="date" name="date_peremption" id="date_peremption"
                                       value="{{ old('date_peremption', $lot->date_peremption?->format('Y-m-d')) }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                       required>
                                @error('date_peremption')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                @if($lot->date_peremption && $lot->jours_restants <= 30)
                                    <p class="mt-1 text-sm text-yellow-600">
                                        ⚠️ Ce lot expire dans {{ $lot->jours_restants }} jours
                                    </p>
                                @endif
                                @if($lot->est_expire)
                                    <p class="mt-1 text-sm text-red-600">
                                        ❌ Ce lot est expiré
                                    </p>
                                @endif
                            </div>

                            <!-- Statut -->
                            <div>
                                <label for="statut" class="block text-sm font-medium text-gray-700">Statut *</label>
                                <select name="statut" id="statut"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                        required>
                                    <option value="valide" {{ old('statut', $lot->statut) == 'valide' ? 'selected' : '' }}>
                                        Valide
                                    </option>
                                    <option value="quarantaine" {{ old('statut', $lot->statut) == 'quarantaine' ? 'selected' : '' }}>
                                        Quarantaine
                                    </option>
                                    @if(Auth::user()->isGerante())
                                        <option value="retourne" {{ old('statut', $lot->statut) == 'retourne' ? 'selected' : '' }}>
                                            Retourné
                                        </option>
                                        <option value="detruit" {{ old('statut', $lot->statut) == 'detruit' ? 'selected' : '' }}>
                                            Détruit
                                        </option>
                                    @endif
                                </select>
                                @error('statut')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-sm text-gray-500">
                                    Changement de statut possible uniquement par la gérante pour retour/destruction
                                </p>
                            </div>

                            <!-- Notes -->
                            <div>
                                <label for="notes" class="block text-sm font-medium text-gray-700">Notes / Observations</label>
                                <textarea name="notes" id="notes" rows="4"
                                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                          placeholder="Ajoutez vos observations sur ce lot...">{{ old('notes', $lot->notes) }}</textarea>
                                @error('notes')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Alerte si statut critique -->
                        @if(in_array($lot->statut, ['quarantaine', 'retourne', 'detruit']))
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                <h4 class="text-sm font-medium text-yellow-800 mb-2">⚠️ Attention</h4>
                                <p class="text-sm text-yellow-700">
                                    Ce lot est actuellement en statut "{{ ucfirst($lot->statut) }}".
                                    Vérifiez que ce changement est approprié avant de sauvegarder.
                                </p>
                            </div>
                        @endif

                        <!-- Informations sur les mouvements -->
                        @if($lot->mouvements->count() > 0)
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <h4 class="text-sm font-medium text-blue-800 mb-2">📊 Historique des mouvements</h4>
                                <p class="text-sm text-blue-700">
                                    Ce lot a {{ $lot->mouvements->count() }} mouvement(s) enregistré(s).
                                    <a href="{{ route('lots.show', $lot) }}" class="underline">Voir le détail</a>
                                </p>
                            </div>
                        @endif

                        <!-- Boutons -->
                        <div class="flex justify-end space-x-3 pt-6">
                            <a href="{{ route('lots.index') }}"
                               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Annuler
                            </a>
                            <button type="submit"
                                    class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                                Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
