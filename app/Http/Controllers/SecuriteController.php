<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Services\AuditService;
use App\Services\BackupService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class SecuriteController extends Controller
{
    private BackupService $backupService;

    public function __construct(BackupService $backupService)
    {
        $this->backupService = $backupService;
    }

    /**
     * Tableau de bord sécurité
     */
    public function index()
    {
        $stats = AuditService::getStats(30);
        $recentCritical = AuditLog::riskLevel('critical')
            ->with('user')
            ->latest()
            ->take(10)
            ->get();

        $backups = $this->backupService->listBackups();
        $latestBackup = $backups[0] ?? null;

        return view('securite.index', compact('stats', 'recentCritical', 'backups', 'latestBackup'));
    }

    /**
     * Journal d'audit
     */
    public function auditLogs(Request $request)
    {
        $query = AuditLog::with('user')->latest();

        // Filtres
        if ($request->filled('event_type')) {
            $query->where('event_type', $request->event_type);
        }

        if ($request->filled('risk_level')) {
            $query->where('risk_level', $request->risk_level);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('action', 'like', "%{$search}%")
                  ->orWhere('user_email', 'like', "%{$search}%");
            });
        }

        $logs = $query->paginate(20);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('securite.partials.audit-table', compact('logs'))->render(),
                'pagination' => (string) $logs->links()
            ]);
        }

        $eventTypes = AuditLog::distinct('event_type')->pluck('event_type');
        $riskLevels = ['low', 'medium', 'high', 'critical'];

        return view('securite.audit-logs', compact('logs', 'eventTypes', 'riskLevels'));
    }

    /**
     * Détails d'un log d'audit
     */
    public function auditLogDetail(AuditLog $auditLog): JsonResponse
    {
        $auditLog->load('user');

        return response()->json([
            'log' => $auditLog,
            'old_values' => $auditLog->old_values,
            'new_values' => $auditLog->new_values,
            'metadata' => $auditLog->metadata
        ]);
    }

    /**
     * Gestion des sauvegardes
     */
    public function backups()
    {
        $backups = $this->backupService->listBackups();

        return view('securite.backups', compact('backups'));
    }

    /**
     * Créer une nouvelle sauvegarde
     */
    public function createBackup(): JsonResponse
    {
        try {
            $result = $this->backupService->createFullBackup();

            return response()->json([
                'success' => true,
                'message' => 'Sauvegarde créée avec succès',
                'backup' => $result
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur création sauvegarde: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la sauvegarde: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Télécharger une sauvegarde
     */
    public function downloadBackup(string $backupName)
    {
        $backupPath = "backups/{$backupName}.zip";

        if (!Storage::exists($backupPath)) {
            abort(404, 'Sauvegarde non trouvée');
        }

        AuditService::logBackup('downloaded', ['backup_name' => $backupName]);

        return Storage::download($backupPath);
    }

    /**
     * Supprimer une sauvegarde
     */
    public function deleteBackup(string $backupName): JsonResponse
    {
        try {
            $deleted = $this->backupService->deleteBackup($backupName);

            if ($deleted) {
                return response()->json([
                    'success' => true,
                    'message' => 'Sauvegarde supprimée avec succès'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Sauvegarde non trouvée'
                ], 404);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Vérifier l'intégrité d'une sauvegarde
     */
    public function verifyBackup(string $backupName): JsonResponse
    {
        $verification = $this->backupService->verifyBackup($backupName);

        return response()->json([
            'verification' => $verification,
            'is_valid' => $verification['exists'] && $verification['archive_valid']
        ]);
    }

    /**
     * Restaurer une sauvegarde
     */
    public function restoreBackup(Request $request, string $backupName): JsonResponse
    {
        $request->validate([
            'confirmation' => 'required|string|in:RESTAURER'
        ]);

        try {
            $result = $this->backupService->restoreBackup($backupName);

            return response()->json([
                'success' => true,
                'message' => 'Restauration effectuée avec succès',
                'result' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la restauration: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Nettoyer les anciennes sauvegardes
     */
    public function cleanupBackups(): JsonResponse
    {
        try {
            $deleted = $this->backupService->cleanupOldBackups();

            return response()->json([
                'success' => true,
                'message' => "{$deleted} ancienne(s) sauvegarde(s) supprimée(s)",
                'deleted_count' => $deleted
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du nettoyage: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exporter les logs d'audit
     */
    public function exportAuditLogs(Request $request): JsonResponse
    {
        try {
            $query = AuditLog::with('user');

            // Appliquer les mêmes filtres que pour l'affichage
            if ($request->filled('event_type')) {
                $query->where('event_type', $request->event_type);
            }

            if ($request->filled('risk_level')) {
                $query->where('risk_level', $request->risk_level);
            }

            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            $logs = $query->latest()->get();

            $csvContent = $this->generateAuditCsv($logs);
            $filename = 'audit_logs_' . now()->format('Y-m-d_H-i-s') . '.csv';

            Storage::put("exports/{$filename}", $csvContent);

            AuditService::logExport('audit_logs', $request->all(), $logs->count());

            return response()->json([
                'success' => true,
                'download_url' => route('securite.download-audit-export', $filename)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'export: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Télécharger l'export des logs d'audit
     */
    public function downloadAuditExport(string $filename)
    {
        $filePath = "exports/{$filename}";

        if (!Storage::exists($filePath)) {
            abort(404, 'Fichier d\'export non trouvé');
        }

        return Storage::download($filePath, $filename);
    }

    /**
     * Générer le CSV des logs d'audit
     */
    private function generateAuditCsv($logs): string
    {
        $csv = "Date,Utilisateur,Type d'événement,Action,Niveau de risque,Description,Adresse IP\n";

        foreach ($logs as $log) {
            $csv .= sprintf(
                "%s,%s,%s,%s,%s,\"%s\",%s\n",
                $log->created_at->format('Y-m-d H:i:s'),
                $log->user_email ?? 'Système',
                $log->event_type,
                $log->action,
                $log->risk_level,
                str_replace('"', '""', $log->description ?? ''),
                $log->ip_address ?? ''
            );
        }

        return $csv;
    }

    /**
     * Statistiques de sécurité
     */
    public function securityStats(): JsonResponse
    {
        $stats = [
            'today' => AuditService::getStats(1),
            'week' => AuditService::getStats(7),
            'month' => AuditService::getStats(30)
        ];

        return response()->json($stats);
    }

    /**
     * Programmer une sauvegarde automatique
     */
    public function scheduleBackup(): JsonResponse
    {
        try {
            $this->backupService->scheduleAutoBackup();

            return response()->json([
                'success' => true,
                'message' => 'Sauvegarde automatique programmée'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }
}
