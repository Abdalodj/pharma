<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Nouveau Lot
            </h2>
            <a href="{{ route('lots.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Retour
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('lots.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Numéro de lot -->
                        <div>
                            <label for="numero_lot" class="block text-sm font-medium text-gray-700">Numéro de lot *</label>
                            <input type="text" name="numero_lot" id="numero_lot" value="{{ old('numero_lot') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                   required>
                            @error('numero_lot')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Produit -->
                        <div>
                            <label for="produit_id" class="block text-sm font-medium text-gray-700">Produit *</label>
                            <select name="produit_id" id="produit_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    required>
                                <option value="">Sélectionner un produit</option>
                                @foreach($produits as $produit)
                                    <option value="{{ $produit->id }}" {{ old('produit_id') == $produit->id ? 'selected' : '' }}>
                                        {{ $produit->code_produit }} - {{ $produit->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('produit_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Fournisseur -->
                        <div>
                            <label for="fournisseur_id" class="block text-sm font-medium text-gray-700">Fournisseur *</label>
                            <select name="fournisseur_id" id="fournisseur_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    required>
                                <option value="">Sélectionner un fournisseur</option>
                                @foreach($fournisseurs as $fournisseur)
                                    <option value="{{ $fournisseur->id }}" {{ old('fournisseur_id') == $fournisseur->id ? 'selected' : '' }}>
                                        {{ $fournisseur->code_fournisseur }} - {{ $fournisseur->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('fournisseur_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Dates -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="date_reception" class="block text-sm font-medium text-gray-700">Date de réception *</label>
                                <input type="date" name="date_reception" id="date_reception" value="{{ old('date_reception', date('Y-m-d')) }}"
                                       max="{{ date('Y-m-d') }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                       required>
                                @error('date_reception')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="date_peremption" class="block text-sm font-medium text-gray-700">Date de péremption *</label>
                                <input type="date" name="date_peremption" id="date_peremption" value="{{ old('date_peremption') }}"
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                       required>
                                @error('date_peremption')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Quantité et prix -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="quantite_initiale" class="block text-sm font-medium text-gray-700">Quantité reçue *</label>
                                <input type="number" name="quantite_initiale" id="quantite_initiale" value="{{ old('quantite_initiale') }}"
                                       min="1" required
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('quantite_initiale')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="prix_achat_unitaire" class="block text-sm font-medium text-gray-700">Prix d'achat unitaire (€) *</label>
                                <input type="number" name="prix_achat_unitaire" id="prix_achat_unitaire" value="{{ old('prix_achat_unitaire') }}"
                                       step="0.01" min="0" required
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('prix_achat_unitaire')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Calcul automatique valeur totale -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-medium text-gray-700">Valeur totale du lot :</span>
                                <span id="valeur_totale" class="text-lg font-bold text-indigo-600">0.00 €</span>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700">Notes / Observations</label>
                            <textarea name="notes" id="notes" rows="3"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                      placeholder="Remarques sur la livraison, état du produit, etc.">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Informations supplémentaires -->
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <h4 class="text-sm font-medium text-blue-800 mb-2">ℹ️ Information</h4>
                            <ul class="text-sm text-blue-700 space-y-1">
                                <li>• Le lot sera automatiquement mis en statut "Valide" après création</li>
                                <li>• Un mouvement d'entrée sera créé automatiquement</li>
                                <li>• La quantité actuelle sera égale à la quantité initiale</li>
                                <li>• Une alerte sera générée si la date de péremption est proche (moins de 90 jours)</li>
                            </ul>
                        </div>

                        <!-- Boutons -->
                        <div class="flex justify-end space-x-3 pt-6">
                            <a href="{{ route('lots.index') }}"
                               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Annuler
                            </a>
                            <button type="submit"
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Créer le lot
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Script pour calcul automatique -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const quantiteInput = document.getElementById('quantite_initiale');
            const prixInput = document.getElementById('prix_achat_unitaire');
            const valeurTotale = document.getElementById('valeur_totale');

            function calculerValeurTotale() {
                const quantite = parseFloat(quantiteInput.value) || 0;
                const prix = parseFloat(prixInput.value) || 0;
                const total = quantite * prix;
                valeurTotale.textContent = total.toFixed(2) + ' €';
            }

            quantiteInput.addEventListener('input', calculerValeurTotale);
            prixInput.addEventListener('input', calculerValeurTotale);

            // Calcul initial
            calculerValeurTotale();
        });
    </script>
</x-app-layout>
