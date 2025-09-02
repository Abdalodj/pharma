<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Produit;
use App\Models\Lot;
use App\Models\MouvementStock;
use App\Models\Alerte;

class OptimizedQueryService
{
    /**
     * Obtenir les produits avec stock optimisé
     */
    public static function getProduitsWithStock($filters = [], $perPage = 15)
    {
        $query = DB::table('produits')
            ->select([
                'produits.id',
                'produits.nom',
                'produits.code',
                'produits.forme',
                'produits.dosage',
                'produits.seuil_minimum',
                'categories.nom as categorie',
                DB::raw('COALESCE(SUM(CASE WHEN lots.statut = "valide" THEN lots.quantite_actuelle ELSE 0 END), 0) as stock_total'),
                DB::raw('COALESCE(COUNT(CASE WHEN lots.statut = "valide" AND lots.quantite_actuelle > 0 THEN 1 END), 0) as nombre_lots'),
                DB::raw('COALESCE(MIN(CASE WHEN lots.statut = "valide" AND lots.quantite_actuelle > 0 THEN lots.date_peremption END), NULL) as prochaine_expiration'),
                DB::raw('COALESCE(SUM(CASE WHEN lots.statut = "valide" THEN lots.quantite_actuelle * lots.prix_achat_unitaire ELSE 0 END), 0) as valeur_stock')
            ])
            ->leftJoin('categories', 'produits.category_id', '=', 'categories.id')
            ->leftJoin('lots', function ($join) {
                $join->on('produits.id', '=', 'lots.produit_id')
                     ->whereIn('lots.statut', ['valide', 'quarantaine']);
            })
            ->groupBy('produits.id', 'produits.nom', 'produits.code', 'produits.forme', 'produits.dosage', 'produits.seuil_minimum', 'categories.nom');

        // Appliquer les filtres
        if (!empty($filters['search'])) {
            $search = '%' . $filters['search'] . '%';
            $query->where(function ($q) use ($search) {
                $q->where('produits.nom', 'like', $search)
                  ->orWhere('produits.code', 'like', $search);
            });
        }

        if (!empty($filters['category_id'])) {
            $query->where('produits.category_id', $filters['category_id']);
        }

        if (!empty($filters['stock_status'])) {
            switch ($filters['stock_status']) {
                case 'rupture':
                    $query->having('stock_total', '=', 0);
                    break;
                case 'faible':
                    $query->havingRaw('stock_total > 0 AND stock_total <= produits.seuil_minimum');
                    break;
                case 'normal':
                    $query->havingRaw('stock_total > produits.seuil_minimum');
                    break;
            }
        }

        if (!empty($filters['expiration'])) {
            switch ($filters['expiration']) {
                case 'expire_7j':
                    $query->havingRaw('prochaine_expiration <= ?', [now()->addDays(7)]);
                    break;
                case 'expire_30j':
                    $query->havingRaw('prochaine_expiration <= ?', [now()->addDays(30)]);
                    break;
                case 'expire_90j':
                    $query->havingRaw('prochaine_expiration <= ?', [now()->addDays(90)]);
                    break;
            }
        }

        // Ordre
        $orderBy = $filters['order_by'] ?? 'produits.nom';
        $orderDirection = $filters['order_direction'] ?? 'asc';

        if ($orderBy === 'stock_total') {
            $query->orderBy('stock_total', $orderDirection);
        } elseif ($orderBy === 'prochaine_expiration') {
            $query->orderByRaw('prochaine_expiration IS NULL, prochaine_expiration ' . $orderDirection);
        } else {
            $query->orderBy($orderBy, $orderDirection);
        }

        return $query->paginate($perPage);
    }

