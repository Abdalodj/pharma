<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Produit;
use App\Models\User;
use App\Models\MouvementStock;

class SystemInfoController extends Controller
{
    /**
     * Afficher les informations système
     */
    public function index()
    {
        return view('system.info', [
            'systemInfo' => $this->getSystemInfo(),
            'databaseInfo' => $this->getDatabaseInfo(),
            'applicationInfo' => $this->getApplicationInfo()
        ]);
    }

    /**
     * API pour les informations système
     */
    public function apiInfo()
    {
        return response()->json([
            'system' => $this->getSystemInfo(),
            'database' => $this->getDatabaseInfo(),
            'application' => $this->getApplicationInfo()
        ]);
    }

    /**
     * Health check simple
     */
    public function healthCheck()
    {
        try {
            // Test de la base de données
            DB::connection()->getPdo();
            
            return response()->json([
                'status' => 'healthy',
                'timestamp' => now()->toISOString(),
                'database' => 'connected',
                'uptime' => $this->getUptime(),
                'version' => app()->version()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'unhealthy',
                'timestamp' => now()->toISOString(),
                'database' => 'disconnected',
                'error' => 'Database connection failed'
            ], 503);
        }
    }

    /**
     * Obtenir les informations système
     */
    private function getSystemInfo()
    {
        return [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'N/A',
            'memory_limit' => ini_get('memory_limit'),
            'max_execution_time' => ini_get('max_execution_time'),
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'disk_free_space' => $this->formatBytes(disk_free_space('/')),
            'uptime' => $this->getUptime()
        ];
    }

    /**
     * Obtenir les informations de base de données
     */
    private function getDatabaseInfo()
    {
        try {
            $pdo = DB::connection()->getPdo();
            return [
                'driver' => config('database.default'),
                'version' => $pdo->getAttribute(\PDO::ATTR_SERVER_VERSION),
                'database_name' => config('database.connections.' . config('database.default') . '.database'),
                'tables_count' => count(DB::select('SHOW TABLES')),
                'connection_status' => 'connected'
            ];
        } catch (\Exception $e) {
            return [
                'connection_status' => 'disconnected',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Obtenir les informations de l'application
     */
    private function getApplicationInfo()
    {
        return [
            'app_name' => config('app.name'),
            'app_env' => config('app.env'),
            'app_debug' => config('app.debug'),
            'app_url' => config('app.url'),
            'timezone' => config('app.timezone'),
            'locale' => config('app.locale'),
            'total_users' => User::count(),
            'total_products' => Produit::count(),
            'recent_movements' => MouvementStock::where('created_at', '>=', now()->subDays(7))->count(),
            'cache_driver' => config('cache.default'),
            'session_driver' => config('session.driver'),
            'queue_driver' => config('queue.default')
        ];
    }

    /**
     * Calculer l'uptime du système
     */
    private function getUptime()
    {
        // Simulé - dans un vrai environnement, vous pourriez utiliser
        // la date de démarrage du serveur ou de l'application
        $startTime = strtotime('2025-09-02 20:00:00');
        $uptime = time() - $startTime;
        
        $days = floor($uptime / 86400);
        $hours = floor(($uptime % 86400) / 3600);
        $minutes = floor(($uptime % 3600) / 60);
        $seconds = $uptime % 60;
        
        if ($days > 0) {
            return sprintf('%dd %02d:%02d:%02d', $days, $hours, $minutes, $seconds);
        } else {
            return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
        }
    }

    /**
     * Formater les octets en format lisible
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
