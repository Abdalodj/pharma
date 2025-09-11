<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;
use App\Models\Lot;
use App\Models\MouvementStock;
use App\Models\User;
use App\Services\VenteService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class VenteController extends Controller
{
    /**
     * Affiche la liste des ventes.
     */
    public function index(Request $request)
    {
        $query = MouvementStock::with(['lot.produit', 'user'])
            ->where('type_mouvement', 'sortie')
            ->where('reference_document', 'like', 'VENTE-%');

        // Filtres
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference_document', 'like', "%{$search}%")
                  ->orWhereHas('lot.produit', function($q2) use ($search) {
                      $q2->where('nom', 'like', "%{$search}%")
                         ->orWhere('code_produit', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('date_mouvement', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_mouvement', '<=', $request->date_fin);
        }

        if ($request->filled('montant_min')) {
            $query->where('valeur_totale', '>=', $request->montant_min);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Tri
        $sort = $request->get('sort', 'date_desc');
        switch ($sort) {
            case 'date_asc':
                $query->oldest('date_mouvement');
                break;
            case 'montant_desc':
                $query->orderBy('valeur_totale', 'desc');
                break;
            case 'montant_asc':
                $query->orderBy('valeur_totale', 'asc');
                break;
            default:
                $query->latest('date_mouvement');
        }

        $ventes = $query->paginate(20)->withQueryString();

        // Utilisateurs pour le filtre - obtenir les utilisateurs qui ont fait des ventes
        $users = User::whereIn('id', function($q) {
            $q->select('user_id')
              ->from('mouvements_stock')
              ->where('type_mouvement', 'sortie')
              ->where('reference_document', 'like', 'VENTE-%')
              ->whereNotNull('user_id');
        })->orderBy('name')->get();

        return view('ventes.index-sneat', compact('ventes', 'users'));
    }

    /**
     * Affiche l'interface de vente.
     */
    public function create()
    {
        $produits = Produit::with(['lots' => function($query) {
                $query->where('statut', 'valide')
                      ->where('quantite_actuelle', '>', 0)
                      ->orderBy('date_peremption', 'asc');
            }])
            ->actif()
            ->get()
            ->filter(function ($produit) {
                return $produit->stock_total > 0;
            })
            ->map(function ($produit) {
                return [
                    'id' => $produit->id,
                    'nom' => $produit->nom,
                    'code_produit' => $produit->code_produit,
                    'prix_vente' => $produit->prix_vente,
                    'unite_mesure' => $produit->unite_mesure ?? 'unité',
                    'stock_total' => $produit->stock_total,
                    'seuil_minimum' => $produit->seuil_minimum,
                ];
            })
            ->sortBy('nom')
            ->values();

        return view('ventes.create-sneat', compact('produits'));
    }

    /**
     * Enregistre une nouvelle vente en base de données.
     * Implémente la logique FEFO (First Expired, First Out)
     */
    public function store(Request $request)
    {
        // Détecter si c'est une requête JSON (nouvelle interface) ou formulaire (ancienne)
        if ($request->isJson() || $request->has('panier')) {
            return $this->storeJson($request);
        }

        $validated = $this->validerDonneesVente($request);

        try {
            DB::transaction(function () use ($validated) {
                $referenceVente = $this->genererReferenceVente();

                foreach ($validated['produits'] as $item) {
                    $this->traiterVenteProduit($item, $referenceVente);
                }
            });

            return redirect()->route('ventes.index')
                ->with('success', 'Vente enregistrée avec succès selon la logique FEFO.');

        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Erreur lors de la vente: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'data' => $validated
            ]);
            return back()->with('error', 'Une erreur est survenue lors de l\'enregistrement : ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Traite une vente depuis l'interface JSON (nouvelle interface caisse)
     */
    private function storeJson(Request $request)
    {
        $validated = $request->validate([
            'panier' => 'required|array|min:1',
            'panier.*.produit.id' => 'required|exists:produits,id',
            'panier.*.quantite' => 'required|integer|min:1',
            'total' => 'required|numeric|min:0',
            'remise' => 'nullable|numeric|min:0',
            'methode_paiement' => 'required|in:especes,carte,cheque,virement',
            'montant_recu' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            $referenceVente = null;
            $mouvements = [];

            DB::transaction(function () use ($validated, &$referenceVente, &$mouvements) {
                $referenceVente = $this->genererReferenceVente();

                foreach ($validated['panier'] as $item) {
                    $produit = Produit::find($item['produit']['id']);
                    $quantite = $item['quantite'];

                    // Utiliser la logique FEFO pour obtenir les lots
                    $venteService = new VenteService();
                    $lotsFefo = $venteService->getLotsFefo($produit->id, $quantite);

                    foreach ($lotsFefo as $lotInfo) {
                        $lot = Lot::find($lotInfo['lot_id']);

                        // Créer le mouvement de stock
                        $mouvement = MouvementStock::create([
                            'lot_id' => $lot->id,
                            'type_mouvement' => 'sortie',
                            'quantite' => -$lotInfo['quantite_utilisee'], // Négatif pour une sortie
                            'prix_unitaire' => $produit->prix_vente,
                            'valeur_totale' => $lotInfo['quantite_utilisee'] * $produit->prix_vente,
                            'date_mouvement' => now(),
                            'reference_document' => $referenceVente,
                            'motif' => 'Vente - ' . $validated['methode_paiement'],
                            'notes' => $validated['notes'],
                            'user_id' => Auth::id(),
                        ]);

                        // Mettre à jour le stock du lot
                        $lot->decrement('quantite_actuelle', $lotInfo['quantite_utilisee']);

                        $mouvements[] = $mouvement;
                    }
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Vente enregistrée avec succès',
                'vente' => [
                    'reference' => $referenceVente,
                    'total' => $validated['total'],
                    'methode_paiement' => $validated['methode_paiement'],
                    'items' => count($validated['panier']),
                    'mouvements' => count($mouvements),
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la vente JSON: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'data' => $validated
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'enregistrement de la vente: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Valide les données de la vente
     */
    private function validerDonneesVente(Request $request): array
    {
        return $request->validate([
            'produits' => 'required|array|min:1',
            'produits.*.id' => 'required|exists:produits,id',
            'produits.*.quantite' => 'required|integer|min:1',
        ]);
    }

    /**
     * Génère une référence unique pour la vente
     */
    private function genererReferenceVente(): string
    {
        return 'VENTE-' . now()->format('Ymd-His') . '-' . Auth::id();
    }

    /**
     * Traite la vente d'un produit selon la logique FEFO
     */
    private function traiterVenteProduit(array $item, string $referenceVente): void
    {
        $produit = $this->obtenirProduitAvecLots($item['id']);
        $quantiteDemandee = $item['quantite'];

        // Vérifications préalables
        $this->verifierStockDisponible($produit, $quantiteDemandee);

        // Application de la logique FEFO
        $lots = $this->obtenirLotsFefoValides($produit);
        $quantiteRestanteAVendre = $quantiteDemandee;

        foreach ($lots as $lot) {
            if ($quantiteRestanteAVendre <= 0) break;

            $quantiteAPrendre = min($lot->quantite_actuelle, $quantiteRestanteAVendre);

            // Mise à jour du stock du lot
            $this->mettreAJourStockLot($lot, $quantiteAPrendre);

            // Enregistrement du mouvement
            $this->enregistrerMouvementVente($lot, $quantiteAPrendre, (float) $produit->prix_vente, $referenceVente);

            $quantiteRestanteAVendre -= $quantiteAPrendre;
        }

        // Vérification finale
        if ($quantiteRestanteAVendre > 0) {
            throw ValidationException::withMessages([
                'stock' => "Stock valide insuffisant pour {$produit->nom}. Manque: {$quantiteRestanteAVendre} unités."
            ]);
        }
    }

    /**
     * Obtient un produit avec ses lots triés par FEFO
     */
    private function obtenirProduitAvecLots(int $produitId): Produit
    {
        $produit = Produit::with(['lots' => function($query) {
            $query->where('statut', 'valide')
                  ->where('quantite_actuelle', '>', 0)
                  ->where('date_peremption', '>', now()) // Exclure les lots expirés
                  ->orderBy('date_peremption', 'asc'); // FEFO: Premier périmé, premier sorti
        }])->find($produitId);

        if (!$produit) {
            throw ValidationException::withMessages([
                'produit' => 'Produit introuvable avec ID: ' . $produitId
            ]);
        }

        return $produit;
    }

    /**
     * Vérifie si le stock est suffisant pour la vente
     */
    private function verifierStockDisponible(Produit $produit, int $quantiteDemandee): void
    {
        $stockDisponible = $produit->lots->sum('quantite_actuelle');

        if ($stockDisponible < $quantiteDemandee) {
            throw ValidationException::withMessages([
                'stock' => "Stock insuffisant pour {$produit->nom}. Disponible: {$stockDisponible}, Demandé: {$quantiteDemandee}"
            ]);
        }
    }

    /**
     * Obtient les lots valides triés selon FEFO
     */
    private function obtenirLotsFefoValides(Produit $produit): \Illuminate\Database\Eloquent\Collection
    {
        return $produit->lots->filter(function($lot) {
            return $lot->quantite_actuelle > 0 &&
                   $lot->statut === 'valide' &&
                   $lot->date_peremption > now();
        });
    }

    /**
     * Met à jour le stock d'un lot
     */
    private function mettreAJourStockLot(Lot $lot, int $quantiteAPrendre): void
    {
        $nouveauStock = $lot->quantite_actuelle - $quantiteAPrendre;

        if ($nouveauStock < 0) {
            throw new \Exception("Erreur de calcul: stock négatif pour le lot {$lot->numero_lot}");
        }

        $lot->update(['quantite_actuelle' => $nouveauStock]);
    }

    /**
     * Enregistre un mouvement de vente
     */
    private function enregistrerMouvementVente(Lot $lot, int $quantite, float $prixUnitaire, string $reference): void
    {
        MouvementStock::create([
            'lot_id' => $lot->id,
            'user_id' => Auth::id(),
            'type_mouvement' => 'sortie',
            'quantite' => -$quantite, // NÉGATIF pour les sorties selon la migration
            'prix_unitaire' => $prixUnitaire,
            'reference_document' => $reference,
            'motif' => 'Vente FEFO',
            'notes' => "Vente FEFO - Lot: {$lot->numero_lot} - Exp: " . Carbon::parse($lot->date_peremption)->format('d/m/Y'),
            'date_mouvement' => now(),
        ]);
    }

    /**
     * API - Simule une vente pour vérifier la disponibilité selon FEFO
     */
    public function simuler(Request $request)
    {
        $validated = $request->validate([
            'produits' => 'required|array|min:1',
            'produits.*.id' => 'required|exists:produits,id',
            'produits.*.quantite' => 'required|integer|min:1',
        ]);

        $venteService = new VenteService();
        $simulation = $venteService->simulerVente($validated['produits']);
        $total = $venteService->calculerTotal($validated['produits']);

        return response()->json([
            'success' => true,
            'simulation' => $simulation,
            'total' => $total,
            'tous_disponibles' => collect($simulation)->every('possible')
        ]);
    }

    /**
     * API - Obtient les lots qui seront utilisés selon la logique FEFO
     */
    public function getLotsFefo(Request $request, Produit $produit)
    {
        $quantite = $request->input('quantite', 1);

        $venteService = new VenteService();
        $lotsFefo = $venteService->getLotsFefo($produit->id, $quantite);

        return response()->json([
            'success' => true,
            'produit' => [
                'id' => $produit->id,
                'nom' => $produit->nom,
                'stock_total' => $produit->stock_total
            ],
            'quantite_demandee' => $quantite,
            'lots_fefo' => $lotsFefo
        ]);
    }

    /**
     * Affiche l'interface de caisse moderne (Sneat)
     */
    public function caisse()
    {
        return view('ventes.create-sneat');
    }

    /**
     * API - Recherche de produits pour l'interface de vente
     */
    public function searchProduits(Request $request)
    {
        $query = $request->input('q', '');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $produits = Produit::with(['lots' => function($q) {
                $q->where('statut', 'valide')
                  ->where('quantite_actuelle', '>', 0);
            }])
            ->actif()
            ->where(function($q) use ($query) {
                $q->where('nom', 'like', "%{$query}%")
                  ->orWhere('code_produit', 'like', "%{$query}%");
            })
            ->get()
            ->filter(function ($produit) {
                return $produit->stock_total > 0;
            })
            ->map(function ($produit) {
                return [
                    'id' => $produit->id,
                    'nom' => $produit->nom,
                    'code_produit' => $produit->code_produit,
                    'prix_vente' => $produit->prix_vente,
                    'unite_mesure' => $produit->unite_mesure ?? 'unité',
                    'stock_total' => $produit->stock_total,
                    'seuil_minimum' => $produit->seuil_minimum,
                ];
            })
            ->take(10) // Limiter à 10 résultats
            ->values();

        return response()->json($produits);
    }

    /**
     * API - Obtient les produits les plus vendus récemment
     */
    public function getProduitsRecents()
    {
        // Obtenir les produits les plus vendus des 30 derniers jours
        $produitsRecents = MouvementStock::with(['lot.produit'])
            ->where('type_mouvement', 'sortie')
            ->where('reference_document', 'like', 'VENTE-%')
            ->where('created_at', '>=', now()->subDays(30))
            ->get()
            ->groupBy('lot.produit.id')
            ->map(function($mouvements) {
                $produit = $mouvements->first()->lot->produit;
                $quantiteVendue = $mouvements->sum('quantite');

                return [
                    'id' => $produit->id,
                    'nom' => $produit->nom,
                    'code_produit' => $produit->code_produit,
                    'prix_vente' => $produit->prix_vente,
                    'unite_mesure' => $produit->unite_mesure ?? 'unité',
                    'stock_total' => $produit->stock_total,
                    'seuil_minimum' => $produit->seuil_minimum,
                    'quantite_vendue' => $quantiteVendue,
                ];
            })
            ->filter(function($produit) {
                return $produit['stock_total'] > 0; // Seulement les produits en stock
            })
            ->sortByDesc('quantite_vendue')
            ->take(6) // Les 6 plus vendus
            ->values();

        return response()->json($produitsRecents);
    }
}
