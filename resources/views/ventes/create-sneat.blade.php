@extends('layouts.sneat')

@section('title', 'Interface de Vente - Caisse')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y" x-data="venteSneat()">
        <!-- Header de la caisse -->
        <div class="row">
            <div class="col-12 mb-4">
                <div class="card bg-primary">
                    <div class="card-body text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="card-title text-white mb-1">💰 Interface de Caisse</h4>
                                <p class="mb-0">Vente rapide avec gestion FEFO automatique</p>
                            </div>
                            <div class="text-end">
                                <div class="d-flex gap-2">
                                    <span class="badge bg-white text-primary fs-6" x-text="'Vendeur: ' + vendeur"></span>
                                    <span class="badge bg-white text-primary fs-6" x-text="dateNow"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Colonne gauche - Recherche et produits -->
            <div class="col-lg-8 col-12 mb-4">
                <!-- Recherche de produits -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bx bx-search me-2"></i>Recherche de Produits
                        </h5>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary btn-sm" @click="clearSearch()">
                                <i class="bx bx-x me-1"></i>Effacer
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm" @click="focusSearch()">
                                <i class="bx bx-barcode me-1"></i>Scanner
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="input-group input-group-lg">
                            <span class="input-group-text">
                                <i class="bx bx-search-alt"></i>
                            </span>
                            <input type="text"
                                   class="form-control"
                                   placeholder="Nom du produit, code, code-barres..."
                                   x-model="searchTerm"
                                   @input.debounce.300ms="searchProduits"
                                   @keydown.enter.prevent="ajouterPremierProduit"
                                   x-ref="searchInput"
                                   autocomplete="off">
                            <button class="btn btn-primary" type="button" @click="searchProduits">
                                <i class="bx bx-search"></i>
                            </button>
                        </div>

                        <!-- Résultats de recherche -->
                        <div class="mt-3" x-show="produits.length > 0" x-transition>
                            <div class="row">
                                <template x-for="produit in produits.slice(0, 6)" :key="produit.id">
                                    <div class="col-lg-6 col-12 mb-3">
                                        <div class="card h-100 cursor-pointer product-card" @click="ajouterProduit(produit)">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <div class="flex-grow-1">
                                                        <h6 class="card-title mb-1" x-text="produit.nom"></h6>
                                                        <p class="text-muted small mb-2">
                                                            <span x-text="produit.code_produit"></span>
                                                            <span class="badge bg-label-info ms-2" x-text="produit.unite_mesure"></span>
                                                        </p>
                                                    </div>
                                                    <div class="text-end">
                                                        <span class="h5 text-primary mb-0" x-text="produit.prix_vente + ' €'"></span>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <span class="badge" :class="produit.stock_total > produit.seuil_minimum ? 'bg-label-success' : 'bg-label-warning'">
                                                            Stock: <span x-text="produit.stock_total"></span>
                                                        </span>
                                                    </div>
                                                    <button class="btn btn-primary btn-sm">
                                                        <i class="bx bx-plus"></i> Ajouter
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Message si aucun résultat -->
                        <div x-show="produits.length === 0 && searchTerm.length > 2" x-transition class="text-center py-4">
                            <i class="bx bx-search text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-2">Aucun produit trouvé pour "<span x-text="searchTerm"></span>"</p>
                        </div>
                    </div>
                </div>

                <!-- Historique rapide -->
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="bx bx-history me-2"></i>Produits récents
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <template x-for="produit in produitsRecents" :key="'recent-' + produit.id">
                                <div class="col-md-4 col-6 mb-2">
                                    <button type="button" class="btn btn-outline-secondary btn-sm w-100" @click="ajouterProduit(produit)">
                                        <i class="bx bx-plus me-1"></i>
                                        <span x-text="produit.nom.length > 15 ? produit.nom.substring(0, 15) + '...' : produit.nom"></span>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Colonne droite - Panier et paiement -->
            <div class="col-lg-4 col-12">
                <!-- Panier -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bx bx-cart me-2"></i>Panier
                            <span class="badge bg-primary" x-text="panier.length" x-show="panier.length > 0"></span>
                        </h5>
                        <button type="button" class="btn btn-outline-danger btn-sm" @click="viderPanier()" x-show="panier.length > 0">
                            <i class="bx bx-trash me-1"></i>Vider
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <!-- Articles du panier -->
                        <template x-if="panier.length === 0">
                            <div class="text-center py-5">
                                <i class="bx bx-cart text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">Panier vide</p>
                                <p class="text-muted small">Recherchez un produit pour commencer</p>
                            </div>
                        </template>

                        <div class="list-group list-group-flush" x-show="panier.length > 0">
                            <template x-for="(item, index) in panier" :key="item.produit.id">
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1" x-text="item.produit.nom"></h6>
                                            <p class="mb-1 text-muted small">
                                                <span x-text="item.produit.code_produit"></span> •
                                                <span x-text="item.produit.prix_vente + ' €/u'"></span>
                                            </p>
                                            <small class="text-success">FEFO: Lot <span x-text="item.lot.numero_lot"></span></small>
                                        </div>
                                        <button type="button" class="btn btn-outline-danger btn-sm" @click="retirerProduit(index)">
                                            <i class="bx bx-x"></i>
                                        </button>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-outline-secondary btn-sm" @click="diminuerQuantite(index)">
                                                <i class="bx bx-minus"></i>
                                            </button>
                                            <input type="number" class="form-control form-control-sm text-center"
                                                   style="width: 80px;"
                                                   x-model="item.quantite"
                                                   @change="updateTotal()"
                                                   min="1"
                                                   :max="item.produit.stock_total">
                                            <button type="button" class="btn btn-outline-secondary btn-sm" @click="augmenterQuantite(index)">
                                                <i class="bx bx-plus"></i>
                                            </button>
                                        </div>
                                        <div class="text-end">
                                            <span class="fw-bold" x-text="(item.quantite * item.produit.prix_vente).toFixed(2) + ' €'"></span>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Résumé de la vente -->
                <div class="card mb-4" x-show="panier.length > 0" x-transition>
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="bx bx-calculator me-2"></i>Résumé
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Sous-total</span>
                            <span x-text="sousTotal.toFixed(2) + ' €'"></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Remise</span>
                            <div class="input-group input-group-sm" style="width: 100px;">
                                <input type="number" class="form-control" x-model="remise" @input="updateTotal()" min="0" :max="sousTotal">
                                <span class="input-group-text">€</span>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold">Total</span>
                            <span class="fw-bold h5 text-primary" x-text="total.toFixed(2) + ' €'"></span>
                        </div>
                    </div>
                </div>

                <!-- Actions de vente -->
                <div class="card" x-show="panier.length > 0" x-transition>
                    <div class="card-body">
                        <form @submit.prevent="processerVente()">
                            @csrf

                            <!-- Méthode de paiement -->
                            <div class="mb-3">
                                <label class="form-label">Méthode de paiement</label>
                                <select class="form-select" x-model="methodePaiement">
                                    <option value="especes">Espèces</option>
                                    <option value="carte">Carte bancaire</option>
                                    <option value="cheque">Chèque</option>
                                    <option value="virement">Virement</option>
                                </select>
                            </div>

                            <!-- Montant reçu (si espèces) -->
                            <div class="mb-3" x-show="methodePaiement === 'especes'">
                                <label class="form-label">Montant reçu</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" x-model="montantRecu" @input="calculerRendu()" step="0.01" min="0">
                                    <span class="input-group-text">€</span>
                                </div>
                                <div class="mt-2" x-show="rendu >= 0">
                                    <span class="badge bg-success">Rendu: <span x-text="rendu.toFixed(2) + ' €'"></span></span>
                                </div>
                                <div class="mt-2" x-show="rendu < 0">
                                    <span class="badge bg-danger">Manque: <span x-text="Math.abs(rendu).toFixed(2) + ' €'"></span></span>
                                </div>
                            </div>

                            <!-- Notes -->
                            <div class="mb-3">
                                <label class="form-label">Notes (optionnel)</label>
                                <textarea class="form-control" x-model="notes" rows="2" placeholder="Notes sur la vente..."></textarea>
                            </div>

                            <!-- Boutons d'action -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success btn-lg" :disabled="!peutValider()">
                                    <i class="bx bx-check me-2"></i>Valider la vente
                                </button>
                                <div class="row">
                                    <div class="col-6">
                                        <button type="button" class="btn btn-outline-secondary w-100" @click="simulerVente()">
                                            <i class="bx bx-calculator me-1"></i>Simuler
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <button type="button" class="btn btn-outline-info w-100" @click="imprimerTicket()">
                                            <i class="bx bx-printer me-1"></i>Aperçu
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal de confirmation -->
        <div class="modal fade" id="confirmationModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="bx bx-check-circle text-success me-2"></i>Vente confirmée
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="text-center">
                            <i class="bx bx-check-circle text-success" style="font-size: 4rem;"></i>
                            <h4 class="mt-3">Vente enregistrée !</h4>
                            <p class="text-muted">Référence: <span x-text="derniereVente.reference"></span></p>
                            <p class="text-muted">Total: <span x-text="derniereVente.total + ' €'"></span></p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                        <button type="button" class="btn btn-primary" @click="imprimerTicket()">
                            <i class="bx bx-printer me-1"></i>Imprimer ticket
                        </button>
                        <button type="button" class="btn btn-success" @click="nouvelleVente()">
                            <i class="bx bx-plus me-1"></i>Nouvelle vente
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function venteSneat() {
            return {
                // Données de base
                vendeur: '{{ Auth::user()->name }}',
                dateNow: new Date().toLocaleDateString('fr-FR'),

                // Recherche
                searchTerm: '',
                produits: [],
                produitsRecents: [],

                // Panier
                panier: [],
                sousTotal: 0,
                remise: 0,
                total: 0,

                // Paiement
                methodePaiement: 'especes',
                montantRecu: 0,
                rendu: 0,
                notes: '',

                // État
                isLoading: false,
                derniereVente: {},

                init() {
                    this.chargerProduitsRecents();
                    this.focusSearch();
                },

                // Recherche de produits
                async searchProduits() {
                    if (this.searchTerm.length < 2) {
                        this.produits = [];
                        return;
                    }

                    try {
                        const response = await fetch(`/api/produits/search?q=${encodeURIComponent(this.searchTerm)}`);
                        const data = await response.json();
                        this.produits = data.filter(p => p.stock_total > 0);
                    } catch (error) {
                        console.error('Erreur recherche:', error);
                        this.produits = [];
                    }
                },

                // Gestion du panier
                async ajouterProduit(produit) {
                    // Vérifier si le produit est déjà dans le panier
                    const index = this.panier.findIndex(item => item.produit.id === produit.id);

                    if (index !== -1) {
                        // Augmenter la quantité si possible
                        if (this.panier[index].quantite < produit.stock_total) {
                            this.panier[index].quantite++;
                        }
                    } else {
                        // Récupérer le lot FEFO
                        try {
                            const response = await fetch(`/api/produits/${produit.id}/lots-fefo`);
                            const lot = await response.json();

                            this.panier.push({
                                produit: produit,
                                lot: lot,
                                quantite: 1
                            });
                        } catch (error) {
                            console.error('Erreur récupération lot FEFO:', error);
                        }
                    }

                    this.updateTotal();
                    this.clearSearch();
                },

                ajouterPremierProduit() {
                    if (this.produits.length > 0) {
                        this.ajouterProduit(this.produits[0]);
                    }
                },

                retirerProduit(index) {
                    this.panier.splice(index, 1);
                    this.updateTotal();
                },

                augmenterQuantite(index) {
                    if (this.panier[index].quantite < this.panier[index].produit.stock_total) {
                        this.panier[index].quantite++;
                        this.updateTotal();
                    }
                },

                diminuerQuantite(index) {
                    if (this.panier[index].quantite > 1) {
                        this.panier[index].quantite--;
                        this.updateTotal();
                    }
                },

                viderPanier() {
                    this.panier = [];
                    this.updateTotal();
                },

                // Calculs
                updateTotal() {
                    this.sousTotal = this.panier.reduce((total, item) => {
                        return total + (item.quantite * item.produit.prix_vente);
                    }, 0);

                    this.total = Math.max(0, this.sousTotal - this.remise);
                    this.calculerRendu();
                },

                calculerRendu() {
                    if (this.methodePaiement === 'especes') {
                        this.rendu = this.montantRecu - this.total;
                    } else {
                        this.rendu = 0;
                    }
                },

                // Validation
                peutValider() {
                    if (this.panier.length === 0) return false;
                    if (this.total <= 0) return false;
                    if (this.methodePaiement === 'especes' && this.montantRecu < this.total) return false;
                    return true;
                },

                // Actions
                async processerVente() {
                    if (!this.peutValider()) return;

                    this.isLoading = true;

                    try {
                        const response = await fetch('{{ route("ventes.store") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                panier: this.panier,
                                total: this.total,
                                remise: this.remise,
                                methode_paiement: this.methodePaiement,
                                montant_recu: this.montantRecu,
                                notes: this.notes
                            })
                        });

                        const result = await response.json();

                        if (response.ok) {
                            this.derniereVente = result.vente;
                            new bootstrap.Modal(document.getElementById('confirmationModal')).show();
                        } else {
                            alert('Erreur lors de la vente: ' + result.message);
                        }
                    } catch (error) {
                        console.error('Erreur:', error);
                        alert('Erreur lors de la vente');
                    } finally {
                        this.isLoading = false;
                    }
                },

                async simulerVente() {
                    try {
                        const response = await fetch('{{ route("ventes.simuler") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                panier: this.panier
                            })
                        });

                        const result = await response.json();
                        alert(`Simulation:\n${result.message}`);
                    } catch (error) {
                        console.error('Erreur simulation:', error);
                    }
                },

                nouvelleVente() {
                    this.panier = [];
                    this.remise = 0;
                    this.montantRecu = 0;
                    this.notes = '';
                    this.updateTotal();
                    this.focusSearch();
                    new bootstrap.Modal(document.getElementById('confirmationModal')).hide();
                },

                // Utilitaires
                clearSearch() {
                    this.searchTerm = '';
                    this.produits = [];
                },

                focusSearch() {
                    this.$nextTick(() => {
                        this.$refs.searchInput.focus();
                    });
                },

                async chargerProduitsRecents() {
                    // Charger les produits les plus vendus récemment
                    try {
                        const response = await fetch('/api/produits/recents');
                        if (response.ok) {
                            this.produitsRecents = await response.json();
                        }
                    } catch (error) {
                        console.error('Erreur chargement produits récents:', error);
                    }
                },

                imprimerTicket() {
                    // Logique d'impression
                    window.print();
                }
            }
        }
    </script>
    @endpush

    @push('styles')
    <style>
        .product-card {
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .product-card:hover {
            border-color: var(--bs-primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .cursor-pointer {
            cursor: pointer;
        }

        .list-group-item {
            border-left: none;
            border-right: none;
        }

        .list-group-item:first-child {
            border-top: none;
        }

        .list-group-item:last-child {
            border-bottom: none;
        }

        .input-group-lg .form-control {
            font-size: 1.1rem;
        }

        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
    @endpush
@endsection
