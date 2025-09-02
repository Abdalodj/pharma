<?php

namespace App\Services;

use App\Models\Parametre;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use ZipArchive;

class BackupService
{
    private ParametreService $parametreService;

    public function __construct(ParametreService $parametreService)
    {
        $this->parametreService = $parametreService;
    }

    /**
     * Effectuer une sauvegarde complète
     */
    public function createFullBackup(): array
    {
        try {
            AuditService::logBackup('started', ['type' => 'full']);

            $timestamp = now()->format('Y-m-d_H-i-s');
            $backupName = "backup_complet_{$timestamp}";

            // Créer le dossier de sauvegarde
            $backupPath = "backups/{$backupName}";
            Storage::makeDirectory($backupPath);

            $results = [
                'name' => $backupName,
                'timestamp' => $timestamp,
                'components' => []
            ];

            // 1. Sauvegarde de la base de données
            $dbResult = $this->backupDatabase($backupPath);
            $results['components']['database'] = $dbResult;

            // 2. Sauvegarde des fichiers de configuration
            $configResult = $this->backupConfiguration($backupPath);
            $results['components']['configuration'] = $configResult;

            // 3. Sauvegarde des logs
            $logsResult = $this->backupLogs($backupPath);
            $results['components']['logs'] = $logsResult;

            // 4. Sauvegarde des uploads (si existants)
            $uploadsResult = $this->backupUploads($backupPath);
            $results['components']['uploads'] = $uploadsResult;

            // 5. Créer l'archive ZIP
            $zipResult = $this->createZipArchive($backupPath, $backupName);
            $results['archive'] = $zipResult;

            // 6. Nettoyer le dossier temporaire
            $this->cleanupTempFiles($backupPath);

            // 7. Calculer la taille et vérifier l'intégrité
            $results['size'] = Storage::size("backups/{$backupName}.zip");
            $results['hash'] = hash_file('sha256', Storage::path("backups/{$backupName}.zip"));

            // 8. Enregistrer les métadonnées
            $this->saveBackupMetadata($results);

            AuditService::logBackup('completed', [
                'backup_name' => $backupName,
                'size' => $results['size'],
                'components' => array_keys($results['components'])
            ]);

            return $results;

        } catch (\Exception $e) {
            Log::error("Erreur lors de la sauvegarde: " . $e->getMessage());

            AuditService::logBackup('failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw $e;
        }
    }

    /**
     * Sauvegarde de la base de données
     */
    private function backupDatabase(string $backupPath): array
    {
        $dbFile = database_path('database.sqlite');
        $backupFile = "{$backupPath}/database.sqlite";

        if (file_exists($dbFile)) {
            Storage::put($backupFile, file_get_contents($dbFile));

            return [
                'success' => true,
                'file' => 'database.sqlite',
                'size' => Storage::size($backupFile)
            ];
        }

        return ['success' => false, 'error' => 'Base de données non trouvée'];
    }

    /**
     * Sauvegarde des fichiers de configuration
     */
    private function backupConfiguration(string $backupPath): array
    {
        $configFiles = [
            '.env' => base_path('.env'),
            'config/app.php' => config_path('app.php'),
            'config/database.php' => config_path('database.php'),
            'routes/web.php' => base_path('routes/web.php'),
        ];

        $savedFiles = [];

        foreach ($configFiles as $name => $path) {
            if (file_exists($path)) {
                $backupFile = "{$backupPath}/config_{$name}";
                Storage::put($backupFile, file_get_contents($path));
                $savedFiles[] = $name;
            }
        }

        return [
            'success' => true,
            'files' => $savedFiles,
            'count' => count($savedFiles)
        ];
    }

    /**
     * Sauvegarde des logs
     */
    private function backupLogs(string $backupPath): array
    {
        $logPath = storage_path('logs');
        $savedLogs = [];

        if (is_dir($logPath)) {
            $logFiles = glob($logPath . '/*.log');

            foreach ($logFiles as $logFile) {
                $fileName = basename($logFile);
                $backupFile = "{$backupPath}/logs_{$fileName}";
                Storage::put($backupFile, file_get_contents($logFile));
                $savedLogs[] = $fileName;
            }
        }

        return [
            'success' => true,
            'files' => $savedLogs,
            'count' => count($savedLogs)
        ];
    }

    /**
     * Sauvegarde des fichiers uploadés
     */
    private function backupUploads(string $backupPath): array
    {
        $uploadsPath = storage_path('app/public');
        $savedFiles = [];

        if (is_dir($uploadsPath)) {
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($uploadsPath)
            );

            foreach ($iterator as $file) {
                if ($file->isFile()) {
                    $relativePath = str_replace($uploadsPath . '/', '', $file->getPathname());
                    $backupFile = "{$backupPath}/uploads_{$relativePath}";

                    Storage::put($backupFile, file_get_contents($file->getPathname()));
                    $savedFiles[] = $relativePath;
                }
            }
        }

        return [
            'success' => true,
            'files' => $savedFiles,
            'count' => count($savedFiles)
        ];
    }

