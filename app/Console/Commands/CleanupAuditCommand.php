<?php

namespace App\Console\Commands;

use App\Services\AuditService;
use Illuminate\Console\Command;

class CleanupAuditCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'audit:cleanup
                            {--days=365 : Nombre de jours à conserver}
                            {--dry-run : Simulation sans suppression réelle}
                            {--force : Forcer le nettoyage sans confirmation}';

    /**
     * The console command description.
     */
    protected $description = 'Nettoie les anciens logs d\'audit tout en conservant les événements critiques';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $days = (int) $this->option('days');
        $dryRun = $this->option('dry-run');
        $force = $this->option('force');

        $this->info('🧹 Nettoyage des logs d\'audit');
        $this->info("📅 Conservation: {$days} jours");

        if ($dryRun) {
            $this->warn('🔍 Mode simulation - Aucune suppression réelle');
        }

        if (!$force && !$dryRun) {
            if (!$this->confirm('Êtes-vous sûr de vouloir supprimer les anciens logs d\'audit ?')) {
                $this->info('❌ Opération annulée');
                return self::SUCCESS;
            }
        }

        try {
            if ($dryRun) {
                // Simulation
                $cutoffDate = now()->subDays($days);
                $count = \App\Models\AuditLog::where('created_at', '<', $cutoffDate)
                    ->where('risk_level', '!=', 'critical')
                    ->count();

                $this->info("📊 {$count} entrée(s) seraient supprimées");
                $this->info('💎 Les événements critiques sont toujours conservés');
            } else {
                // Nettoyage réel
                $deleted = AuditService::cleanup($days);
                $this->info("✅ {$deleted} entrée(s) supprimée(s)");
            }

            return self::SUCCESS;

        } catch (\Exception $e) {
            $this->error('❌ Erreur lors du nettoyage: ' . $e->getMessage());
            return self::FAILURE;
        }
    }
}
