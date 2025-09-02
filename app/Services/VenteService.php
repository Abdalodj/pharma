<?php

namespace App\Services;

use App\Models\Produit;
use App\Models\Lot;
use App\Models\MouvementStock;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VenteService
{
    /**
     * Simule une vente pour vérifier la disponibilité selon FEFO
     *
     * @param array $produits [['id' => int, 'quantite' => int], ...]
     * @return array
     */
    public function simulerVente(array $produits): array
    {
        $simulation = [];

        foreach ($produits as $item) {
            $produit = Produit::with(['lots' => function($query) {
                $query->where('statut', 'valide')
                      ->where('quantite_actuelle', '>', 0)
                      ->where('date_peremption', '>', now())
                      ->orderBy('date_peremption', 'asc');
            }])->find($item['id']);

            if (!$produit) {
                continue;
            }

            $quantiteDemandee = $item['quantite'];
            $lots = $produit->lots;
            $quantiteDisponible = 0;
            $lotsUtilises = [];

            foreach ($lots as $lot) {
                if ($quantiteDisponible >= $quantiteDemandee) break;

                $quantiteAPrendre = min(
                    $lot->quantite_actuelle,
                    $quantiteDemandee - $quantiteDisponible
                );

                $lotsUtilises[] = [
                    'lot' => $lot,
                    'quantite' => $quantiteAPrendre,
                    'prix_unitaire' => $produit->prix_vente,
                    'total' => $quantiteAPrendre * $produit->prix_vente
                ];

                $quantiteDisponible += $quantiteAPrendre;
            }

            $simulation[] = [
                'produit' => $produit,
                'quantite_demandee' => $quantiteDemandee,
                'quantite_disponible' => $quantiteDisponible,
                'possible' => $quantiteDisponible >= $quantiteDemandee,
                'lots_utilises' => $lotsUtilises,
                'total' => array_sum(array_column($lotsUtilises, 'total'))
            ];
        }

        return $simulation;
    }

    /**
     * Obtient les lots qui seront utilisés pour une vente donnée (logique FEFO)
     *
     * @param int $produitId
     * @param int $quantite
     * @return array
     */
    public function getLotsFefo(int $produitId, int $quantite): array
    {
        $produit = Produit::with(['lots' => function($query) {
            $query->where('statut', 'valide')
                  ->where('quantite_actuelle', '>', 0)
                  ->where('date_peremption', '>', now())
                  ->orderBy('date_peremption', 'asc');
        }])->find($produitId);

        if (!$produit) {
            return [];
        }

        $lots = $produit->lots;
        $quantiteRestante = $quantite;
        $lotsSelectionnes = [];

        foreach ($lots as $lot) {
            if ($quantiteRestante <= 0) break;

            $quantiteAPrendre = min($lot->quantite_actuelle, $quantiteRestante);

            $lotsSelectionnes[] = [
                'lot' => $lot,
                'quantite' => $quantiteAPrendre,
                'jours_avant_expiration' => $lot->jours_restants,
                'peremption' => $lot->date_peremption->format('d/m/Y')
            ];

            $quantiteRestante -= $quantiteAPrendre;
        }

        return [
            'lots' => $lotsSelectionnes,
            'quantite_possible' => $quantite - $quantiteRestante,
            'stock_suffisant' => $quantiteRestante <= 0
        ];
    }

    /**
     * Vérifie les alertes de stock après une vente
     *
     * @param Produit $produit
     * @return array
     */
    public function verifierAlertes(Produit $produit): array
    {
        $alertes = [];

        // Stock bas
        if ($produit->stock_bas) {
            $alertes[] = [
                'type' => 'stock_bas',
                'message' => "Stock bas pour {$produit->nom} ({$produit->stock_total} restant, seuil: {$produit->seuil_minimum})"
            ];
        }

        // Lots proches de l'expiration
        $lotsProchesExpiration = $produit->lots()
            ->where('statut', 'valide')
            ->where('quantite_actuelle', '>', 0)
            ->where('date_peremption', '<=', now()->addDays(30))
            ->where('date_peremption', '>', now())
            ->get();

        if ($lotsProchesExpiration->count() > 0) {
            $alertes[] = [
                'type' => 'expiration_proche',
                'message' => "{$lotsProchesExpiration->count()} lot(s) de {$produit->nom} expire(nt) dans les 30 jours",
                'lots' => $lotsProchesExpiration
            ];
        }

        return $alertes;
    }

    /**
     * Calcule le total d'une vente
     *
     * @param array $produits
     * @return array
     */
    public function calculerTotal(array $produits): array
    {
        $totalHT = 0;
        $quantiteTotale = 0;
        $details = [];

        foreach ($produits as $item) {
            $produit = Produit::find($item['id']);
            if (!$produit) continue;

            $quantite = $item['quantite'];
            $sousTotal = $quantite * $produit->prix_vente;

            $details[] = [
                'produit' => $produit->nom,
                'quantite' => $quantite,
                'prix_unitaire' => $produit->prix_vente,
                'sous_total' => $sousTotal
            ];

            $totalHT += $sousTotal;
            $quantiteTotale += $quantite;
        }

        return [
            'details' => $details,
            'quantite_totale' => $quantiteTotale,
            'total_ht' => $totalHT,
            'tva' => 0, // À implémenter si nécessaire
            'total_ttc' => $totalHT
        ];
    }
}
