<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuditService
{
    /**
     * Enregistrer un événement d'audit
     */
    public static function log(
        string $eventType,
        string $action,
        ?Model $model = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        string $riskLevel = 'low',
        ?string $description = null,
        array $metadata = []
    ): AuditLog {
        $user = Auth::user();
        $request = request();

        // Déterminer si les données sont sensibles
        $sensitiveData = self::isSensitiveData($eventType, $action, $model);

        // Filtrer les champs sensibles si nécessaire
        if ($sensitiveData) {
            $oldValues = self::filterSensitiveFields($oldValues);
            $newValues = self::filterSensitiveFields($newValues);
        }

        $auditLog = AuditLog::create([
            'event_type' => $eventType,
            'model_type' => $model ? get_class($model) : null,
            'model_id' => $model?->id,
            'user_id' => $user?->id,
            'user_email' => $user?->email ?? 'système',
            'user_role' => $user?->role ?? 'system',
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'metadata' => array_merge($metadata, [
                'route' => $request?->route()?->getName(),
                'method' => $request?->method(),
                'url' => $request?->url()
            ]),
            'action' => $action,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'session_id' => $request?->hasSession() ? $request->session()->getId() : null,
            'risk_level' => $riskLevel,
            'description' => $description ?? self::generateDescription($action, $model),
            'sensitive_data' => $sensitiveData
        ]);

        // Log critique dans les logs Laravel si niveau élevé
        if (in_array($riskLevel, ['high', 'critical'])) {
            Log::warning("Action critique détectée", [
                'audit_id' => $auditLog->id,
                'user' => $user?->email,
                'action' => $action,
                'model' => $model ? get_class($model) : null,
                'risk_level' => $riskLevel
            ]);
        }

        return $auditLog;
    }

    /**
     * Audit pour les actions CRUD
     */
    public static function logCrud(string $action, Model $model, ?array $oldValues = null, ?array $newValues = null): AuditLog
    {
        $riskLevel = self::determineRiskLevel('crud', $action, $model);

        return self::log(
            'crud',
            $action,
            $model,
            $oldValues,
            $newValues,
            $riskLevel,
            self::generateCrudDescription($action, $model)
        );
    }

    /**
     * Audit pour les connexions/déconnexions
     */
    public static function logAuth(string $action, ?User $user = null, array $metadata = []): AuditLog
    {
        $riskLevel = isset($metadata['failed']) ? 'medium' : 'low';

        return self::log(
            'auth',
            $action,
            $user,
            null,
            null,
            $riskLevel,
            null,
            $metadata
        );
    }

    /**
     * Audit pour les exports
     */
    public static function logExport(string $exportType, array $filters = [], int $recordCount = 0): AuditLog
    {
        return self::log(
            'export',
            'export',
            null,
            null,
            null,
            'medium', // Les exports sont toujours niveau moyen
            "Export {$exportType} - {$recordCount} enregistrements",
            [
                'export_type' => $exportType,
                'filters' => $filters,
                'record_count' => $recordCount
            ]
        );
    }

    /**
     * Audit pour les configurations
     */
    public static function logConfig(string $action, string $key, $oldValue = null, $newValue = null): AuditLog
    {
        return self::log(
            'config',
            $action,
            null,
            $oldValue ? ['value' => $oldValue] : null,
            $newValue ? ['value' => $newValue] : null,
            'high', // Les changements de config sont critiques
            "Configuration {$key} modifiée",
            ['config_key' => $key]
        );
    }

    /**
     * Audit pour les sauvegardes
     */
    public static function logBackup(string $action, array $metadata = []): AuditLog
    {
        return self::log(
            'backup',
            $action,
            null,
            null,
            null,
            'high',
            "Sauvegarde {$action}",
            $metadata
        );
    }

    /**
     * Déterminer si les données sont sensibles
     */
    private static function isSensitiveData(string $eventType, string $action, ?Model $model): bool
    {
        // Types d'événements toujours sensibles
        if (in_array($eventType, ['auth', 'config', 'backup'])) {
            return true;
        }

        // Modèles contenant des données sensibles
        $sensitiveModels = [
            'App\Models\User',
            'App\Models\Parametre'
        ];

        if ($model && in_array(get_class($model), $sensitiveModels)) {
            return true;
        }

        return false;
    }

    /**
     * Filtrer les champs sensibles
     */
    private static function filterSensitiveFields(?array $data): ?array
    {
        if (!$data) return null;

        $sensitiveFields = [
            'password', 'password_confirmation', 'remember_token',
            'email_verified_at', 'two_factor_secret', 'two_factor_recovery_codes'
        ];

        foreach ($sensitiveFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = '[FILTRÉ]';
            }
        }

        return $data;
    }

    /**
     * Déterminer le niveau de risque
     */
    private static function determineRiskLevel(string $eventType, string $action, ?Model $model): string
    {
        // Actions critiques
        if (in_array($action, ['delete', 'force_delete'])) {
            return 'critical';
        }

        // Événements à risque élevé
        if (in_array($eventType, ['config', 'backup'])) {
            return 'high';
        }

        // Modifications sur modèles sensibles
        if ($model && in_array(get_class($model), ['App\Models\User', 'App\Models\Parametre'])) {
            return $action === 'update' ? 'medium' : 'low';
        }

        return 'low';
    }

    /**
     * Générer une description automatique
     */
    private static function generateDescription(string $action, ?Model $model): string
    {
        if (!$model) {
            return ucfirst($action) . ' système';
        }

        $modelName = class_basename(get_class($model));
        return ucfirst($action) . " {$modelName} ID: {$model->id}";
    }

    /**
     * Générer description CRUD spécifique
     */
    private static function generateCrudDescription(string $action, Model $model): string
    {
        $modelName = class_basename(get_class($model));

        return match($action) {
            'create' => "Création d'un nouveau {$modelName}",
            'update' => "Modification du {$modelName} ID: {$model->id}",
            'delete' => "Suppression du {$modelName} ID: {$model->id}",
            'view' => "Consultation du {$modelName} ID: {$model->id}",
            default => "Action {$action} sur {$modelName} ID: {$model->id}"
        };
    }

    /**
     * Obtenir les statistiques d'audit
     */
    public static function getStats(int $days = 30): array
    {
        $startDate = now()->subDays($days);

        return [
            'total_events' => AuditLog::where('created_at', '>=', $startDate)->count(),
            'by_risk_level' => AuditLog::where('created_at', '>=', $startDate)
                ->selectRaw('risk_level, COUNT(*) as count')
                ->groupBy('risk_level')
                ->pluck('count', 'risk_level')
                ->toArray(),
            'by_event_type' => AuditLog::where('created_at', '>=', $startDate)
                ->selectRaw('event_type, COUNT(*) as count')
                ->groupBy('event_type')
                ->pluck('count', 'event_type')
                ->toArray(),
            'critical_events' => AuditLog::where('created_at', '>=', $startDate)
                ->where('risk_level', 'critical')
                ->count(),
            'unique_users' => AuditLog::where('created_at', '>=', $startDate)
                ->distinct('user_id')
                ->count('user_id')
        ];
    }

    /**
     * Nettoyer les anciens logs d'audit
     */
    public static function cleanup(int $keepDays = 365): int
    {
        $cutoffDate = now()->subDays($keepDays);

        $deleted = AuditLog::where('created_at', '<', $cutoffDate)
            ->where('risk_level', '!=', 'critical') // Garder les événements critiques
            ->delete();

        if ($deleted > 0) {
            self::log(
                'system',
                'cleanup',
                null,
                null,
                null,
                'medium',
                "Nettoyage des logs d'audit: {$deleted} entrées supprimées",
                ['deleted_count' => $deleted, 'cutoff_date' => $cutoffDate]
            );
        }

        return $deleted;
    }
}
