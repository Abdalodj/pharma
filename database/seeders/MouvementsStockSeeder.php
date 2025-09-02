<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MouvementStock;
use App\Models\Lot;
use App\Models\User;
use Carbon\Carbon;

class MouvementsStockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lots = Lot::all();
        $users = User::all();

        if ($lots->isEmpty() || $users->isEmpty()) {
            $this->command->info('Veuillez d\'abord exécuter les seeders pour les lots et utilisateurs');
            return;
        }

        $mouvements = [];

        // Créer des mouvements d'entrée pour chaque lot
        foreach ($lots as $lot) {
            // Mouvement d'entrée (réception du lot)
            $mouvements[] = [
                'lot_id' => $lot->id,
                'type_mouvement' => 'entree',
                'quantite' => $lot->quantite_initiale,
                'motif' => 'Reception lot ' . $lot->numero_lot,
                'user_id' => $users->random()->id,
                'date_mouvement' => $lot->date_reception,
                'created_at' => $lot->date_reception,
                'updated_at' => $lot->date_reception,
            ];

            // Créer quelques mouvements de sortie pour les lots avec stock réduit
            if ($lot->quantite_actuelle < $lot->quantite_initiale) {
                $quantite_sortie = $lot->quantite_initiale - $lot->quantite_actuelle;

                // Diviser en plusieurs sorties si la quantité est importante
                if ($quantite_sortie > 20) {
                    $nb_sorties = rand(2, 4);
                    $quantite_par_sortie = intval($quantite_sortie / $nb_sorties);

                    for ($i = 0; $i < $nb_sorties; $i++) {
                        $date_sortie = Carbon::parse($lot->date_reception)->addDays(rand(1, 30));
                        $mouvements[] = [
                            'lot_id' => $lot->id,
                            'type_mouvement' => 'sortie',
                            'quantite' => -$quantite_par_sortie, // Négatif pour les sorties
                            'motif' => 'Vente en pharmacie',
                            'user_id' => $users->random()->id,
                            'date_mouvement' => $date_sortie,
                            'created_at' => $date_sortie,
                            'updated_at' => $date_sortie,
                        ];
                    }

                    // Ajouter le reste si nécessaire
                    $reste = $quantite_sortie - ($quantite_par_sortie * $nb_sorties);
                    if ($reste > 0) {
                        $date_sortie = Carbon::parse($lot->date_reception)->addDays(rand(1, 30));
                        $mouvements[] = [
                            'lot_id' => $lot->id,
                            'type_mouvement' => 'sortie',
                            'quantite' => -$reste, // Négatif pour les sorties
                            'motif' => 'Vente en pharmacie',
                            'user_id' => $users->random()->id,
                            'date_mouvement' => $date_sortie,
                            'created_at' => $date_sortie,
                            'updated_at' => $date_sortie,
                        ];
                    }
                } else {
                    // Une seule sortie
                    $date_sortie = Carbon::parse($lot->date_reception)->addDays(rand(1, 30));
                    $mouvements[] = [
                        'lot_id' => $lot->id,
                        'type_mouvement' => 'sortie',
                        'quantite' => -$quantite_sortie, // Négatif pour les sorties
                        'motif' => 'Vente en pharmacie',
                        'user_id' => $users->random()->id,
                        'date_mouvement' => $date_sortie,
                        'created_at' => $date_sortie,
                        'updated_at' => $date_sortie,
                    ];
                }
            }

            // Ajouter des mouvements spéciaux selon le statut
            if ($lot->statut === 'quarantaine') {
                $mouvements[] = [
                    'lot_id' => $lot->id,
                    'type_mouvement' => 'ajustement',
                    'quantite' => 0,
                    'motif' => 'Mise en quarantaine - contrôle qualité',
                    'user_id' => $users->where('role', 'gerante')->first()->id,
                    'date_mouvement' => Carbon::parse($lot->created_at)->addDays(1),
                    'created_at' => Carbon::parse($lot->created_at)->addDays(1),
                    'updated_at' => Carbon::parse($lot->created_at)->addDays(1),
                ];
            }

            if ($lot->statut === 'retourne') {
                $mouvements[] = [
                    'lot_id' => $lot->id,
                    'type_mouvement' => 'retour',
                    'quantite' => -$lot->quantite_initiale,
                    'motif' => 'Retour fournisseur - expiration proche',
                    'user_id' => $users->where('role', 'gerante')->first()->id,
                    'date_mouvement' => Carbon::now()->subWeeks(1),
                    'created_at' => Carbon::now()->subWeeks(1),
                    'updated_at' => Carbon::now()->subWeeks(1),
                ];
            }

            if ($lot->statut === 'detruit') {
                $mouvements[] = [
                    'lot_id' => $lot->id,
                    'type_mouvement' => 'peremption',
                    'quantite' => -$lot->quantite_initiale,
                    'motif' => 'Destruction réglementaire - produit expiré',
                    'user_id' => $users->where('role', 'gerante')->first()->id,
                    'date_mouvement' => Carbon::now()->subWeeks(2),
                    'created_at' => Carbon::now()->subWeeks(2),
                    'updated_at' => Carbon::now()->subWeeks(2),
                ];
            }
        }

        // Insérer tous les mouvements
        foreach ($mouvements as $mouvement) {
            MouvementStock::create($mouvement);
        }

        $this->command->info(count($mouvements) . ' mouvements de stock créés avec succès');
    }
}