    /**
     * Obtenir les lots avec informations optimisées
     */
    public static function getLotsWithDetails($filters = [], $perPage = 15)
    {
        $query = DB::table('lots')
            ->select([
                'lots.id',
                'lots.numero_lot',
                'lots.date_fabrication',
                'lots.date_peremption',
                'lots.quantite_initiale',
                'lots.quantite_actuelle',
                'lots.prix_achat_unitaire',
                'lots.statut',
                'produits.nom as produit_nom',
                'produits.code as produit_code',
                'categories.nom as categorie',
                'fournisseurs.nom as fournisseur',
                DB::raw('DATEDIFF(lots.date_peremption, CURDATE()) as jours_avant_expiration'),
                DB::raw('(lots.quantite_actuelle * lots.prix_achat_unitaire) as valeur_lot'),
                DB::raw('ROUND(((lots.quantite_initiale - lots.quantite_actuelle) / lots.quantite_initiale * 100), 2) as pourcentage_utilise')
            ])
            ->join('produits', 'lots.produit_id', '=', 'produits.id')
            ->leftJoin('categories', 'produits.category_id', '=', 'categories.id')
            ->leftJoin('fournisseurs', 'lots.fournisseur_id', '=', 'fournisseurs.id');

        // Appliquer les filtres
        if (!empty($filters['search'])) {
            $search = '%' . $filters['search'] . '%';
            $query->where(function ($q) use ($search) {
                $q->where('lots.numero_lot', 'like', $search)
                  ->orWhere('produits.nom', 'like', $search)
                  ->orWhere('produits.code', 'like', $search);
            });
        }

        if (!empty($filters['statut'])) {
            $query->where('lots.statut', $filters['statut']);
        }

        if (!empty($filters['produit_id'])) {
            $query->where('lots.produit_id', $filters['produit_id']);
        }

        if (!empty($filters['fournisseur_id'])) {
            $query->where('lots.fournisseur_id', $filters['fournisseur_id']);
        }

        if (!empty($filters['expiration_filter'])) {
            switch ($filters['expiration_filter']) {
                case 'expires':
                    $query->where('lots.date_peremption', '<=', now()->addDays(30));
                    break;
                case 'expired':
                    $query->where('lots.date_peremption', '<', now());
                    break;
                case 'valid':
                    $query->where('lots.date_peremption', '>', now()->addDays(30));
                    break;
            }
        }

        if (!empty($filters['stock_filter'])) {
            switch ($filters['stock_filter']) {
                case 'empty':
                    $query->where('lots.quantite_actuelle', '=', 0);
                    break;
                case 'low':
                    $query->whereRaw('lots.quantite_actuelle > 0 AND lots.quantite_actuelle <= (lots.quantite_initiale * 0.2)');
                    break;
                case 'normal':
                    $query->whereRaw('lots.quantite_actuelle > (lots.quantite_initiale * 0.2)');
                    break;
            }
        }

        // Ordre
        $orderBy = $filters['order_by'] ?? 'lots.date_peremption';
        $orderDirection = $filters['order_direction'] ?? 'asc';
        $query->orderBy($orderBy, $orderDirection);

        return $query->paginate($perPage);
    }

