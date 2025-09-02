<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Lot;
use App\Models\Produit;
use App\Models\Fournisseur;
use Carbon\Carbon;

class LotsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $produits = Produit::all();
        $fournisseurs = Fournisseur::all();

        if ($produits->isEmpty() || $fournisseurs->isEmpty()) {
            $this->command->info('Veuillez d\'abord exécuter les seeders pour les produits et fournisseurs');
            return;
        }

        $lots = [
            // Lots valides
            [
                'numero_lot' => 'LOT001-2024',
                'produit_id' => $produits->random()->id,
                'fournisseur_id' => $fournisseurs->random()->id,
                'quantite_initiale' => 100,
                'quantite_actuelle' => 75,
                'prix_achat_unitaire' => 15.50,
                'date_reception' => Carbon::now()->subMonths(2),
                'date_peremption' => Carbon::now()->addMonths(18),
                'statut' => 'valide',
                'created_at' => Carbon::now()->subMonths(1),
            ],
            [
                'numero_lot' => 'LOT002-2024',
                'produit_id' => $produits->random()->id,
                'fournisseur_id' => $fournisseurs->random()->id,
                'quantite_initiale' => 200,
                'quantite_actuelle' => 200,
                'prix_achat_unitaire' => 8.75,
                'date_reception' => Carbon::now()->subMonth(),
                'date_peremption' => Carbon::now()->addMonths(24),
                'statut' => 'valide',
                'created_at' => Carbon::now()->subWeeks(2),
            ],
            [
                'numero_lot' => 'LOT003-2024',
                'produit_id' => $produits->random()->id,
                'fournisseur_id' => $fournisseurs->random()->id,
                'quantite_initiale' => 50,
                'quantite_actuelle' => 30,
                'prix_achat_unitaire' => 25.00,
                'date_reception' => Carbon::now()->subMonths(6),
                'date_peremption' => Carbon::now()->addMonths(6),
                'statut' => 'valide',
                'created_at' => Carbon::now()->subMonths(2),
            ],
            // Lots proche expiration
            [
                'numero_lot' => 'LOT004-2023',
                'produit_id' => $produits->random()->id,
                'fournisseur_id' => $fournisseurs->random()->id,
                'quantite_initiale' => 80,
                'quantite_actuelle' => 15,
                'prix_achat_unitaire' => 12.30,
                'date_reception' => Carbon::now()->subMonths(10),
                'date_peremption' => Carbon::now()->addMonth(),
                'statut' => 'valide',
                'created_at' => Carbon::now()->subMonths(8),
            ],
            [
                'numero_lot' => 'LOT005-2023',
                'produit_id' => $produits->random()->id,
                'fournisseur_id' => $fournisseurs->random()->id,
                'quantite_initiale' => 120,
                'quantite_actuelle' => 45,
                'prix_achat_unitaire' => 18.90,
                'date_reception' => Carbon::now()->subMonths(8),
                'date_peremption' => Carbon::now()->addWeeks(3),
                'statut' => 'valide',
                'created_at' => Carbon::now()->subMonths(6),
            ],
            // Lots en quarantaine
            [
                'numero_lot' => 'LOT006-2024',
                'produit_id' => $produits->random()->id,
                'fournisseur_id' => $fournisseurs->random()->id,
                'quantite_initiale' => 150,
                'quantite_actuelle' => 150,
                'prix_achat_unitaire' => 11.25,
                'date_reception' => Carbon::now()->subDays(15),
                'date_peremption' => Carbon::now()->addMonths(20),
                'statut' => 'quarantaine',
                'notes' => 'Contrôle qualité en cours',
                'created_at' => Carbon::now()->subDays(10),
            ],
            // Lot retourné
            [
                'numero_lot' => 'LOT007-2023',
                'produit_id' => $produits->random()->id,
                'fournisseur_id' => $fournisseurs->random()->id,
                'quantite_initiale' => 60,
                'quantite_actuelle' => 0,
                'prix_achat_unitaire' => 22.50,
                'date_reception' => Carbon::now()->subMonths(15),
                'date_peremption' => Carbon::now()->subWeeks(2),
                'statut' => 'retourne',
                'notes' => 'Retourné au fournisseur - expiration proche',
                'created_at' => Carbon::now()->subMonths(12),
            ],
            // Lot détruit
            [
                'numero_lot' => 'LOT008-2023',
                'produit_id' => $produits->random()->id,
                'fournisseur_id' => $fournisseurs->random()->id,
                'quantite_initiale' => 40,
                'quantite_actuelle' => 0,
                'prix_achat_unitaire' => 35.75,
                'date_reception' => Carbon::now()->subMonths(18),
                'date_peremption' => Carbon::now()->subMonths(2),
                'statut' => 'detruit',
                'notes' => 'Destruction réglementaire - expiration',
                'created_at' => Carbon::now()->subMonths(15),
            ],
        ];

        foreach ($lots as $lotData) {
            Lot::create($lotData);
        }

        $this->command->info('8 lots créés avec succès avec différents statuts');
    }
}
