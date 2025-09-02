<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Models\Produit;
use App\Models\Lot;
use App\Models\MouvementStock;
use App\Models\Alerte;

class CacheService
{
    /**
     * TTL par défaut pour le cache (1 heure)
     */
    const DEFAULT_TTL = 3600;

    /**
     * TTL pour les statistiques (5 minutes)
     */
    const STATS_TTL = 300;

    /**
     * TTL pour les données fréquemment consultées (10 minutes)
     */
    const FREQUENT_TTL = 600;

    /**
     * Obtenir les statistiques du dashboard avec cache
     */
    public static function getDashboardStats(): array
    {
        return Cache::remember('dashboard.stats', self::STATS_TTL, function () {
            return [
                'total_produits' => Produit::count(),
                'total_lots' => Lot::count(),
                'lots_valides' => Lot::where('statut', 'valide')->count(),
                'lots_quarantaine' => Lot::where('statut', 'quarantaine')->count(),
                'valeur_stock_total' => self::calculateStockValue(),
                'alertes_actives' => Alerte::where('statut', 'active')->count(),
                'mouvements_jour' => MouvementStock::whereDate('created_at', today())->count(),
                'lots_expires_30j' => Lot::where('date_peremption', '<=', now()->addDays(30))
                    ->where('statut', 'valide')
                    ->count()
            ];
        });
    }

    /**
     * Obtenir les mouvements récents avec cache
     */
    public static function getRecentMovements(int $limit = 10): array
    {
        return Cache::remember("recent.movements.{$limit}", self::FREQUENT_TTL, function () use ($limit) {
            return MouvementStock::with(['lot.produit', 'user'])
                ->latest()
                ->take($limit)
                ->get()
                ->toArray();
        });
    }

    /**
     * Obtenir les alertes critiques avec cache
     */
    public static function getCriticalAlerts(): array
    {
        return Cache::remember('alerts.critical', self::FREQUENT_TTL, function () {
            return Alerte::where('statut', 'active')
                ->where('niveau_urgence', 'critique')
                ->with(['lot.produit'])
                ->latest()
                ->take(5)
                ->get()
                ->toArray();
        });
    }

    /**
     * Obtenir les lots proches de l'expiration avec cache
     */
    public static function getExpiringLots(int $days = 30): array
    {
        return Cache::remember("expiring.lots.{$days}", self::FREQUENT_TTL, function () use ($days) {
            return Lot::where('date_peremption', '<=', now()->addDays($days))
                ->where('statut', 'valide')
                ->where('quantite_actuelle', '>', 0)
                ->with(['produit'])
                ->orderBy('date_peremption')
                ->get()
                ->toArray();
        });
    }

    /**
     * Obtenir les statistiques de stock par catégorie avec cache
     */
    public static function getStockByCategory(): array
    {
        return Cache::remember('stock.by_category', self::DEFAULT_TTL, function () {
            return DB::table('produits')
                ->join('categories', 'produits.category_id', '=', 'categories.id')
                ->join('lots', 'produits.id', '=', 'lots.produit_id')
                ->where('lots.statut', 'valide')
                ->where('lots.quantite_actuelle', '>', 0)
                ->select(
                    'categories.nom as categorie',
                    DB::raw('COUNT(lots.id) as nombre_lots'),
                    DB::raw('SUM(lots.quantite_actuelle) as quantite_totale'),
                    DB::raw('SUM(lots.quantite_actuelle * lots.prix_achat_unitaire) as valeur_totale')
                )
                ->groupBy('categories.id', 'categories.nom')
                ->get()
                ->toArray();
        });
    }

    /**
     * Obtenir les produits en rupture avec cache
     */
    public static function getOutOfStockProducts(): array
    {
        return Cache::remember('products.out_of_stock', self::FREQUENT_TTL, function () {
            return Produit::whereDoesntHave('lots', function ($query) {
                $query->where('statut', 'valide')
                      ->where('quantite_actuelle', '>', 0);
            })->with(['category'])->get()->toArray();
        });
    }

    /**
     * Obtenir les produits sous le seuil minimum avec cache
     */
    public static function getLowStockProducts(): array
    {
        return Cache::remember('products.low_stock', self::FREQUENT_TTL, function () {
            $produits = Produit::with(['lots' => function ($query) {
                $query->where('statut', 'valide');
            }, 'category'])->get();

            return $produits->filter(function ($produit) {
                $stockActuel = $produit->lots->sum('quantite_actuelle');
                return $stockActuel > 0 && $stockActuel <= $produit->seuil_minimum;
            })->values()->toArray();
        });
    }

