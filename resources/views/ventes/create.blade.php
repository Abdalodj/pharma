<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nouvelle Vente
        </h2>
    </x-slot>

    <div class="py-12" x-data="vente()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('ventes.store') }}">
                        @csrf

                        <!-- Section de recherche de produits -->
                        <div class="mb-6">
                            <x-input-label for="search" :value="__('Rechercher un produit')" />
                            <x-text-input id="search" class="block mt-1 w-full" type="text" x-model="searchTerm" @input.debounce.300ms="searchProduits" placeholder="Nom ou code du produit..." />

                            <!-- Résultats de recherche -->
                            <div class="mt-2 bg-gray-50 rounded-md shadow-inner max-h-48 overflow-y-auto">
                                <template x-if="produits.length > 0">
                                    <ul>
                                        <template x-for="produit in produits" :key="produit.id">
                                            <li class="px-4 py-2 border-b hover:bg-gray-100 cursor-pointer flex justify-between items-center" @click="ajouterProduit(produit)">
                                                <div>
                                                    <span class="font-medium" x-text="produit.nom"></span>
                                                    <div class="text-sm text-gray-500">
                                                        <span x-text="produit.code_produit"></span> •
                                                        <span x-text="produit.prix_vente + ' €'"></span>
                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <span class="text-sm font-medium" x-text="'Stock: ' + produit.stock_total"></span>
                                                    <div class="text-xs text-gray-500" x-text="produit.unite_mesure"></div>
                                                </div>
                                            </li>
                                        </template>
                                    </ul>
                                </template>
                                <template x-if="produits.length === 0 && searchTerm.length > 2">
                                    <p class="p-4 text-sm text-gray-500">Aucun produit trouvé.</p>
                                </template>
                            </div>
                        </div>

                        <!-- Panier de vente -->
                        <h3 class="text-lg font-semibold border-b pb-2 mb-4">Produits à vendre</h3>
                        <div class="space-y-4">
                            <template x-if="panier.length === 0">
                                <p class="text-center text-gray-500 py-8">Le panier est vide.</p>
                            </template>

                            <template x-for="(item, index) in panier" :key="item.id">
                                <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg border">
                                    <input type="hidden" :name="'produits[' + index + '][id]'" :value="item.id">
                                    <div class="flex-grow">
                                        <p class="font-semibold" x-text="item.nom"></p>
                                        <p class="text-sm text-gray-600">
                                            <span x-text="'Stock: ' + item.stock_total + ' ' + item.unite_mesure"></span>
                                            <span class="text-green-600 font-medium ml-2" x-text="item.prix_vente + ' € / ' + item.unite_mesure"></span>
                                        </p>
                                        <div x-show="item.lots_info && item.lots_info.length > 0" class="text-xs text-blue-600 mt-1">
                                            <span x-text="'FEFO: ' + item.lots_info.length + ' lot(s) utilisé(s)'"></span>
                                            <template x-if="item.lots_info.length > 0">
                                                <span x-text="', expire le ' + item.lots_info[0].peremption"></span>
                                            </template>
                                        </div>
                                    </div>
                                    <div class="w-32">
                                        <x-input-label for="quantite" value="Quantité" />
                                        <x-text-input type="number" class="w-full mt-1"
                                                    x-bind:name="'produits[' + index + '][quantite]'"
                                                    x-model.number="item.quantite"
                                                    @input="verifierStock(item, index)"
                                                    min="1"
                                                    x-bind:max="item.stock_total"
                                                    required />
                                        <div x-show="item.alerte_stock" x-transition class="text-xs text-red-500 mt-1" x-text="item.message_alerte"></div>
                                    </div>
                                    <div class="w-32 text-right">
                                        <div class="text-sm text-gray-500">Total</div>
                                        <div class="font-semibold text-lg text-green-600" x-text="(item.quantite * item.prix_vente).toFixed(2) + ' €'"></div>
                                    </div>
                                    <button type="button" @click="retirerProduit(index)" class="text-red-500 hover:text-red-700 p-2 rounded-md hover:bg-red-50">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </template>
                        </div>

                        <!-- Résumé du panier -->
                        <div x-show="panier.length > 0" class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                            <div class="flex justify-between items-center mb-3">
                                <div>
                                    <h4 class="font-semibold text-blue-900">Résumé de la vente</h4>
                                    <p class="text-sm text-blue-700" x-text="panier.length + ' produit(s) - ' + panier.reduce((sum, item) => sum + item.quantite, 0) + ' unité(s) au total'"></p>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-bold text-blue-900" x-text="panier.reduce((sum, item) => sum + (item.quantite * item.prix_vente), 0).toFixed(2) + ' €'"></div>
                                    <div class="text-sm text-blue-700">Total à encaisser</div>
                                </div>
                            </div>

                            <!-- Informations FEFO -->
                            <div class="border-t border-blue-200 pt-3">
                                <div class="flex items-center text-sm text-blue-800">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span class="font-medium">Logique FEFO appliquée :</span>
                                    <span class="ml-1">Les lots les plus proches de l'expiration seront vendus en premier</span>
                                </div>
                            </div>
                        </div>

                        <!-- Bouton de soumission -->
                        <div class="flex items-center justify-between mt-8">
                            <a href="{{ route('ventes.index') }}" class="text-gray-600 hover:text-gray-800 font-medium">
                                ← Retour à l'historique
                            </a>
                            <div class="flex items-center space-x-4">
                                <!-- Indicateur de chargement -->
                                <div x-show="loading" class="flex items-center text-blue-600">
                                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Vérification FEFO...
                                </div>

                                <x-primary-button x-bind:disabled="panier.length === 0 || loading" class="px-8 py-3">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    <span x-show="!loading">Enregistrer la Vente</span>
                                    <span x-show="loading">Traitement...</span>
                                </x-primary-button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function vente() {
            return {
                searchTerm: '',
                produits: [],
                panier: [],
                allProduits: @json($produits),
                loading: false,

                searchProduits() {
                    if (this.searchTerm.length < 2) {
                        this.produits = [];
                        return;
                    }
                    this.produits = this.allProduits.filter(p =>
                        p.nom.toLowerCase().includes(this.searchTerm.toLowerCase()) ||
                        p.code_produit.toLowerCase().includes(this.searchTerm.toLowerCase())
                    ).slice(0, 10);
                },

                ajouterProduit(produit) {
                    const existant = this.panier.find(p => p.id === produit.id);
                    if (existant) {
                        if (existant.quantite < existant.stock_total) {
                            existant.quantite++;
                            this.verifierStock(existant, this.panier.indexOf(existant));
                        }
                    } else {
                        const nouveauItem = {
                            ...produit,
                            quantite: 1,
                            alerte_stock: false,
                            message_alerte: '',
                            lots_info: []
                        };
                        this.panier.push(nouveauItem);
                        this.verifierStock(nouveauItem, this.panier.length - 1);
                    }
                    this.searchTerm = '';
                    this.produits = [];
                },

                async verifierStock(item, index) {
                    if (item.quantite > item.stock_total) {
                        item.alerte_stock = true;
                        item.message_alerte = `Stock insuffisant (max: ${item.stock_total})`;
                        item.quantite = item.stock_total;
                        return;
                    }

                    item.alerte_stock = false;
                    item.message_alerte = '';

                    // Récupérer les informations FEFO
                    try {
                        const response = await fetch(`/api/produits/${item.id}/lots-fefo?quantite=${item.quantite}`, {
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                                'Accept': 'application/json',
                            }
                        });

                        if (response.ok) {
                            const data = await response.json();
                            if (data.success && data.lots_fefo) {
                                item.lots_info = data.lots_fefo.lots || [];

                                if (!data.lots_fefo.stock_suffisant) {
                                    item.alerte_stock = true;
                                    item.message_alerte = `Stock valide insuffisant (${data.lots_fefo.quantite_possible} disponible)`;
                                }
                            }
                        }
                    } catch (error) {
                        console.log('Erreur lors de la vérification FEFO:', error);
                    }
                },

                retirerProduit(index) {
                    this.panier.splice(index, 1);
                },

                async simulerVente() {
                    if (this.panier.length === 0) return;

                    this.loading = true;
                    try {
                        const response = await fetch('/api/ventes/simuler', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({
                                produits: this.panier.map(item => ({
                                    id: item.id,
                                    quantite: item.quantite
                                }))
                            })
                        });

                        if (response.ok) {
                            const data = await response.json();
                            console.log('Simulation:', data);
                            // Ici, vous pourriez afficher plus d'informations sur la simulation
                        }
                    } catch (error) {
                        console.error('Erreur lors de la simulation:', error);
                    } finally {
                        this.loading = false;
                    }
                }
            }
        }

        // Simulation automatique quand le panier change
        document.addEventListener('alpine:init', () => {
            Alpine.effect(() => {
                const panier = Alpine.store('vente')?.panier;
                if (panier && panier.length > 0) {
                    // Déclencher la simulation automatiquement
                    setTimeout(() => {
                        const component = Alpine.$data(document.querySelector('[x-data]'));
                        if (component && component.simulerVente) {
                            component.simulerVente();
                        }
                    }, 500);
                }
            });
        });
    </script>

    <!-- Meta CSRF Token pour les requêtes AJAX -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
</x-app-layout>
