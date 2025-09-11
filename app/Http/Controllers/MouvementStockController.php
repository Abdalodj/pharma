<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MouvementStock;
use App\Models\Produit;
use App\Models\Lot;
use App\Models\Category;
use App\Models\Fournisseur;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MouvementStockController extends Controller
{
    /**
     * Vue d'ensemble du stock - État actuel des stocks par produit
     */
    public function vueEnsemble(Request $request)
    {
        // Construire la requête de base pour les lots avec stock > 0
        $query = Lot::with(['produit.category', 'fournisseur'])
            ->where('quantite_actuelle', '>', 0)
            ->whereHas('produit', function($q) {
                $q->where('actif', true);
            });

        // Filtres
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('produit', function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('code_produit', 'like', "%{$search}%");
            })->orWhere('numero_lot', 'like', "%{$search}%");
        }

        if ($request->filled('category_id')) {
            $query->whereHas('produit', function($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        if ($request->filled('fournisseur_id')) {
            $query->where('fournisseur_id', $request->fournisseur_id);
        }

        if ($request->filled('statut_stock')) {
            $statut = $request->statut_stock;
            if ($statut === 'critique') {
                $query->whereHas('produit', function($q) {
                    $q->whereRaw('lots.quantite_actuelle <= produits.seuil_minimum');
                });
            } elseif ($statut === 'normal') {
                $query->whereHas('produit', function($q) {
                    $q->whereRaw('lots.quantite_actuelle > produits.seuil_minimum');
                });
            }
        }

        if ($request->filled('expiration')) {
            $expiration = $request->expiration;
            if ($expiration === 'expire_bientot') {
                $query->where('date_peremption', '<=', now()->addDays(30));
            } elseif ($expiration === 'expire_tres_bientot') {
                $query->where('date_peremption', '<=', now()->addDays(7));
            } elseif ($expiration === 'expire') {
                $query->where('date_peremption', '<', now());
            }
        }

        // Tri
        $orderBy = $request->get('order_by', 'date_peremption');
        $orderDirection = $request->get('order_direction', 'asc');

        if ($orderBy === 'produit') {
            $query->join('produits', 'lots.produit_id', '=', 'produits.id')
                  ->orderBy('produits.nom', $orderDirection)
                  ->select('lots.*');
        } elseif ($orderBy === 'stock') {
            $query->orderBy('quantite_actuelle', $orderDirection);
        } elseif ($orderBy === 'valeur') {
            $query->orderBy('prix_achat_unitaire', $orderDirection);
        } else {
            $query->orderBy($orderBy, $orderDirection);
        }

        $lots = $query->paginate(25)->withQueryString();

        // Statistiques globales
        $statistiques = $this->calculerStatistiquesStock();

        // Données pour les filtres
        $categories = Category::actif()->orderBy('nom')->get();
        $fournisseurs = Fournisseur::actif()->orderBy('nom')->get();

        return view('mouvements.vue-ensemble', compact(
            'lots',
            'statistiques',
            'categories',
            'fournisseurs'
        ));
    }

    /**
     * Affiche l'historique de tous les mouvements de stock avec filtres avancés.
     */
    public function index(Request $request)
    {
        $query = MouvementStock::with(['lot.produit.categorie', 'lot.fournisseur', 'user']);

        // Filtres
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('lot.produit', function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('code_produit', 'like', "%{$search}%");
            })->orWhereHas('lot', function($q) use ($search) {
                $q->where('numero_lot', 'like', "%{$search}%");
            })->orWhere('reference_document', 'like', "%{$search}%");
        }

        if ($request->filled('type_mouvement')) {
            $query->where('type_mouvement', $request->type_mouvement);
        }

        if ($request->filled('produit_id')) {
            $query->whereHas('lot', function($q) use ($request) {
                $q->where('produit_id', $request->produit_id);
            });
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('date_mouvement', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_mouvement', '<=', $request->date_fin);
        }

        // Tri par défaut : plus récent en premier
        $mouvements = $query->orderBy('date_mouvement', 'desc')
                           ->orderBy('created_at', 'desc')
                           ->paginate(20)
                           ->withQueryString();

        // Statistiques pour la période filtrée
        $stats = $this->calculerStatistiques($query);

        // Données pour les filtres
        $produits = Produit::actif()->orderBy('nom')->get();
        $typesMovement = ['entree', 'sortie', 'ajustement', 'peremption', 'retour'];

        return view('mouvements.index', compact(
            'mouvements',
            'stats',
            'produits',
            'typesMovement'
        ));
    }

    /**
     * Affiche les détails d'un mouvement spécifique
     */
    public function show(MouvementStock $mouvement)
    {
        $mouvement->load(['lot.produit.categorie', 'lot.fournisseur', 'user']);

        return view('mouvements.show', compact('mouvement'));
    }

    /**
     * Affiche l'historique des mouvements d'un lot spécifique
     */
    public function parLot(Lot $lot)
    {
        $mouvements = MouvementStock::with(['user'])
            ->where('lot_id', $lot->id)
            ->orderBy('date_mouvement', 'desc')
            ->paginate(15);

        $lot->load(['produit.categorie', 'fournisseur']);

        return view('mouvements.par-lot', compact('mouvements', 'lot'));
    }

    /**
     * Affiche l'historique des mouvements d'un produit spécifique
     */
    public function parProduit(Produit $produit)
    {
        $mouvements = MouvementStock::with(['lot', 'user'])
            ->whereHas('lot', function($query) use ($produit) {
                $query->where('produit_id', $produit->id);
            })
            ->orderBy('date_mouvement', 'desc')
            ->paginate(20);

        $produit->load('categorie');

        return view('mouvements.par-produit', compact('mouvements', 'produit'));
    }

    /**
     * Export des mouvements au format CSV
     */
    public function export(Request $request)
    {
        $query = MouvementStock::with(['lot.produit', 'lot.fournisseur', 'user']);

        // Appliquer les mêmes filtres que l'index
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('lot.produit', function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('code_produit', 'like', "%{$search}%");
            })->orWhereHas('lot', function($q) use ($search) {
                $q->where('numero_lot', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type_mouvement')) {
            $query->where('type_mouvement', $request->type_mouvement);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('date_mouvement', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_mouvement', '<=', $request->date_fin);
        }

        $mouvements = $query->orderBy('date_mouvement', 'desc')->get();

        $filename = 'mouvements-stock-' . now()->format('Y-m-d-H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($mouvements) {
            $file = fopen('php://output', 'w');

            // En-têtes CSV
            fputcsv($file, [
                'Date/Heure',
                'Produit',
                'Code Produit',
                'Numéro Lot',
                'Type Mouvement',
                'Quantité',
                'Prix Unitaire',
                'Valeur Totale',
                'Référence',
                'Fournisseur',
                'Utilisateur',
                'Notes'
            ]);

            // Données
            foreach ($mouvements as $mouvement) {
                fputcsv($file, [
                    $mouvement->date_mouvement->format('d/m/Y H:i:s'),
                    $mouvement->lot->produit->nom ?? '',
                    $mouvement->lot->produit->code_produit ?? '',
                    $mouvement->lot->numero_lot ?? '',
                    ucfirst($mouvement->type_mouvement),
                    $mouvement->quantite,
                    $mouvement->prix_achat_unitaire ?? '',
                    $mouvement->valeur_totale,
                    $mouvement->reference_document ?? '',
                    $mouvement->lot->fournisseur->nom ?? '',
                    $mouvement->user->name ?? '',
                    $mouvement->notes ?? ''
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export de l'état du stock au format CSV
     */
    public function exportStockCsv(Request $request)
    {
        // Construire la même requête que dans vueEnsemble
        $query = Lot::with(['produit.category', 'fournisseur'])
            ->where('quantite_actuelle', '>', 0)
            ->whereHas('produit', function($q) {
                $q->where('actif', true);
            });

        // Appliquer les mêmes filtres
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('produit', function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('code_produit', 'like', "%{$search}%");
            })->orWhere('numero_lot', 'like', "%{$search}%");
        }

        if ($request->filled('category_id')) {
            $query->whereHas('produit', function($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        if ($request->filled('fournisseur_id')) {
            $query->where('fournisseur_id', $request->fournisseur_id);
        }

        if ($request->filled('statut_stock')) {
            $statut = $request->statut_stock;
            if ($statut === 'critique') {
                $query->whereHas('produit', function($q) {
                    $q->whereRaw('lots.quantite_actuelle <= produits.seuil_minimum');
                });
            } elseif ($statut === 'normal') {
                $query->whereHas('produit', function($q) {
                    $q->whereRaw('lots.quantite_actuelle > produits.seuil_minimum');
                });
            }
        }

        if ($request->filled('expiration')) {
            $expiration = $request->expiration;
            if ($expiration === 'expire_bientot') {
                $query->where('date_peremption', '<=', now()->addDays(30));
            } elseif ($expiration === 'expire_tres_bientot') {
                $query->where('date_peremption', '<=', now()->addDays(7));
            } elseif ($expiration === 'expire') {
                $query->where('date_peremption', '<', now());
            }
        }

        $lots = $query->orderBy('date_peremption', 'asc')->get();

        $filename = 'etat-stock-' . now()->format('Y-m-d-H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($lots) {
            $file = fopen('php://output', 'w');

            // BOM UTF-8 pour Excel
            fputs($file, "\xEF\xBB\xBF");

            // En-têtes CSV
            fputcsv($file, [
                'Produit',
                'Code Produit',
                'Catégorie',
                'Numéro Lot',
                'Fournisseur',
                'Stock Actuel',
                'Unité',
                'Seuil Minimum',
                'Prix Unitaire',
                'Valeur Totale',
                'Date Expiration',
                'Jours Avant Expiration',
                'Statut',
                'Date Création Lot'
            ], ';');

            // Données
            foreach ($lots as $lot) {
                $joursAvantExpiration = $lot->date_peremption ? now()->diffInDays($lot->date_peremption, false) : null;

                // Déterminer le statut
                $statut = 'Normal';
                if ($lot->date_peremption && $lot->date_peremption < now()) {
                    $statut = 'Expiré';
                } elseif ($lot->date_peremption && $lot->date_peremption <= now()->addDays(7)) {
                    $statut = 'Expire bientôt';
                } elseif ($lot->date_peremption && $lot->date_peremption <= now()->addDays(30)) {
                    $statut = 'À surveiller';
                } elseif ($lot->quantite_actuelle <= $lot->produit->seuil_minimum) {
                    $statut = 'Stock faible';
                }

                fputcsv($file, [
                    $lot->produit->nom ?? '',
                    $lot->produit->code_produit ?? '',
                    $lot->produit->category->nom ?? '',
                    $lot->numero_lot ?? '',
                    $lot->fournisseur->nom ?? '',
                    $lot->quantite_actuelle,
                    $lot->produit->unite_mesure ?? '',
                    $lot->produit->seuil_minimum,
                    $lot->prix_achat_unitaire ? number_format($lot->prix_achat_unitaire, 2, ',', '') : '',
                    $lot->prix_achat_unitaire ? number_format($lot->quantite_actuelle * $lot->prix_achat_unitaire, 2, ',', '') : '',
                    $lot->date_peremption ? $lot->date_peremption->format('d/m/Y') : '',
                    $joursAvantExpiration,
                    $statut,
                    $lot->created_at->format('d/m/Y H:i')
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Calcule les statistiques des mouvements pour la période
     */
    private function calculerStatistiques($query)
    {
        // Clone la query pour éviter les modifications
        $baseQuery = clone $query;

        $stats = [
            'total_mouvements' => $baseQuery->count(),
            'entrees' => (clone $baseQuery)->where('type_mouvement', 'entree')->count(),
            'sorties' => (clone $baseQuery)->where('type_mouvement', 'sortie')->count(),
            'valeur_entrees' => (clone $baseQuery)->where('type_mouvement', 'entree')->get()->sum('valeur_totale'),
            'valeur_sorties' => (clone $baseQuery)->where('type_mouvement', 'sortie')->get()->sum('valeur_totale'),
            'mouvements_aujourd_hui' => (clone $baseQuery)->whereDate('date_mouvement', today())->count(),
            'produits_distinct' => (clone $baseQuery)->join('lots', 'mouvements_stock.lot_id', '=', 'lots.id')
                                                     ->distinct('lots.produit_id')
                                                     ->count('lots.produit_id'),
        ];

        return $stats;
    }

    /**
     * Calcule les statistiques globales du stock actuel
     */
    private function calculerStatistiquesStock()
    {
        // Statistiques de base sur les lots en stock
        $totalLots = Lot::where('quantite_actuelle', '>', 0)->count();
        $totalProduits = Lot::where('quantite_actuelle', '>', 0)
            ->distinct('produit_id')
            ->count('produit_id');

        // Valeur totale du stock
        $valeurTotale = Lot::where('quantite_actuelle', '>', 0)
            ->selectRaw('SUM(quantite_actuelle * prix_achat_unitaire) as valeur_totale')
            ->value('valeur_totale') ?? 0;

        // Lots en stock critique (sous le seuil minimum)
        $stockCritique = Lot::where('quantite_actuelle', '>', 0)
            ->whereHas('produit', function($q) {
                $q->whereRaw('lots.quantite_actuelle <= produits.seuil_minimum');
            })->count();

        // Lots expirant bientôt (dans les 30 jours)
        $expirationProche = Lot::where('quantite_actuelle', '>', 0)
            ->where('date_peremption', '<=', now()->addDays(30))
            ->where('date_peremption', '>=', now())
            ->count();

        // Lots expirés
        $expires = Lot::where('quantite_actuelle', '>', 0)
            ->where('date_peremption', '<', now())
            ->count();

        // Répartition par catégorie
        $repartitionCategories = Lot::where('quantite_actuelle', '>', 0)
            ->join('produits', 'lots.produit_id', '=', 'produits.id')
            ->join('categories', 'produits.category_id', '=', 'categories.id')
            ->selectRaw('categories.nom as categorie, COUNT(*) as nombre_lots, SUM(quantite_actuelle) as stock_total')
            ->groupBy('categories.id', 'categories.nom')
            ->orderByDesc('stock_total')
            ->get();

        // Mouvements récents (7 derniers jours)
        $mouvementsRecents = MouvementStock::where('date_mouvement', '>=', now()->subDays(7))
            ->count();

        return [
            'total_lots' => $totalLots,
            'total_produits' => $totalProduits,
            'valeur_totale' => $valeurTotale,
            'stock_critique' => $stockCritique,
            'expiration_proche' => $expirationProche,
            'expires' => $expires,
            'repartition_categories' => $repartitionCategories,
            'mouvements_recents' => $mouvementsRecents,
        ];
    }
}
