<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;
use App\Models\Category;

class ProduitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Produit::with(['category', 'lots']);

        // Filtres de recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('code_produit', 'like', "%{$search}%")
                  ->orWhere('dci', 'like', "%{$search}%")
                  ->orWhere('forme', 'like', "%{$search}%");
            });
        }

        // Filtre par statut
        if ($request->filled('statut')) {
            if ($request->statut === 'actif') {
                $query->where('actif', true);
            } elseif ($request->statut === 'inactif') {
                $query->where('actif', false);
            }
        }

        // Filtre par catégorie
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Tri par défaut
        $query->orderBy('nom', 'asc');

        $produits = $query->get();

        // Filtre par stock après la récupération car stock_total est un accesseur
        if ($request->filled('stock')) {
            if ($request->stock === 'bas') {
                $produits = $produits->filter(function($p) {
                    return $p->stock_total <= $p->seuil_minimum;
                });
            } elseif ($request->stock === 'normal') {
                $produits = $produits->filter(function($p) {
                    return $p->stock_total > $p->seuil_minimum;
                });
            } elseif ($request->stock === 'zero') {
                $produits = $produits->filter(function($p) {
                    return $p->stock_total == 0;
                });
            }
        }

        // Conversion en paginated collection pour garder la pagination
        $page = $request->get('page', 1);
        $perPage = 15;
        $offset = ($page - 1) * $perPage;

        $produitsPagines = new \Illuminate\Pagination\LengthAwarePaginator(
            $produits->slice($offset, $perPage)->values(),
            $produits->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'pageName' => 'page']
        );
        $produitsPagines->withQueryString();

        // Calcul des statistiques pour la vue
        $totalProduits = Produit::count();
        $produitsActifs = Produit::where('actif', true)->count();
        $produitsInactifs = Produit::where('actif', false)->count();

        // Calcul du stock faible avec tous les produits
        $tousLesProduits = Produit::with('lots')->get();
        $stockFaible = $tousLesProduits->filter(function($p) {
            return $p->stock_total <= $p->seuil_minimum;
        })->count();

        // Récupérer les catégories pour les filtres
        $categories = Category::actif()->orderBy('nom')->get();

        return view('produits.index', compact(
            'produitsPagines',
            'totalProduits',
            'produitsActifs',
            'produitsInactifs',
            'stockFaible',
            'categories'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::actif()->get();
        return view('produits.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'code_produit' => 'required|string|max:50|unique:produits',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'unite_mesure' => 'required|string|max:20',
            'prix_achat' => 'nullable|numeric|min:0',
            'prix_vente' => 'nullable|numeric|min:0',
            'seuil_minimum' => 'required|integer|min:0',
            'code_barre' => 'nullable|string',
            'prescription_obligatoire' => 'boolean',
        ]);

        Produit::create($validated);

        return redirect()->route('produits.index')
            ->with('success', 'Produit créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Produit $produit)
    {
        $produit->load(['category', 'lots.fournisseur', 'mouvements.user']);

        return view('produits.show', compact('produit'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produit $produit)
    {
        $categories = Category::actif()->get();
        return view('produits.edit', compact('produit', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produit $produit)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'code_produit' => 'required|string|max:50|unique:produits,code_produit,' . $produit->id,
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'unite_mesure' => 'required|string|max:20',
            'prix_achat' => 'nullable|numeric|min:0',
            'prix_vente' => 'nullable|numeric|min:0',
            'seuil_minimum' => 'required|integer|min:0',
            'code_barre' => 'nullable|string',
            'prescription_obligatoire' => 'boolean',
            'actif' => 'boolean',
        ]);

        $produit->update($validated);

        return redirect()->route('produits.index')
            ->with('success', 'Produit mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produit $produit)
    {
        // Vérifier s'il y a des lots associés
        if ($produit->lots()->count() > 0) {
            return redirect()->route('produits.index')
                ->with('error', 'Impossible de supprimer ce produit car il a des lots associés.');
        }

        $produit->delete();

        return redirect()->route('produits.index')
            ->with('success', 'Produit supprimé avec succès.');
    }

    /**
     * Actions en lot sur les produits
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'product_ids' => 'required|array|min:1',
            'product_ids.*' => 'exists:produits,id'
        ]);

        $action = $request->action;
        $productIds = $request->product_ids;
        $count = 0;

        try {
            switch ($action) {
                case 'activate':
                    $count = Produit::whereIn('id', $productIds)->update(['actif' => true]);
                    $message = "$count produit(s) activé(s) avec succès.";
                    break;

                case 'deactivate':
                    $count = Produit::whereIn('id', $productIds)->update(['actif' => false]);
                    $message = "$count produit(s) désactivé(s) avec succès.";
                    break;

                case 'delete':
                    // Vérifier qu'aucun produit n'a de lots
                    $produitsAvecLots = Produit::whereIn('id', $productIds)
                        ->whereHas('lots')
                        ->count();

                    if ($produitsAvecLots > 0) {
                        return response()->json([
                            'success' => false,
                            'message' => "$produitsAvecLots produit(s) ne peuvent pas être supprimés car ils ont des lots associés."
                        ]);
                    }

                    $count = Produit::whereIn('id', $productIds)->delete();
                    $message = "$count produit(s) supprimé(s) avec succès.";
                    break;
            }

            return response()->json([
                'success' => true,
                'message' => $message
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Export CSV des produits
     */
    public function exportCsv(Request $request)
    {
        $query = Produit::with(['category', 'lots']);

        // Si des produits spécifiques sont sélectionnés
        if ($request->has('product_ids') && is_array($request->product_ids)) {
            $query->whereIn('id', $request->product_ids);
        }

        $produits = $query->get();

        $filename = 'produits_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($produits) {
            $file = fopen('php://output', 'w');

            // Ajouter BOM pour UTF-8
            fputs($file, "\xEF\xBB\xBF");

            // En-têtes
            fputcsv($file, [
                'Référence',
                'Nom',
                'DCI',
                'Forme',
                'Dosage',
                'Catégorie',
                'Prix Achat',
                'Prix Vente',
                'Stock Total',
                'Seuil Minimum',
                'Unité',
                'Statut',
                'Code Barre'
            ], ';');

            // Données
            foreach ($produits as $produit) {
                fputcsv($file, [
                    $produit->code_produit,
                    $produit->nom,
                    $produit->dci,
                    $produit->forme,
                    $produit->dosage,
                    $produit->category ? $produit->category->nom : 'N/A',
                    $produit->prix_achat,
                    $produit->prix_vente,
                    $produit->stock_total,
                    $produit->seuil_minimum,
                    $produit->unite_mesure,
                    $produit->actif ? 'Actif' : 'Inactif',
                    $produit->code_barre
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export Excel des produits
     */
    public function exportExcel(Request $request)
    {
        // Pour l'instant, on utilise la même logique que CSV
        // Plus tard, on pourra utiliser Laravel Excel
        return $this->exportCsv($request);
    }
}
