<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                📄 Créer un Bordereau de {{ $type === 'destruction' ? 'Destruction' : 'Retour Fournisseur' }}
            </h2>
            <a href="{{ route('bordereaux.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Retour à la liste
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <!-- Formulaire de création -->
                    <form method="POST" action="{{ route('bordereaux.store') }}" class="space-y-6">
                        @csrf

                        <!-- Type d'opération -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="type_operation" class="block text-sm font-medium text-gray-700 mb-2">
                                    Type d'opération <span class="text-red-500">*</span>
                                </label>
                                <select name="type_operation" id="type_operation"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        required>
                                    <option value="destruction" {{ $type === 'destruction' ? 'selected' : '' }}>
                                        Destruction
                                    </option>
                                    <option value="retour_fournisseur" {{ $type === 'retour_fournisseur' ? 'selected' : '' }}>
                                        Retour Fournisseur
                                    </option>
                                </select>
                                @error('type_operation')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Fournisseur (conditionnel) -->
                            <div id="fournisseur-field" class="{{ $type === 'destruction' ? 'hidden' : '' }}">
                                <label for="fournisseur_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    Fournisseur
                                </label>
                                <select name="fournisseur_id" id="fournisseur_id"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">Sélectionner un fournisseur</option>
                                    @foreach($fournisseurs as $fournisseur)
                                        <option value="{{ $fournisseur->id }}">{{ $fournisseur->nom }}</option>
                                    @endforeach
                                </select>
                                @error('fournisseur_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Motif -->
                        <div>
                            <label for="motif" class="block text-sm font-medium text-gray-700 mb-2">
                                Motif <span class="text-red-500">*</span>
                            </label>
                            <textarea name="motif" id="motif" rows="3"
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                      placeholder="Décrivez le motif de cette opération..."
                                      required>{{ old('motif') }}</textarea>
                            @error('motif')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Date d'opération -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="date_operation" class="block text-sm font-medium text-gray-700 mb-2">
                                    Date d'opération <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="date_operation" id="date_operation"
                                       value="{{ old('date_operation', now()->format('Y-m-d')) }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       required>
                                @error('date_operation')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="responsable" class="block text-sm font-medium text-gray-700 mb-2">
                                    Responsable
                                </label>
                                <input type="text" name="responsable" id="responsable"
                                       value="{{ old('responsable', auth()->user()->name) }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       readonly>
                            </div>
                        </div>

                        <!-- Section de sélection des lots -->
                        <div class="border-t pt-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                                Sélection des lots
                            </h3>

                            <!-- Recherche de produits -->
                            <div class="mb-4">
                                <label for="produit-search" class="block text-sm font-medium text-gray-700 mb-2">
                                    Rechercher un produit
                                </label>
                                <input type="text" id="produit-search"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       placeholder="Tapez le nom du produit...">
                            </div>

                            <!-- Liste des lots sélectionnés -->
                            <div id="lots-selectionnes" class="space-y-2">
                                <div class="text-gray-500 text-center py-4 border-2 border-dashed border-gray-300 rounded-lg">
                                    Aucun lot sélectionné. Utilisez la recherche ci-dessus pour ajouter des lots.
                                </div>
                            </div>
                        </div>

                        <!-- Observations -->
                        <div>
                            <label for="observations" class="block text-sm font-medium text-gray-700 mb-2">
                                Observations
                            </label>
                            <textarea name="observations" id="observations" rows="3"
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                      placeholder="Observations complémentaires...">{{ old('observations') }}</textarea>
                            @error('observations')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Actions -->
                        <div class="flex justify-end space-x-4 pt-6 border-t">
                            <a href="{{ route('bordereaux.index') }}"
                               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Annuler
                            </a>
                            <button type="submit"
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Créer le bordereau
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript pour l'interface -->
    <script>
        // Gérer l'affichage conditionnel du champ fournisseur
        document.getElementById('type_operation').addEventListener('change', function() {
            const fournisseurField = document.getElementById('fournisseur-field');
            const fournisseurSelect = document.getElementById('fournisseur_id');

            if (this.value === 'retour_fournisseur') {
                fournisseurField.classList.remove('hidden');
                fournisseurSelect.required = true;
            } else {
                fournisseurField.classList.add('hidden');
                fournisseurSelect.required = false;
                fournisseurSelect.value = '';
            }
        });

        // Recherche de produits (simulation - à implémenter avec AJAX)
        document.getElementById('produit-search').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            // TODO: Implémenter la recherche AJAX des produits
            console.log('Recherche:', searchTerm);
        });

        // Initialiser l'état du formulaire
        document.addEventListener('DOMContentLoaded', function() {
            const typeOperation = document.getElementById('type_operation');
            typeOperation.dispatchEvent(new Event('change'));
        });
    </script>
</x-app-layout>
