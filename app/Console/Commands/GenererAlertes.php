<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AlertService;
use Carbon\Carbon;

class GenererAlertes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'alertes:generer
                            {--type=* : Types d\'alertes à générer (peremption, stock_bas, produits_expires, quarantaine)}
                            {--force : Force la génération même si récemment exécutée}
                            {--silent : Mode silencieux}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Génère automatiquement toutes les alertes (péremption, stock bas, expirés, quarantaine)';

    /**
     * Service des alertes
     */
    protected AlertService $alertService;

    /**
     * Create a new command instance.
     */
    public function __construct()
    {
        parent::__construct();
        $this->alertService = app(AlertService::class);
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (!$this->option('silent')) {
            $this->info('🚀 Démarrage de la génération automatique des alertes...');
            $this->info('📅 ' . Carbon::now()->format('d/m/Y H:i:s'));
        }

        try {
            // Vérifier si on force l'exécution ou si c'est nécessaire
            if (!$this->option('force') && $this->generationRecenteExiste()) {
                $this->warn('⚠️  Génération récente détectée. Utilisez --force pour forcer l\'exécution.');
                return Command::SUCCESS;
            }

            $typesChoisis = $this->option('type');

            if (empty($typesChoisis)) {
                // Génération complète
                $stats = $this->alertService->genererToutesLesAlertes();
                $this->afficherResultatsComplets($stats);
            } else {
                // Génération sélective
                $stats = $this->genererAlertesSelectif($typesChoisis);
                $this->afficherResultatsSelectifs($stats, $typesChoisis);
            }

            // Nettoyage automatique des anciennes alertes
            if (!$this->option('silent')) {
                $this->info('🧹 Nettoyage des anciennes alertes...');
            }

            $supprimees = $this->alertService->nettoyerAnciennesAlertes(30);

            if (!$this->option('silent') && $supprimees > 0) {
                $this->info("   ✅ {$supprimees} ancienne(s) alerte(s) supprimée(s)");
            }

            // Enregistrer l'heure de dernière exécution
            $this->enregistrerDerniereExecution();

            if (!$this->option('silent')) {
                $this->newLine();
                $this->info('✅ Génération terminée avec succès !');

                // Afficher un résumé des alertes actives
                $resumeAlertes = $this->alertService->getResumeAlertes();
                $this->afficherResumeAlertes($resumeAlertes);
            }

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('❌ Erreur lors de la génération des alertes:');
            $this->error($e->getMessage());

            if (!$this->option('silent')) {
                $this->error('Stack trace:');
                $this->error($e->getTraceAsString());
            }

            return Command::FAILURE;
        }
    }

    /**
     * Génère les alertes de manière sélective
     */
    private function genererAlertesSelectif(array $types): array
    {
        $stats = [];

        foreach ($types as $type) {
            switch ($type) {
                case 'peremption':
                    if (!$this->option('silent')) {
                        $this->info('📅 Génération des alertes de péremption...');
                    }
                    $stats['peremption'] = $this->alertService->genererAlertesPeremption();
                    break;

                case 'stock_bas':
                    if (!$this->option('silent')) {
                        $this->info('📦 Génération des alertes de stock bas...');
                    }
                    $stats['stock_bas'] = $this->alertService->genererAlertesStockBas();
                    break;

                case 'produits_expires':
                    if (!$this->option('silent')) {
                        $this->info('💀 Génération des alertes de produits expirés...');
                    }
                    $stats['produits_expires'] = $this->alertService->genererAlertesProduitExpires();
                    break;

                case 'quarantaine':
                    if (!$this->option('silent')) {
                        $this->info('🚫 Génération des alertes de quarantaine...');
                    }
                    $stats['quarantaine'] = $this->alertService->genererAlertesQuarantaine();
                    break;

                default:
                    $this->warn("⚠️  Type d'alerte inconnu: {$type}");
                    break;
            }
        }

        return $stats;
    }

    /**
     * Affiche les résultats de la génération complète
     */
    private function afficherResultatsComplets(array $stats): void
    {
        if ($this->option('silent')) return;

        $this->newLine();
        $this->info('📊 RÉSULTATS DE LA GÉNÉRATION:');
        $this->table(
            ['Type d\'alerte', 'Nouvelles', 'Mises à jour'],
            [
                ['📅 Péremption', $stats['peremption']['nouvelles'], $stats['peremption']['mises_a_jour']],
                ['📦 Stock bas', $stats['stock_bas']['nouvelles'], $stats['stock_bas']['mises_a_jour']],
                ['💀 Produits expirés', $stats['produits_expires']['nouvelles'], $stats['produits_expires']['mises_a_jour']],
                ['🚫 Quarantaine', $stats['quarantaine']['nouvelles'], $stats['quarantaine']['mises_a_jour']],
                ['---', '---', '---'],
                ['🎯 TOTAL', $stats['total_genere'], $stats['total_maj']]
            ]
        );
    }

    /**
     * Affiche les résultats de la génération sélective
     */
    private function afficherResultatsSelectifs(array $stats, array $types): void
    {
        if ($this->option('silent')) return;

        $this->newLine();
        $this->info('📊 RÉSULTATS DE LA GÉNÉRATION SÉLECTIVE:');

        $tableData = [];
        $totalNouvelles = 0;
        $totalMAJ = 0;

        foreach ($types as $type) {
            if (isset($stats[$type])) {
                $icon = match($type) {
                    'peremption' => '📅',
                    'stock_bas' => '📦',
                    'produits_expires' => '💀',
                    'quarantaine' => '🚫',
                    default => '⚠️'
                };

                $tableData[] = [
                    $icon . ' ' . ucfirst(str_replace('_', ' ', $type)),
                    $stats[$type]['nouvelles'],
                    $stats[$type]['mises_a_jour']
                ];

                $totalNouvelles += $stats[$type]['nouvelles'];
                $totalMAJ += $stats[$type]['mises_a_jour'];
            }
        }

        $tableData[] = ['---', '---', '---'];
        $tableData[] = ['🎯 TOTAL', $totalNouvelles, $totalMAJ];

        $this->table(['Type d\'alerte', 'Nouvelles', 'Mises à jour'], $tableData);
    }

    /**
     * Affiche le résumé des alertes actives
     */
    private function afficherResumeAlertes(array $resume): void
    {
        $stats = $resume['statistiques'];

        $this->newLine();
        $this->info('📋 ÉTAT ACTUEL DES ALERTES:');

        // Alertes par urgence
        $urgenceData = [
            ['🔴 Critiques', $stats['par_urgence']['critical']],
            ['🟠 Urgentes', $stats['par_urgence']['danger']],
            ['🟡 Attention', $stats['par_urgence']['warning']],
            ['🔵 Info', $stats['par_urgence']['info']]
        ];

        $this->table(['Niveau', 'Nombre'], $urgenceData);

        // Alertes critiques détaillées
        if (!empty($resume['alertes_critiques'])) {
            $this->newLine();
            $this->error('🚨 ALERTES CRITIQUES À TRAITER:');

            foreach ($resume['alertes_critiques'] as $alerte) {
                $this->line("   • {$alerte->icone_type} {$alerte->titre}");
            }
        }

        if ($resume['necessiteAction']) {
            $this->newLine();
            $this->warn('⚠️  ACTION REQUISE: Des alertes critiques nécessitent une intervention immédiate!');
        }
    }

    /**
     * Vérifie si une génération récente existe
     */
    private function generationRecenteExiste(): bool
    {
        $cacheFile = storage_path('app/alertes_derniere_execution.txt');

        if (!file_exists($cacheFile)) {
            return false;
        }

        $derniereExecution = Carbon::createFromFormat('Y-m-d H:i:s', file_get_contents($cacheFile));

        // Considérer comme récent si < 1 heure
        return $derniereExecution->isAfter(Carbon::now()->subHour());
    }

    /**
     * Enregistre l'heure de dernière exécution
     */
    private function enregistrerDerniereExecution(): void
    {
        $cacheFile = storage_path('app/alertes_derniere_execution.txt');
        file_put_contents($cacheFile, Carbon::now()->format('Y-m-d H:i:s'));
    }
}
