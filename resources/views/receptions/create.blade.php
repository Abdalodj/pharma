@extends('layouts.app')

@section('title', 'Nouvelle Réception')

@section('header')
<div class="bg-gradient-to-r from-green-600 to-green-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold">Nouvelle Réception</h1>
                    <p class="mt-2 text-green-100">Enregistrement d'une livraison de produits</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('receptions.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-green-700 hover:bg-green-800 rounded-lg font-medium transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                        Historique
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="max-w-6xl mx-auto" x-data="receptionForm()">
    <!-- Messages d'erreur -->
    @if($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
            <div class="flex">
                <svg class="w-5 h-5 text-red-400 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                <div>
                    <h3 class="text-sm font-medium text-red-800">Erreurs de validation :</h3>
                    <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form action="{{ route('receptions.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Informations générales -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Informations de la livraison</h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Fournisseur -->
                    <div>
                        <label for="fournisseur_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Fournisseur <span class="text-red-500">*</span>
                        </label>
                        <select id="fournisseur_id" name="fournisseur_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                required>
                            <option value="">Sélectionner un fournisseur</option>
                            @foreach($fournisseurs as $fournisseur)
                                <option value="{{ $fournisseur->id }}" {{ old('fournisseur_id') == $fournisseur->id ? 'selected' : '' }}>
                                    {{ $fournisseur->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('fournisseur_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Date de réception -->
                    <div>
                        <label for="date_reception" class="block text-sm font-medium text-gray-700 mb-2">
                            Date de réception <span class="text-red-500">*</span>
                        </label>
                        <input type="date" id="date_reception" name="date_reception"
                               x-model="dateReception"
                               value="{{ old('date_reception', now()->format('Y-m-d')) }}"
                               max="{{ now()->format('Y-m-d') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                               required>
                        @error('date_reception')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Référence livraison -->
                    <div>
                        <label for="reference_livraison" class="block text-sm font-medium text-gray-700 mb-2">
                            Référence livraison
                        </label>
                        <input type="text" id="reference_livraison" name="reference_livraison"
                               value="{{ old('reference_livraison') }}"
                               placeholder="BL-2024-001"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                        @error('reference_livraison')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div>
                        <label for="notes_reception" class="block text-sm font-medium text-gray-700 mb-2">
                            Notes
                        </label>
                        <textarea id="notes_reception" name="notes_reception" rows="3"
                                  placeholder="Commentaires sur la livraison..."
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">{{ old('notes_reception') }}</textarea>
                        @error('notes_reception')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Lots à recevoir -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">Lots à recevoir</h2>
                    <button type="button" @click="ajouterLot()"
                            class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Ajouter un lot
                    </button>
                </div>
            </div>

            <div class="p-6">
                <template x-if="lots.length === 0">
                    <div class="text-center py-8 text-gray-500">
                        <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m13-8V4a1 1 0 00-1-1H7a1 1 0 00-1 1v1m8 0V4.5"></path>
                        </svg>
                        <p>Aucun lot ajouté. Cliquez sur "Ajouter un lot" pour commencer.</p>
                    </div>
                </template>

                <div class="space-y-4">
                    <template x-for="(lot, index) in lots" :key="index">
                        <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-md font-medium text-gray-800" x-text="`Lot ${index + 1}`"></h3>
                                <button type="button" @click="supprimerLot(index)"
                                        class="text-red-600 hover:text-red-800 p-1">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                <!-- Produit -->
                                <div class="lg:col-span-1">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Produit <span class="text-red-500">*</span>
                                    </label>
                                    <select x-model="lot.produit_id"
                                            @change="chargerInfosProduit(index, lot.produit_id)"
                                            :name="`lots[${index}][produit_id]`"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                            required>
                                        <option value="">Sélectionner un produit</option>
                                        @foreach($produits as $produit)
                                            <option value="{{ $produit->id }}">{{ $produit->nom }} ({{ $produit->code_produit }})</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Numéro de lot -->
                                <div class="flex space-x-2">
                                    <div class="flex-1">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">
                                            N° Lot <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text"
                                               x-model="lot.numero_lot"
                                               :name="`lots[${index}][numero_lot]`"
                                               placeholder="Saisir le numéro"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                               required>
                                    </div>
                                    <div class="flex items-end">
                                        <button type="button"
                                                @click="genererNumeroLot(index)"
                                                :disabled="!lot.produit_id"
                                                class="px-3 py-2 bg-blue-600 hover:bg-blue-700 disabled:bg-gray-400 text-white rounded-lg transition-colors"
                                                title="Générer automatiquement">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <!-- Date de péremption -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Date péremption <span class="text-red-500">*</span>
                                    </label>
                                    <input type="date"
                                           x-model="lot.date_peremption"
                                           :name="`lots[${index}][date_peremption]`"
                                           :min="new Date().toISOString().split('T')[0]"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                           required>
                                </div>

                                <!-- Quantité -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Quantité <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number"
                                           x-model="lot.quantite_recue"
                                           :name="`lots[${index}][quantite_recue]`"
                                           min="1"
                                           step="1"
                                           placeholder="0"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                           required>
                                </div>

                                <!-- Prix d'achat -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Prix unitaire (€) <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number"
                                           x-model="lot.prix_achat_unitaire"
                                           :name="`lots[${index}][prix_achat_unitaire]`"
                                           min="0"
                                           step="0.01"
                                           placeholder="0.00"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                           required>
                                </div>

                                <!-- Valeur totale -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Valeur totale</label>
                                    <div class="px-3 py-2 bg-gray-100 border border-gray-300 rounded-lg text-gray-700 font-medium"
                                         x-text="calculerValeurTotale(lot)">
                                        0.00 €
                                    </div>
                                </div>
                            </div>

                            <!-- Informations produit -->
                            <template x-if="lot.infos_produit">
                                <div class="mt-3 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
                                        <div>
                                            <span class="font-medium">Stock actuel:</span>
                                            <span x-text="lot.infos_produit.stock_actuel" class="ml-1"></span>
                                        </div>
                                        <div>
                                            <span class="font-medium">Seuil min:</span>
                                            <span x-text="lot.infos_produit.seuil_minimum" class="ml-1"></span>
                                        </div>
                                        <div>
                                            <span class="font-medium">Unité:</span>
                                            <span x-text="lot.infos_produit.unite_mesure" class="ml-1"></span>
                                        </div>
                                        <div>
                                            <span class="font-medium">Dernier PA:</span>
                                            <span x-text="lot.infos_produit.prix_achat + ' €'" class="ml-1"></span>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>

                <!-- Résumé -->
                <template x-if="lots.length > 0">
                    <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-green-800">
                                <span class="font-medium" x-text="lots.length"></span> lot(s) à recevoir
                            </div>
                            <div class="text-lg font-semibold text-green-800">
                                Total: <span x-text="calculerTotalGeneral()"></span> €
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between bg-white rounded-lg shadow-md p-6">
            <a href="{{ route('receptions.index') }}"
               class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 font-medium transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                Annuler
            </a>

            <button type="submit"
                    :disabled="lots.length === 0"
                    class="inline-flex items-center px-8 py-3 bg-green-600 hover:bg-green-700 disabled:bg-gray-400 text-white rounded-lg font-medium transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Enregistrer la réception
            </button>
        </div>
    </form>
</div>

<script>
function receptionForm() {
    return {
        dateReception: @json(old('date_reception', now()->format('Y-m-d'))),
        lots: @json(old('lots', [])),

        ajouterLot() {
            this.lots.push({
                produit_id: '',
                numero_lot: '',
                date_peremption: '',
                quantite_recue: '',
                prix_achat_unitaire: '',
                infos_produit: null
            });
        },

        supprimerLot(index) {
            if (confirm('Êtes-vous sûr de vouloir supprimer ce lot ?')) {
                this.lots.splice(index, 1);
            }
        },

        async chargerInfosProduit(index, produitId) {
            if (!produitId) {
                this.lots[index].infos_produit = null;
                return;
            }

            try {
                const response = await fetch(`/api/produits/${produitId}/info`);
                const data = await response.json();

                if (data.success) {
                    this.lots[index].infos_produit = data.produit;
                    // Pré-remplir le prix d'achat si disponible
                    if (!this.lots[index].prix_achat_unitaire && data.produit.prix_achat) {
                        this.lots[index].prix_achat_unitaire = data.produit.prix_achat;
                    }
                }
            } catch (error) {
                console.error('Erreur lors du chargement des infos produit:', error);
            }
        },

        async genererNumeroLot(index) {
            const lot = this.lots[index];
            if (!lot.produit_id) return;

            try {
                const response = await fetch('/api/receptions/generer-numero-lot', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        produit_id: lot.produit_id,
                        date_reception: this.dateReception
                    })
                });

                const data = await response.json();
                if (data.success) {
                    this.lots[index].numero_lot = data.numero_lot;
                }
            } catch (error) {
                console.error('Erreur lors de la génération du numéro de lot:', error);
            }
        },

        calculerValeurTotale(lot) {
            const quantite = parseFloat(lot.quantite_recue) || 0;
            const prix = parseFloat(lot.prix_achat_unitaire) || 0;
            return (quantite * prix).toFixed(2) + ' €';
        },

        calculerTotalGeneral() {
            return this.lots.reduce((total, lot) => {
                const quantite = parseFloat(lot.quantite_recue) || 0;
                const prix = parseFloat(lot.prix_achat_unitaire) || 0;
                return total + (quantite * prix);
            }, 0).toFixed(2);
        },

        init() {
            // Ajouter un lot par défaut si aucun n'existe
            if (this.lots.length === 0) {
                this.ajouterLot();
            }
        }
    }
}
</script>
@endsection
