<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Édition du Fournisseur {{ $fournisseur->nom }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('fournisseurs.show', $fournisseur) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Voir le fournisseur
                </a>
                <a href="{{ route('fournisseurs.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Retour
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('fournisseurs.update', $fournisseur) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <!-- Code fournisseur -->
                        <div>
                            <label for="code_fournisseur" class="block text-sm font-medium text-gray-700">Code fournisseur *</label>
                            <input type="text" name="code_fournisseur" id="code_fournisseur"
                                   value="{{ old('code_fournisseur', $fournisseur->code_fournisseur) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                   required>
                            @error('code_fournisseur')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nom -->
                        <div>
                            <label for="nom" class="block text-sm font-medium text-gray-700">Nom du fournisseur *</label>
                            <input type="text" name="nom" id="nom"
                                   value="{{ old('nom', $fournisseur->nom) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                   required>
                            @error('nom')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Contact principal -->
                        <div>
                            <label for="contact_principal" class="block text-sm font-medium text-gray-700">Contact principal</label>
                            <input type="text" name="contact_principal" id="contact_principal"
                                   value="{{ old('contact_principal', $fournisseur->contact_principal) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            @error('contact_principal')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Informations de contact -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="telephone" class="block text-sm font-medium text-gray-700">Téléphone</label>
                                <input type="tel" name="telephone" id="telephone"
                                       value="{{ old('telephone', $fournisseur->telephone) }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('telephone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                <input type="email" name="email" id="email"
                                       value="{{ old('email', $fournisseur->email) }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Statut -->
                        <div>
                            <label for="statut" class="block text-sm font-medium text-gray-700">Statut *</label>
                            <select name="statut" id="statut"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    required>
                                <option value="actif" {{ old('statut', $fournisseur->statut) == 'actif' ? 'selected' : '' }}>
                                    Actif
                                </option>
                                <option value="inactif" {{ old('statut', $fournisseur->statut) == 'inactif' ? 'selected' : '' }}>
                                    Inactif
                                </option>
                            </select>
                            @error('statut')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-sm text-gray-500">
                                Un fournisseur inactif ne pourra plus être sélectionné pour de nouveaux lots
                            </p>
                        </div>

                        <!-- Adresse -->
                        <div>
                            <label for="adresse" class="block text-sm font-medium text-gray-700">Adresse complète</label>
                            <textarea name="adresse" id="adresse" rows="3"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('adresse', $fournisseur->adresse) }}</textarea>
                            @error('adresse')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Notes -->
                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700">Notes / Observations</label>
                            <textarea name="notes" id="notes" rows="3"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('notes', $fournisseur->notes) }}</textarea>
                            @error('notes')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Informations sur les lots -->
                        @if($fournisseur->lots()->count() > 0)
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <h4 class="text-sm font-medium text-blue-800 mb-2">📊 Informations sur les lots</h4>
                                <p class="text-sm text-blue-700">
                                    Ce fournisseur a {{ $fournisseur->lots()->count() }} lot(s) enregistré(s).
                                    <a href="{{ route('fournisseurs.show', $fournisseur) }}" class="underline">Voir le détail</a>
                                </p>
                            </div>
                        @endif

                        <!-- Boutons -->
                        <div class="flex justify-end space-x-3 pt-6">
                            <a href="{{ route('fournisseurs.index') }}"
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
