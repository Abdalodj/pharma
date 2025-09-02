<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MouvementStock;
use App\Models\Produit;
use App\Models\Lot;
use Carbon\Carbon;

class MouvementStockController extends Controller
{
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
                    $mouvement->prix_unitaire ?? '',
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
}
