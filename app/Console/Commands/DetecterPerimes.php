<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\PerimeService;
use Illuminate\Console\Command;

class DetecterPerimes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'perimes:detecter
                            {--responsable=1 : ID de l\'utilisateur responsable}
                            {--auto : Traitement automatique après détection}
                            {--force : Forcer la détection même si déjà fait aujourd\'hui}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Détecte et enregistre les lots périmés dans le registre';

    protected PerimeService $perimeService;

    public function __construct(PerimeService $perimeService)
    {
        parent::__construct();
        $this->perimeService = $perimeService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Détection des lots périmés en cours...');
        $this->newLine();

        // Récupérer l'utilisateur responsable
        $responsable = User::find($this->option('responsable'));
        if (!$responsable) {
            $this->error('❌ Utilisateur responsable introuvable (ID: ' . $this->option('responsable') . ')');
            return Command::FAILURE;
        }

        $this->info("👤 Responsable: {$responsable->name}");
        $this->newLine();

        try {
            // Détecter les lots périmés
            $nouveauxRegistres = $this->perimeService->detecterEtEnregistrerLotsPérimes($responsable);

            if ($nouveauxRegistres->isEmpty()) {
                $this->info('✅ Aucun nouveau lot périmé détecté.');
            } else {
                $this->info("🚨 {$nouveauxRegistres->count()} nouveau(x) lot(s) périmé(s) détecté(s):");
                $this->newLine();

                // Tableau des résultats
                $headers = ['Produit', 'Lot', 'Date Péremption', 'Quantité', 'Valeur', 'Action'];
                $rows = [];

                foreach ($nouveauxRegistres as $registre) {
                    $rows[] = [
                        $registre->produit->nom ?? 'N/A',
                        $registre->numero_lot,
                        $registre->date_peremption->format('d/m/Y'),
                        $registre->quantite_perimee,
                        number_format($registre->valeur_perimee, 2, ',', ' ') . ' €',
                        'Mis en quarantaine'
                    ];
                }

                $this->table($headers, $rows);
                $this->newLine();

                $valeurTotale = $nouveauxRegistres->sum('valeur_perimee');
                $this->info("💰 Valeur totale des nouveaux périmés: " . number_format($valeurTotale, 2, ',', ' ') . ' €');
            }

            // Traitement automatique si demandé
            if ($this->option('auto')) {
                $this->newLine();
                $this->info('🤖 Démarrage du traitement automatique...');

                $resultats = $this->perimeService->traiterAutomatiquementLotsPérimes($responsable);

                $this->info("📊 Résultats du traitement automatique:");
                $this->info("   • Lots détectés: {$resultats['lots_detectes']}");
                $this->info("   • Lots en quarantaine: {$resultats['lots_quarantaine']}");
                $this->info("   • Bordereaux créés: {$resultats['bordereaux_crees']}");

                if (!empty($resultats['erreurs'])) {
                    $this->error("⚠️ Erreurs rencontrées:");
                    foreach ($resultats['erreurs'] as $erreur) {
                        $this->error("   • {$erreur}");
                    }
                }
            }

            // Afficher les statistiques générales
            $this->newLine();
            $this->showStatistiques();

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error("❌ Erreur lors de la détection: {$e->getMessage()}");
            return Command::FAILURE;
        }
    }

    /**
     * Affiche les statistiques générales des périmés
     */
    private function showStatistiques()
    {
        $this->info('📊 Statistiques générales:');

        $stats = $this->perimeService->calculerStatistiquesPeriode(
            now()->startOfMonth(),
            now()->endOfMonth()
        );

        $this->info("   • Total périmés ce mois: {$stats['total_enregistrements']}");
        $this->info("   • En attente: {$stats['en_attente']}");
        $this->info("   • En quarantaine: {$stats['en_quarantaine']}");
        $this->info("   • Retournés: {$stats['retournes']}");
        $this->info("   • Détruits: {$stats['detruits']}");
        $this->info("   • Valeur totale: " . number_format($stats['valeur_totale_perimee'], 2, ',', ' ') . ' €');
        $this->info("   • Bordereaux créés: {$stats['bordereaux_crees']}");
        $this->info("   • Bordereaux exécutés: {$stats['bordereaux_executes']}");

        // Rapport des lots proches de l'expiration
        $this->newLine();
        $this->info('⚠️ Lots proches de l\'expiration (30 jours):');

        $rapport = $this->perimeService->genererRapportProchesExpiration(30);

        if ($rapport['total_lots'] > 0) {
            $this->info("   • Total lots: {$rapport['total_lots']}");
            $this->info("   • Valeur: " . number_format($rapport['valeur_totale'], 2, ',', ' ') . ' €');
            $this->info("   • Critique (≤7j): {$rapport['lots_par_urgence']['critique']}");
            $this->info("   • Urgent (8-15j): {$rapport['lots_par_urgence']['urgent']}");
            $this->info("   • Attention (16-30j): {$rapport['lots_par_urgence']['attention']}");
        } else {
            $this->info("   • Aucun lot proche de l'expiration");
        }
    }
}
