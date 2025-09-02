<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Nouveau Produit
            </h2>
            <a href="{{ route('produits.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Retour
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('produits.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Nom du produit -->
                        <div>
                            <label for="nom" class="block text-sm font-medium text-gray-700">Nom du produit *</label>
                            <input type="text" name="nom" id="nom" value="{{ old('nom') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                   required>
                            @error('nom')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Code produit -->
                        <div>
                            <label for="code_produit" class="block text-sm font-medium text-gray-700">Code produit *</label>
                            <input type="text" name="code_produit" id="code_produit" value="{{ old('code_produit') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                   required>
                            @error('code_produit')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" id="description" rows="3"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Catégorie -->
                        <div>
                            <label for="category_id" class="block text-sm font-medium text-gray-700">Catégorie *</label>
                            <select name="category_id" id="category_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    required>
                                <option value="">Sélectionner une catégorie</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Unité de mesure -->
                        <div>
                            <label for="unite_mesure" class="block text-sm font-medium text-gray-700">Unité de mesure *</label>
                            <select name="unite_mesure" id="unite_mesure"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    required>
                                <option value="">Sélectionner une unité</option>
                                <option value="boîte" {{ old('unite_mesure') == 'boîte' ? 'selected' : '' }}>Boîte</option>
                                <option value="flacon" {{ old('unite_mesure') == 'flacon' ? 'selected' : '' }}>Flacon</option>
                                <option value="tube" {{ old('unite_mesure') == 'tube' ? 'selected' : '' }}>Tube</option>
                                <option value="sachet" {{ old('unite_mesure') == 'sachet' ? 'selected' : '' }}>Sachet</option>
                                <option value="comprimé" {{ old('unite_mesure') == 'comprimé' ? 'selected' : '' }}>Comprimé</option>
                                <option value="ampoule" {{ old('unite_mesure') == 'ampoule' ? 'selected' : '' }}>Ampoule</option>
                            </select>
                            @error('unite_mesure')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Prix -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="prix_achat" class="block text-sm font-medium text-gray-700">Prix d'achat (€)</label>
                                <input type="number" name="prix_achat" id="prix_achat" value="{{ old('prix_achat') }}"
                                       step="0.01" min="0"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('prix_achat')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="prix_vente" class="block text-sm font-medium text-gray-700">Prix de vente (€)</label>
                                <input type="number" name="prix_vente" id="prix_vente" value="{{ old('prix_vente') }}"
                                       step="0.01" min="0"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('prix_vente')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Seuil minimum -->
                        <div>
                            <label for="seuil_minimum" class="block text-sm font-medium text-gray-700">Seuil minimum de stock *</label>
                            <input type="number" name="seuil_minimum" id="seuil_minimum" value="{{ old('seuil_minimum', 10) }}"
                                   min="0" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            @error('seuil_minimum')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Code barre -->
                        <div>
                            <label for="code_barre" class="block text-sm font-medium text-gray-700">Code barre</label>
                            <input type="text" name="code_barre" id="code_barre" value="{{ old('code_barre') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            @error('code_barre')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Prescription obligatoire -->
                        <div class="flex items-center">
                            <input type="checkbox" name="prescription_obligatoire" id="prescription_obligatoire" value="1"
                                   {{ old('prescription_obligatoire') ? 'checked' : '' }}
                                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <label for="prescription_obligatoire" class="ml-2 block text-sm text-gray-700">
                                Prescription obligatoire
                            </label>
                        </div>

                        <!-- Boutons -->
                        <div class="flex justify-end space-x-3 pt-6">
                            <a href="{{ route('produits.index') }}"
                               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Annuler
                            </a>
                            <button type="submit"
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Créer le produit
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
