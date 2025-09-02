@extends('layouts.app')

@section('title', 'Gestion des Périmés')

@section('content')
<div class="container mx-auto px-4 py-8" x-data="perimesManager()">
    <!-- En-tête avec actions -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    💀 Gestion des Périmés
                </h1>
                <p class="text-gray-600">
                    Suivi et traitement des produits périmés et en fin de validité
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 mt-4 lg:mt-0">
                <form action="{{ route('perimes.detecter') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center gap-2">
                        🔍 Détecter Périmés
                    </button>
                </form>

                <form action="{{ route('perimes.traitement-automatique') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center gap-2">
                        🤖 Traitement Auto
                    </button>
                </form>

                <a href="{{ route('perimes.rapport.proches-expiration') }}"
                   class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center gap-2 text-center">
                    📊 Rapport Expiration
                </a>
            </div>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-gray-100 text-gray-600 mr-4">
                    📦
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Total</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['total'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                    ⏳
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">En Attente</p>
                    <p class="text-2xl font-semibold text-yellow-600">{{ $stats['en_attente'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100 text-orange-600 mr-4">
                    🚫
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Quarantaine</p>
                    <p class="text-2xl font-semibold text-orange-600">{{ $stats['en_quarantaine'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                    ✅
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Traités</p>
                    <p class="text-2xl font-semibold text-green-600">{{ $stats['traites'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-100 text-red-600 mr-4">
                    💰
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Valeur Totale</p>
                    <p class="text-lg font-semibold text-red-600">{{ number_format($stats['valeur_totale'], 2, ',', ' ') }} €</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <form method="GET" action="{{ route('perimes.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Action</label>
                <select name="action" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Toutes les actions</option>
                    <option value="en_attente" {{ request('action') === 'en_attente' ? 'selected' : '' }}>En attente</option>
                    <option value="quarantaine" {{ request('action') === 'quarantaine' ? 'selected' : '' }}>En quarantaine</option>
                    <option value="retour_fournisseur" {{ request('action') === 'retour_fournisseur' ? 'selected' : '' }}>Retour fournisseur</option>
                    <option value="destruction" {{ request('action') === 'destruction' ? 'selected' : '' }}>Destruction</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date début</label>
                <input type="date" name="date_debut" value="{{ request('date_debut') }}"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date fin</label>
                <input type="date" name="date_fin" value="{{ request('date_fin') }}"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Recherche</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Numéro lot, produit..."
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                    🔍 Filtrer
                </button>
                <a href="{{ route('perimes.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                    🔄 Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Actions en lot -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6" x-show="selectedItems.length > 0" x-cloak>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-2">
                <span class="text-sm font-medium text-gray-700">
                    <span x-text="selectedItems.length"></span> produit(s) sélectionné(s)
                </span>
            </div>

            <div class="flex gap-2">
                <button @click="actionBatch('quarantaine')"
                        class="bg-orange-600 hover:bg-orange-700 text-white px-3 py-2 rounded text-sm transition-colors duration-200">
                    🚫 Quarantaine
                </button>
                <button @click="showBordereauModal = true"
                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded text-sm transition-colors duration-200">
                    📄 Créer Bordereau
                </button>
                <button @click="clearSelection()"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-2 rounded text-sm transition-colors duration-200">
                    ❌ Annuler
                </button>
            </div>
        </div>
    </div>

    <!-- Liste des périmés -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" x-model="selectAll" @change="toggleSelectAll()"
                                   class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lot</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expiration</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantité</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Valeur</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Responsable</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($registres as $registre)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <input type="checkbox"
                                   x-model="selectedItems"
                                   value="{{ $registre->id }}"
                                   class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">
                                {{ $registre->produit->nom ?? 'N/A' }}
                            </div>
                            <div class="text-sm text-gray-500">
                                {{ $registre->produit->category->nom ?? 'N/A' }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $registre->numero_lot }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                {{ $registre->date_peremption->format('d/m/Y') }}
                            </div>
                            <div class="text-xs text-red-600">
                                {{ $registre->jours_depuis_peremption }} jours
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $registre->quantite_perimee }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ number_format($registre->valeur_perimee, 2, ',', ' ') }} €
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $registre->classe_action }}">
                                {{ $registre->icone_action }} {{ $registre->libelle_action }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $registre->responsable->name ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="{{ route('perimes.show', $registre) }}"
                                   class="text-blue-600 hover:text-blue-900">
                                    👁️ Voir
                                </a>

                                @if($registre->action_realisee === 'en_attente')
                                <form action="{{ route('perimes.quarantaine', $registre) }}"
                                      method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit"
                                            class="text-orange-600 hover:text-orange-900">
                                        🚫 Quarantaine
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2 2v-5m16 0h-2M4 13h2m13-8l-7 7-7-7"></path>
                                </svg>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun produit périmé trouvé</h3>
                                <p class="text-gray-500">Utilisez le bouton "Détecter Périmés" pour scanner les stocks.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($registres->hasPages())
        <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
            {{ $registres->withQueryString()->links() }}
        </div>
        @endif
    </div>

    <!-- Modal création bordereau -->
    <div x-show="showBordereauModal"
         x-cloak
         class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50"
         @click.away="showBordereauModal = false">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Créer un bordereau</h3>

                <form action="{{ route('perimes.bordereau.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="registres[]" x-bind:value="selectedItems">

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type d'opération</label>
                        <select name="type_operation" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="destruction">💀 Destruction</option>
                            <option value="retour_fournisseur">↩️ Retour fournisseur</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Motif</label>
                        <textarea name="motif" rows="3" required
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                  placeholder="Motif de l'opération..."></textarea>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button"
                                @click="showBordereauModal = false"
                                class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg">
                            Annuler
                        </button>
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                            Créer Bordereau
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function perimesManager() {
    return {
        selectedItems: [],
        selectAll: false,
        showBordereauModal: false,

        toggleSelectAll() {
            if (this.selectAll) {
                this.selectedItems = Array.from(document.querySelectorAll('input[type="checkbox"][value]')).map(cb => cb.value);
            } else {
                this.selectedItems = [];
            }
        },

        clearSelection() {
            this.selectedItems = [];
            this.selectAll = false;
        },

        async actionBatch(action) {
            if (this.selectedItems.length === 0) {
                alert('Veuillez sélectionner au moins un produit');
                return;
            }

            const observations = prompt('Observations (optionnel):');

            try {
                const response = await fetch('{{ route("perimes.actions-batch") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        action: action,
                        registres: this.selectedItems,
                        observations: observations
                    })
                });

                const result = await response.json();

                if (result.success) {
                    alert(result.message);
                    location.reload();
                } else {
                    alert('Erreur: ' + result.message);
                }
            } catch (error) {
                alert('Erreur lors de l\'opération');
            }
        }
    }
}
</script>
@endsection
