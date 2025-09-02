<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller as BaseController;
use App\Services\CacheService;
use App\Services\OptimizedQueryService;
use App\Services\AuditService;

class PerformanceController extends BaseController
{
    protected $auditService;

    public function __construct(AuditService $auditService)
    {
        $this->auditService = $auditService;
        $this->middleware('auth');
        $this->middleware('role:gerente')->except(['dashboard']);
    }

    /**
     * Dashboard de performance pour tous les utilisateurs
     */
    public function dashboard()
    {
        $stats = CacheService::getDashboardStats();
        $recentMovements = CacheService::getRecentMovements(5);
        $criticalAlerts = CacheService::getCriticalAlerts();
        $expiringLots = CacheService::getExpiringLots(7);

        return view('performance.dashboard', compact(
            'stats',
            'recentMovements',
            'criticalAlerts',
            'expiringLots'
        ));
    }

    /**
     * Interface de gestion des performances (admin seulement)
     */
    public function index()
    {
        $cacheStats = CacheService::getCacheStats();

        return view('performance.index', compact('cacheStats'));
    }

    /**
     * Statistiques du cache en temps réel
     */
    public function cacheStats(): JsonResponse
    {
        $stats = CacheService::getCacheStats();

        return response()->json($stats);
    }

    /**
     * Préchauffer le cache
     */
    public function warmupCache(): JsonResponse
    {
        try {
            CacheService::warmup();

            $this->auditService->log(
                'cache_warmup',
                'Cache préchauffé avec succès'
            );

            return response()->json([
                'success' => true,
                'message' => 'Cache préchauffé avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du préchauffage : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Nettoyer le cache
     */
    public function clearCache(): JsonResponse
    {
        try {
            CacheService::clearAll();

            $this->auditService->log(
                'cache_clear',
                'Cache vidé complètement'
            );

            return response()->json([
                'success' => true,
                'message' => 'Cache vidé avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du nettoyage : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Invalider le cache du dashboard
     */
    public function invalidateDashboard(): JsonResponse
    {
        try {
            CacheService::invalidateDashboard();

            return response()->json([
                'success' => true,
                'message' => 'Cache du dashboard invalidé'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Recherche globale optimisée
     */
    public function globalSearch(Request $request): JsonResponse
    {
        $searchTerm = $request->get('q', '');

        if (strlen($searchTerm) < 2) {
            return response()->json([
                'produits' => [],
                'lots' => [],
                'mouvements' => [],
                'alertes' => []
            ]);
        }

        $results = OptimizedQueryService::globalSearch($searchTerm, 10);

        return response()->json($results);
    }

    /**
     * Statistiques de performance d'un produit
     */
    public function productPerformance(Request $request, $produitId): JsonResponse
    {
        $days = $request->get('days', 30);
        $performance = OptimizedQueryService::getProductPerformance($produitId, $days);

        return response()->json($performance);
    }

    /**
     * Rapport de rotation des stocks
     */
    public function stockRotationReport(Request $request)
    {
        $days = $request->get('days', 90);
        $rotation = OptimizedQueryService::getStockRotationReport($days);

        if ($request->ajax()) {
            return response()->json($rotation);
        }

        return view('performance.stock-rotation', compact('rotation', 'days'));
    }

    /**
     * Analyse des tendances
     */
    public function trends(Request $request): JsonResponse
    {
        $days = $request->get('days', 30);

        // Tendances des mouvements par jour
        $mouvementsTrends = DB::table('mouvements_stock')
            ->select([
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(CASE WHEN type_mouvement = "entree" THEN quantite ELSE 0 END) as entrees'),
                DB::raw('SUM(CASE WHEN type_mouvement = "sortie" THEN quantite ELSE 0 END) as sorties'),
                DB::raw('COUNT(*) as total_mouvements')
            ])
            ->where('created_at', '>=', now()->subDays($days))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

        // Tendances des alertes par jour
        $alertesTrends = DB::table('alertes')
            ->select([
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total_alertes'),
                DB::raw('SUM(CASE WHEN niveau_urgence = "critique" THEN 1 ELSE 0 END) as alertes_critiques'),
                DB::raw('SUM(CASE WHEN statut = "active" THEN 1 ELSE 0 END) as alertes_actives')
            ])
            ->where('created_at', '>=', now()->subDays($days))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

        // Évolution de la valeur du stock
        $stockValueTrends = DB::table('lots')
            ->select([
                DB::raw('DATE(updated_at) as date'),
                DB::raw('SUM(quantite_actuelle * prix_achat_unitaire) as valeur_stock')
            ])
            ->where('statut', 'valide')
            ->where('updated_at', '>=', now()->subDays($days))
            ->groupBy(DB::raw('DATE(updated_at)'))
            ->orderBy('date')
            ->get();

        return response()->json([
            'mouvements' => $mouvementsTrends,
            'alertes' => $alertesTrends,
            'stock_value' => $stockValueTrends
        ]);
    }

    /**
     * Métriques système en temps réel
     */
    public function systemMetrics(): JsonResponse
    {
        $metrics = [
            'memory_usage' => [
                'current' => memory_get_usage(true),
                'peak' => memory_get_peak_usage(true),
                'limit' => ini_get('memory_limit')
            ],
            'database' => [
                'queries_count' => DB::getQueryLog() ? count(DB::getQueryLog()) : 0,
                'connection_name' => config('database.default')
            ],
            'cache' => CacheService::getCacheStats(),
            'storage' => [
                'logs_size' => $this->getDirectorySize(storage_path('logs')),
                'app_size' => $this->getDirectorySize(storage_path('app')),
                'total_size' => $this->getDirectorySize(storage_path())
            ],
            'php' => [
                'version' => phpversion(),
                'max_execution_time' => ini_get('max_execution_time'),
                'upload_max_filesize' => ini_get('upload_max_filesize')
            ]
        ];

        return response()->json($metrics);
    }

    /**
     * Optimisations recommandées
     */
    public function recommendations(): JsonResponse
    {
        $recommendations = [];

        // Vérifier les performances du cache
        $cacheStats = CacheService::getCacheStats();
        if ($cacheStats['hit_ratio'] < 80) {
            $recommendations[] = [
                'type' => 'cache',
                'priority' => 'high',
                'message' => 'Taux de cache faible (' . $cacheStats['hit_ratio'] . '%). Considérez préchauffer le cache.',
                'action' => 'warmup_cache'
            ];
        }

        // Vérifier les lots expirés
        $lotsExpires = DB::table('lots')
            ->where('date_peremption', '<', now())
            ->where('statut', 'valide')
            ->count();

        if ($lotsExpires > 0) {
            $recommendations[] = [
                'type' => 'stock',
                'priority' => 'high',
                'message' => $lotsExpires . ' lot(s) expiré(s) détecté(s). Traitement nécessaire.',
                'action' => 'process_expired_lots'
            ];
        }

        // Vérifier les alertes non traitées
        $alertesNonTraitees = DB::table('alertes')
            ->where('statut', 'active')
            ->where('niveau_urgence', 'critique')
            ->count();

        if ($alertesNonTraitees > 0) {
            $recommendations[] = [
                'type' => 'alerts',
                'priority' => 'critical',
                'message' => $alertesNonTraitees . ' alerte(s) critique(s) non traitée(s).',
                'action' => 'process_critical_alerts'
            ];
        }

        // Vérifier la taille des logs
        $logsSize = $this->getDirectorySize(storage_path('logs'));
        if ($logsSize > 100 * 1024 * 1024) { // 100 MB
            $recommendations[] = [
                'type' => 'maintenance',
                'priority' => 'medium',
                'message' => 'Fichiers de logs volumineux (' . $this->formatBytes($logsSize) . '). Nettoyage recommandé.',
                'action' => 'cleanup_logs'
            ];
        }

        // Vérifier les sauvegardes
        $lastBackup = DB::table('parametres')
            ->where('cle', 'derniere_sauvegarde')
            ->value('valeur');

        if (!$lastBackup || now()->diffInDays($lastBackup) > 7) {
            $recommendations[] = [
                'type' => 'backup',
                'priority' => 'high',
                'message' => 'Aucune sauvegarde récente détectée. Sauvegarde recommandée.',
                'action' => 'create_backup'
            ];
        }

        return response()->json($recommendations);
    }

    /**
     * Calculer la taille d'un répertoire
     */
    private function getDirectorySize($path): int
    {
        if (!is_dir($path)) {
            return 0;
        }

        $size = 0;
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($path, \RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $size += $file->getSize();
            }
        }

        return $size;
    }

    /**
     * Formater la taille en bytes
     */
    private function formatBytes($bytes, $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