    /**
     * Créer une archive ZIP
     */
    private function createZipArchive(string $backupPath, string $backupName): array
    {
        $zipPath = Storage::path("backups/{$backupName}.zip");
        $zip = new ZipArchive();

        if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {
            $files = Storage::allFiles($backupPath);

            foreach ($files as $file) {
                $filePath = Storage::path($file);
                $relativePath = str_replace("{$backupPath}/", '', $file);
                $zip->addFile($filePath, $relativePath);
            }

            $zip->close();

            return [
                'success' => true,
                'file' => "{$backupName}.zip",
                'path' => $zipPath
            ];
        }

        return ['success' => false, 'error' => 'Impossible de créer l\'archive ZIP'];
    }

    /**
     * Nettoyer les fichiers temporaires
     */
    private function cleanupTempFiles(string $backupPath): void
    {
        Storage::deleteDirectory($backupPath);
    }

    /**
     * Sauvegarder les métadonnées de sauvegarde
     */
    private function saveBackupMetadata(array $backupData): void
    {
        $metadata = [
            'created_at' => now()->toISOString(),
            'name' => $backupData['name'],
            'size' => $backupData['size'],
            'hash' => $backupData['hash'],
            'components' => $backupData['components'],
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'app_env' => config('app.env')
        ];

        Storage::put("backups/{$backupData['name']}_metadata.json", json_encode($metadata, JSON_PRETTY_PRINT));
    }

    /**
     * Restaurer une sauvegarde
     */
    public function restoreBackup(string $backupName): array
    {
        try {
            AuditService::logBackup('restore_started', ['backup_name' => $backupName]);

            $zipPath = "backups/{$backupName}.zip";

            if (!Storage::exists($zipPath)) {
                throw new \Exception("Sauvegarde {$backupName} non trouvée");
            }

            // Créer un dossier temporaire pour l'extraction
            $tempPath = "temp/restore_{$backupName}";
            Storage::makeDirectory($tempPath);

            // Extraire l'archive
            $this->extractZipArchive($zipPath, $tempPath);

            $results = ['restored_components' => []];

            // Restaurer la base de données
            if (Storage::exists("{$tempPath}/database.sqlite")) {
                $this->restoreDatabase($tempPath);
                $results['restored_components'][] = 'database';
            }

            // Restaurer les fichiers de configuration (optionnel et dangereux)
            // Cette partie nécessite une validation manuelle

            AuditService::logBackup('restore_completed', [
                'backup_name' => $backupName,
                'components' => $results['restored_components']
            ]);

            // Nettoyer les fichiers temporaires
            Storage::deleteDirectory($tempPath);

            return $results;

        } catch (\Exception $e) {
            Log::error("Erreur lors de la restauration: " . $e->getMessage());

            AuditService::logBackup('restore_failed', [
                'backup_name' => $backupName,
                'error' => $e->getMessage()
            ]);

            throw $e;
        }
    }

    /**
     * Extraire une archive ZIP
     */
    private function extractZipArchive(string $zipPath, string $extractPath): void
    {
        $zip = new ZipArchive();
        $fullZipPath = Storage::path($zipPath);
        $fullExtractPath = Storage::path($extractPath);

        if ($zip->open($fullZipPath) === TRUE) {
            $zip->extractTo($fullExtractPath);
            $zip->close();
        } else {
            throw new \Exception("Impossible d'extraire l'archive {$zipPath}");
        }
    }

    /**
     * Restaurer la base de données
     */
    private function restoreDatabase(string $tempPath): void
    {
        $backupDbFile = Storage::path("{$tempPath}/database.sqlite");
        $currentDbFile = database_path('database.sqlite');

        if (file_exists($backupDbFile)) {
            // Faire une sauvegarde de la DB actuelle avant restauration
            $backupCurrent = database_path('database_before_restore_' . now()->format('Y-m-d_H-i-s') . '.sqlite');
            copy($currentDbFile, $backupCurrent);

            // Restaurer la DB
            copy($backupDbFile, $currentDbFile);
        }
    }