    /**
     * Obtenir les top produits par mouvement avec cache
     */
    public static function getTopProductsByMovement(int $days = 30, int $limit = 10): array
    {
        return Cache::remember("top.products.{$days}.{$limit}", self::DEFAULT_TTL, function () use ($days, $limit) {
            return DB::table('mouvements_stock')
                ->join('lots', 'mouvements_stock.lot_id', '=', 'lots.id')
                ->join('produits', 'lots.produit_id', '=', 'produits.id')
                ->where('mouvements_stock.created_at', '>=', now()->subDays($days))
                ->where('mouvements_stock.type_mouvement', 'sortie')
                ->select(
                    'produits.id',
                    'produits.nom',
                    'produits.code_produit as code',
                    DB::raw('SUM(mouvements_stock.quantite) as total_vendu'),
                    DB::raw('COUNT(mouvements_stock.id) as nombre_ventes')
                )
                ->groupBy('produits.id', 'produits.nom', 'produits.code_produit')
                ->orderByDesc('total_vendu')
                ->limit($limit)
                ->get()
                ->toArray();
        });
    }

    /**
     * Calculer la valeur totale du stock
     */
    private static function calculateStockValue(): float
    {
        return Lot::where('statut', 'valide')
            ->where('quantite_actuelle', '>', 0)
            ->sum(DB::raw('quantite_actuelle * prix_achat_unitaire'));
    }

    /**
     * Invalider le cache du dashboard
     */
    public static function invalidateDashboard(): void
    {
        Cache::forget('dashboard.stats');
        Cache::forget('recent.movements.10');
        Cache::forget('alerts.critical');
        Cache::forget('products.out_of_stock');
        Cache::forget('products.low_stock');
    }

    /**
     * Invalider le cache des stocks
     */
    public static function invalidateStock(): void
    {
        Cache::forget('stock.by_category');
        Cache::forget('products.out_of_stock');
        Cache::forget('products.low_stock');
        // Invalider tous les lots expirés avec différents délais
        for ($days = 7; $days <= 90; $days += 7) {
            Cache::forget("expiring.lots.{$days}");
        }
    }

    /**
     * Invalider le cache des mouvements
     */
    public static function invalidateMovements(): void
    {
        // Invalider les mouvements récents avec différentes limites
        for ($limit = 5; $limit <= 20; $limit += 5) {
            Cache::forget("recent.movements.{$limit}");
        }

        // Invalider les top produits avec différentes périodes
        foreach ([7, 15, 30, 60, 90] as $days) {
            for ($limit = 5; $limit <= 20; $limit += 5) {
                Cache::forget("top.products.{$days}.{$limit}");
            }
        }
    }

    /**
     * Invalider le cache des alertes
     */
    public static function invalidateAlerts(): void
    {
        Cache::forget('alerts.critical');
    }

    /**
     * Nettoyer tout le cache de l'application
     */
    public static function clearAll(): void
    {
        Cache::flush();
    }

    /**
     * Préchauffer le cache avec les données fréquemment utilisées
     */
    public static function warmup(): void
    {
        // Préchauffer les données du dashboard
        self::getDashboardStats();
        self::getRecentMovements();
        self::getCriticalAlerts();
        self::getExpiringLots();
        self::getStockByCategory();
        self::getOutOfStockProducts();
        self::getLowStockProducts();
        self::getTopProductsByMovement();
    }

    /**
     * Obtenir les statistiques du cache
     */
    public static function getCacheStats(): array
    {
        $keys = [
            'dashboard.stats',
            'recent.movements.10',
            'alerts.critical',
            'expiring.lots.30',
            'stock.by_category',
            'products.out_of_stock',
            'products.low_stock',
            'top.products.30.10'
        ];

        $stats = [
            'total_keys' => count($keys),
            'cached_keys' => 0,
            'cache_details' => []
        ];

        foreach ($keys as $key) {
            $exists = Cache::has($key);
            if ($exists) {
                $stats['cached_keys']++;
            }

            $stats['cache_details'][$key] = [
                'exists' => $exists,
                'size' => $exists ? strlen(serialize(Cache::get($key))) : 0
            ];
        }

        $stats['hit_ratio'] = $stats['total_keys'] > 0
            ? round(($stats['cached_keys'] / $stats['total_keys']) * 100, 2)
            : 0;

        return $stats;
    }
}