    /**
     * Obtenir les mouvements de stock avec détails optimisés
     */
    public static function getMouvementsWithDetails($filters = [], $perPage = 15)
    {
        $query = DB::table('mouvements_stock')
            ->select([
                'mouvements_stock.id',
                'mouvements_stock.type_mouvement',
                'mouvements_stock.quantite',
                'mouvements_stock.motif',
                'mouvements_stock.reference_document',
                'mouvements_stock.created_at',
                'lots.numero_lot',
                'lots.date_peremption',
                'lots.prix_achat_unitaire',
                'produits.nom as produit_nom',
                'produits.code as produit_code',
                'users.name as utilisateur',
                DB::raw('(mouvements_stock.quantite * lots.prix_achat_unitaire) as valeur_mouvement'),
                DB::raw('CASE
                    WHEN mouvements_stock.type_mouvement = "entree" THEN "Entrée"
                    WHEN mouvements_stock.type_mouvement = "sortie" THEN "Sortie"
                    WHEN mouvements_stock.type_mouvement = "ajustement" THEN "Ajustement"
                    WHEN mouvements_stock.type_mouvement = "perime" THEN "Périmé"
                    ELSE mouvements_stock.type_mouvement
                END as type_libelle')
            ])
            ->join('lots', 'mouvements_stock.lot_id', '=', 'lots.id')
            ->join('produits', 'lots.produit_id', '=', 'produits.id')
            ->leftJoin('users', 'mouvements_stock.user_id', '=', 'users.id');

        // Appliquer les filtres
        if (!empty($filters['search'])) {
            $search = '%' . $filters['search'] . '%';
            $query->where(function ($q) use ($search) {
                $q->where('lots.numero_lot', 'like', $search)
                  ->orWhere('produits.nom', 'like', $search)
                  ->orWhere('produits.code', 'like', $search)
                  ->orWhere('mouvements_stock.reference_document', 'like', $search);
            });
        }

        if (!empty($filters['type_mouvement'])) {
            $query->where('mouvements_stock.type_mouvement', $filters['type_mouvement']);
        }

        if (!empty($filters['produit_id'])) {
            $query->where('lots.produit_id', $filters['produit_id']);
        }

        if (!empty($filters['user_id'])) {
            $query->where('mouvements_stock.user_id', $filters['user_id']);
        }

        if (!empty($filters['date_debut'])) {
            $query->whereDate('mouvements_stock.created_at', '>=', $filters['date_debut']);
        }

        if (!empty($filters['date_fin'])) {
            $query->whereDate('mouvements_stock.created_at', '<=', $filters['date_fin']);
        }

        // Ordre
        $orderBy = $filters['order_by'] ?? 'mouvements_stock.created_at';
        $orderDirection = $filters['order_direction'] ?? 'desc';
        $query->orderBy($orderBy, $orderDirection);

        return $query->paginate($perPage);
    }

    /**
     * Obtenir les statistiques de performance pour un produit
     */
    public static function getProductPerformance($produitId, $days = 30)
    {
        return DB::table('mouvements_stock')
            ->select([
                DB::raw('DATE(mouvements_stock.created_at) as date'),
                DB::raw('SUM(CASE WHEN type_mouvement = "entree" THEN quantite ELSE 0 END) as entrees'),
                DB::raw('SUM(CASE WHEN type_mouvement = "sortie" THEN quantite ELSE 0 END) as sorties'),
                DB::raw('COUNT(*) as nombre_mouvements')
            ])
            ->join('lots', 'mouvements_stock.lot_id', '=', 'lots.id')
            ->where('lots.produit_id', $produitId)
            ->where('mouvements_stock.created_at', '>=', now()->subDays($days))
            ->groupBy(DB::raw('DATE(mouvements_stock.created_at)'))
            ->orderBy('date')
            ->get();
    }

    /**
     * Obtenir le rapport de rotation des stocks
     */
    public static function getStockRotationReport($days = 90)
    {
        return DB::table('produits')
            ->select([
                'produits.id',
                'produits.nom',
                'produits.code',
                'categories.nom as categorie',
                DB::raw('COALESCE(SUM(CASE WHEN lots.statut = "valide" THEN lots.quantite_actuelle ELSE 0 END), 0) as stock_actuel'),
                DB::raw('COALESCE(SUM(CASE WHEN mouvements_stock.type_mouvement = "sortie" THEN mouvements_stock.quantite ELSE 0 END), 0) as total_sorties'),
                DB::raw('CASE
                    WHEN SUM(CASE WHEN lots.statut = "valide" THEN lots.quantite_actuelle ELSE 0 END) > 0
                    THEN ROUND(SUM(CASE WHEN mouvements_stock.type_mouvement = "sortie" THEN mouvements_stock.quantite ELSE 0 END) / SUM(CASE WHEN lots.statut = "valide" THEN lots.quantite_actuelle ELSE 0 END), 2)
                    ELSE 0
                END as taux_rotation'),
                DB::raw('CASE
                    WHEN SUM(CASE WHEN mouvements_stock.type_mouvement = "sortie" THEN mouvements_stock.quantite ELSE 0 END) > 0
                    THEN ROUND((' . $days . ' * SUM(CASE WHEN lots.statut = "valide" THEN lots.quantite_actuelle ELSE 0 END)) / SUM(CASE WHEN mouvements_stock.type_mouvement = "sortie" THEN mouvements_stock.quantite ELSE 0 END), 1)
                    ELSE 999
                END as jours_stock'),
                DB::raw('COUNT(DISTINCT mouvements_stock.id) as nombre_mouvements')
            ])
            ->leftJoin('categories', 'produits.category_id', '=', 'categories.id')
            ->leftJoin('lots', 'produits.id', '=', 'lots.produit_id')
            ->leftJoin('mouvements_stock', function ($join) use ($days) {
                $join->on('lots.id', '=', 'mouvements_stock.lot_id')
                     ->where('mouvements_stock.created_at', '>=', now()->subDays($days));
            })
            ->groupBy('produits.id', 'produits.nom', 'produits.code', 'categories.nom')
            ->having('stock_actuel', '>', 0)
            ->orderBy('taux_rotation', 'desc')
            ->get();
    }

    /**
     * Obtenir les alertes avec informations complètes optimisé
     */
    public static function getAlertesWithDetails($filters = [], $perPage = 15)
    {
        $query = DB::table('alertes')
            ->select([
                'alertes.id',
                'alertes.type_alerte',
                'alertes.niveau_urgence',
                'alertes.message',
                'alertes.statut',
                'alertes.created_at',
                'alertes.resolved_at',
                'lots.numero_lot',
                'lots.date_peremption',
                'lots.quantite_actuelle',
                'produits.nom as produit_nom',
                'produits.code as produit_code',
                'produits.seuil_minimum',
                'categories.nom as categorie',
                DB::raw('DATEDIFF(lots.date_peremption, CURDATE()) as jours_avant_expiration'),
                DB::raw('CASE
                    WHEN alertes.type_alerte = "peremption" THEN "Péremption"
                    WHEN alertes.type_alerte = "stock_bas" THEN "Stock faible"
                    WHEN alertes.type_alerte = "rupture" THEN "Rupture"
                    WHEN alertes.type_alerte = "expiration_proche" THEN "Expiration proche"
                    ELSE alertes.type_alerte
                END as type_libelle'),
                DB::raw('CASE
                    WHEN alertes.niveau_urgence = "faible" THEN "Faible"
                    WHEN alertes.niveau_urgence = "moyen" THEN "Moyen"
                    WHEN alertes.niveau_urgence = "eleve" THEN "Élevé"
                    WHEN alertes.niveau_urgence = "critique" THEN "Critique"
                    ELSE alertes.niveau_urgence
                END as urgence_libelle')
            ])
            ->join('lots', 'alertes.lot_id', '=', 'lots.id')
            ->join('produits', 'lots.produit_id', '=', 'produits.id')
            ->leftJoin('categories', 'produits.category_id', '=', 'categories.id');

        // Appliquer les filtres
        if (!empty($filters['search'])) {
            $search = '%' . $filters['search'] . '%';
            $query->where(function ($q) use ($search) {
                $q->where('produits.nom', 'like', $search)
                  ->orWhere('produits.code', 'like', $search)
                  ->orWhere('lots.numero_lot', 'like', $search)
                  ->orWhere('alertes.message', 'like', $search);
            });
        }

        if (!empty($filters['type_alerte'])) {
            $query->where('alertes.type_alerte', $filters['type_alerte']);
        }

        if (!empty($filters['niveau_urgence'])) {
            $query->where('alertes.niveau_urgence', $filters['niveau_urgence']);
        }

        if (!empty($filters['statut'])) {
            $query->where('alertes.statut', $filters['statut']);
        }

        if (!empty($filters['category_id'])) {
            $query->where('produits.category_id', $filters['category_id']);
        }

        // Ordre
        $orderBy = $filters['order_by'] ?? 'alertes.created_at';
        $orderDirection = $filters['order_direction'] ?? 'desc';

        if ($orderBy === 'urgence_priority') {
            $query->orderByRaw("FIELD(alertes.niveau_urgence, 'critique', 'eleve', 'moyen', 'faible')");
        } else {
            $query->orderBy($orderBy, $orderDirection);
        }

        return $query->paginate($perPage);
    }

    /**
     * Recherche globale optimisée
     */
    public static function globalSearch($searchTerm, $limit = 20)
    {
        $results = [
            'produits' => [],
            'lots' => [],
            'mouvements' => [],
            'alertes' => []
        ];

        $search = '%' . $searchTerm . '%';

        // Recherche dans les produits
        $results['produits'] = DB::table('produits')
            ->select(['id', 'nom', 'code', 'forme', 'dosage'])
            ->where(function ($q) use ($search) {
                $q->where('nom', 'like', $search)
                  ->orWhere('code', 'like', $search);
            })
            ->limit($limit)
            ->get();

        // Recherche dans les lots
        $results['lots'] = DB::table('lots')
            ->select(['lots.id', 'lots.numero_lot', 'produits.nom as produit'])
            ->join('produits', 'lots.produit_id', '=', 'produits.id')
            ->where(function ($q) use ($search) {
                $q->where('lots.numero_lot', 'like', $search)
                  ->orWhere('produits.nom', 'like', $search)
                  ->orWhere('produits.code', 'like', $search);
            })
            ->limit($limit)
            ->get();

        // Recherche dans les mouvements
        $results['mouvements'] = DB::table('mouvements_stock')
            ->select(['mouvements_stock.id', 'mouvements_stock.reference_document', 'mouvements_stock.type_mouvement', 'produits.nom as produit'])
            ->join('lots', 'mouvements_stock.lot_id', '=', 'lots.id')
            ->join('produits', 'lots.produit_id', '=', 'produits.id')
            ->where(function ($q) use ($search) {
                $q->where('mouvements_stock.reference_document', 'like', $search)
                  ->orWhere('produits.nom', 'like', $search)
                  ->orWhere('lots.numero_lot', 'like', $search);
            })
            ->limit($limit)
            ->get();

        // Recherche dans les alertes
        $results['alertes'] = DB::table('alertes')
            ->select(['alertes.id', 'alertes.message', 'alertes.type_alerte', 'produits.nom as produit'])
            ->join('lots', 'alertes.lot_id', '=', 'lots.id')
            ->join('produits', 'lots.produit_id', '=', 'produits.id')
            ->where(function ($q) use ($search) {
                $q->where('alertes.message', 'like', $search)
                  ->orWhere('produits.nom', 'like', $search);
            })
            ->limit($limit)
            ->get();

        return $results;
    }
}