    /**
     * Lister les sauvegardes disponibles
     */
    public function listBackups(): array
    {
        $backupFiles = Storage::files('backups');
        $backups = [];

        foreach ($backupFiles as $file) {
            if (str_ends_with($file, '.zip')) {
                $name = basename($file, '.zip');
                $metadataFile = "backups/{$name}_metadata.json";

                $backup = [
                    'name' => $name,
                    'file' => $file,
                    'size' => Storage::size($file),
                    'created_at' => Storage::lastModified($file)
                ];

                // Ajouter les métadonnées si disponibles
                if (Storage::exists($metadataFile)) {
                    $metadata = json_decode(Storage::get($metadataFile), true);
                    $backup['metadata'] = $metadata;
                }

                $backups[] = $backup;
            }
        }

        // Trier par date de création (plus récent en premier)
        usort($backups, function($a, $b) {
            return $b['created_at'] <=> $a['created_at'];
        });

        return $backups;
    }

    /**
     * Supprimer une sauvegarde
     */
    public function deleteBackup(string $backupName): bool
    {
        try {
            $zipFile = "backups/{$backupName}.zip";
            $metadataFile = "backups/{$backupName}_metadata.json";

            $deleted = [];

            if (Storage::exists($zipFile)) {
                Storage::delete($zipFile);
                $deleted[] = 'zip';
            }

            if (Storage::exists($metadataFile)) {
                Storage::delete($metadataFile);
                $deleted[] = 'metadata';
            }

            AuditService::logBackup('deleted', [
                'backup_name' => $backupName,
                'deleted_files' => $deleted
            ]);

            return count($deleted) > 0;

        } catch (\Exception $e) {
            Log::error("Erreur lors de la suppression de la sauvegarde: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Nettoyer les anciennes sauvegardes
     */
    public function cleanupOldBackups(): int
    {
        $keepDays = (int) Parametre::get('systeme.backup_retention', 30);
        $cutoffDate = now()->subDays($keepDays)->timestamp;

        $backups = $this->listBackups();
        $deleted = 0;

        foreach ($backups as $backup) {
            if ($backup['created_at'] < $cutoffDate) {
                if ($this->deleteBackup($backup['name'])) {
                    $deleted++;
                }
            }
        }

        if ($deleted > 0) {
            AuditService::logBackup('cleanup', [
                'deleted_count' => $deleted,
                'retention_days' => $keepDays
            ]);
        }

        return $deleted;
    }

    /**
     * Vérifier l'intégrité d'une sauvegarde
     */
    public function verifyBackup(string $backupName): array
    {
        $zipFile = "backups/{$backupName}.zip";
        $metadataFile = "backups/{$backupName}_metadata.json";

        $results = [
            'name' => $backupName,
            'exists' => false,
            'metadata_exists' => false,
            'size' => 0,
            'hash_verified' => false,
            'archive_valid' => false
        ];

        if (Storage::exists($zipFile)) {
            $results['exists'] = true;
            $results['size'] = Storage::size($zipFile);

            // Vérifier l'intégrité de l'archive ZIP
            $zip = new ZipArchive();
            $fullPath = Storage::path($zipFile);

            if ($zip->open($fullPath, ZipArchive::CHECKCONS) === TRUE) {
                $results['archive_valid'] = true;
                $zip->close();
            }

            // Vérifier le hash si métadonnées disponibles
            if (Storage::exists($metadataFile)) {
                $results['metadata_exists'] = true;
                $metadata = json_decode(Storage::get($metadataFile), true);

                if (isset($metadata['hash'])) {
                    $currentHash = hash_file('sha256', $fullPath);
                    $results['hash_verified'] = ($currentHash === $metadata['hash']);
                }
            }
        }

        return $results;
    }

    /**
     * Programmer une sauvegarde automatique
     */
    public function scheduleAutoBackup(): void
    {
        $autoBackupEnabled = (bool) Parametre::get('systeme.backup_auto', false);

        if (!$autoBackupEnabled) {
            return;
        }

        $frequency = Parametre::get('systeme.backup_frequence', 'daily');
        $lastBackup = Parametre::get('systeme.backup_last', null);

        $shouldBackup = false;

        if (!$lastBackup) {
            $shouldBackup = true;
        } else {
            $lastBackupDate = Carbon::parse($lastBackup);

            $shouldBackup = match($frequency) {
                'daily' => $lastBackupDate->addDay()->isPast(),
                'weekly' => $lastBackupDate->addWeek()->isPast(),
                'monthly' => $lastBackupDate->addMonth()->isPast(),
                default => false
            };
        }

        if ($shouldBackup) {
            $this->createFullBackup();

            // Mise à jour du paramètre via le modèle
            $parametre = Parametre::where('cle', 'systeme.backup_last')->first();
            if ($parametre) {
                $parametre->update(['valeur' => now()->toISOString()]);
            }

            $this->cleanupOldBackups();
        }
    }
}
