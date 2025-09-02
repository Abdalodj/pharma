<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use App\Services\AuditService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class AutoBackupCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'backup:auto
                            {--force : Force la création de sauvegarde même si une récente existe}
                            {--cleanup : Nettoyer les anciennes sauvegardes après création}
                            {--verify : Vérifier l\'intégrité de la sauvegarde créée}';

    /**
     * The console command description.
     */
    protected $description = 'Effectue une sauvegarde automatique du système';

    private BackupService $backupService;

    /**
     * Create a new command instance.
     */
    public function __construct()
    {
        parent::__construct();
        $this->backupService = app(BackupService::class);
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('🔄 Démarrage de la sauvegarde automatique...');
        $this->info('📅 ' . now()->format('d/m/Y H:i:s'));

        try {
            // Vérifier si on doit effectuer la sauvegarde
            if (!$this->option('force')) {
                $this->info('🔍 Vérification de la nécessité de sauvegarde...');
                $this->backupService->scheduleAutoBackup();

                // Vérifier si une sauvegarde a été créée
                $backups = $this->backupService->listBackups();
                $latestBackup = $backups[0] ?? null;

                if ($latestBackup && $latestBackup['created_at'] > now()->subHours(1)->timestamp) {
                    $this->info('✅ Sauvegarde automatique effectuée selon la planification');
                } else {
                    $this->warn('⚠️  Aucune sauvegarde automatique nécessaire selon la configuration');
                    return self::SUCCESS;
                }
            } else {
                // Forcer la création d'une sauvegarde
                $this->info('🚀 Création forcée d\'une sauvegarde...');
                $result = $this->backupService->createFullBackup();
                $this->displayBackupResult($result);
            }

            // Nettoyage des anciennes sauvegardes si demandé
            if ($this->option('cleanup')) {
                $this->info('🧹 Nettoyage des anciennes sauvegardes...');
                $deleted = $this->backupService->cleanupOldBackups();
                $this->info("✅ {$deleted} ancienne(s) sauvegarde(s) supprimée(s)");
            }

            // Vérification d'intégrité si demandée
            if ($this->option('verify')) {
                $this->verifyLatestBackup();
            }

            $this->info('✅ Sauvegarde automatique terminée avec succès');
            return self::SUCCESS;

        } catch (\Exception $e) {
            $this->error('❌ Erreur lors de la sauvegarde: ' . $e->getMessage());
            Log::error('Erreur sauvegarde automatique: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            AuditService::logBackup('auto_failed', [
                'error' => $e->getMessage(),
                'command' => $this->signature
            ]);

            return self::FAILURE;
        }
    }

    /**
     * Afficher le résultat de la sauvegarde
     */
    private function displayBackupResult(array $result): void
    {
        $this->info("📦 Sauvegarde créée: {$result['name']}");
        $this->info("📊 Taille: " . $this->formatBytes($result['size']));

        $this->info("🔧 Composants sauvegardés:");
        foreach ($result['components'] as $component => $data) {
            if ($data['success']) {
                $this->line("  ✅ " . ucfirst($component));
                if (isset($data['count'])) {
                    $this->line("     📁 {$data['count']} fichier(s)");
                }
                if (isset($data['size'])) {
                    $this->line("     📊 " . $this->formatBytes($data['size']));
                }
            } else {
                $this->error("  ❌ " . ucfirst($component) . ": " . ($data['error'] ?? 'Erreur inconnue'));
            }
        }

        if (isset($result['archive']['success']) && $result['archive']['success']) {
            $this->info("📋 Archive ZIP créée avec succès");
        }
    }

    /**
     * Vérifier l'intégrité de la dernière sauvegarde
     */
    private function verifyLatestBackup(): void
    {
        $this->info('🔍 Vérification de l\'intégrité de la dernière sauvegarde...');

        $backups = $this->backupService->listBackups();
        $latestBackup = $backups[0] ?? null;

        if (!$latestBackup) {
            $this->warn('⚠️  Aucune sauvegarde trouvée pour vérification');
            return;
        }

        $verification = $this->backupService->verifyBackup($latestBackup['name']);

        $this->info("📦 Vérification de: {$latestBackup['name']}");

        if ($verification['exists']) {
            $this->info("✅ Fichier existe: " . $this->formatBytes($verification['size']));
        } else {
            $this->error("❌ Fichier manquant");
            return;
        }

        if ($verification['archive_valid']) {
            $this->info("✅ Archive ZIP valide");
        } else {
            $this->error("❌ Archive ZIP corrompue");
        }

        if ($verification['metadata_exists']) {
            $this->info("✅ Métadonnées présentes");

            if ($verification['hash_verified']) {
                $this->info("✅ Intégrité vérifiée (hash valide)");
            } else {
                $this->error("❌ Intégrité compromise (hash invalide)");
            }
        } else {
            $this->warn("⚠️  Métadonnées manquantes");
        }

        $isValid = $verification['exists'] && $verification['archive_valid'];
        if ($isValid) {
            $this->info("🎉 Sauvegarde intègre et utilisable");
        } else {
            $this->error("💥 Sauvegarde corrompue ou inutilisable");
        }
    }

    /**
     * Formater la taille en bytes
     */
    private function formatBytes(int $size): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $unitIndex = 0;

        while ($size >= 1024 && $unitIndex < count($units) - 1) {
            $size /= 1024;
            $unitIndex++;
        }

        return round($size, 2) . ' ' . $units[$unitIndex];
    }
}
