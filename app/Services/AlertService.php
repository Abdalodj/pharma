<?php

namespace App\Services;

use App\Models\Produit;
use App\Models\Lot;
use App\Models\Alerte;
use App\Models\User;
use App\Events\AlerteUpdated;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Collection;

class AlertService
{
    /**
     * Génère toutes les alertes automatiquement
     *
     * @return array Statistiques de génération
     */
    public function genererToutesLesAlertes(): array
    {
        $stats = [
            'peremption' => $this->genererAlertesPeremption(),
            'stock_bas' => $this->genererAlertesStockBas(),
            'produits_expires' => $this->genererAlertesProduitExpires(),
            'quarantaine' => $this->genererAlertesQuarantaine()
        ];

        $stats['total_genere'] = array_sum(array_column($stats, 'nouvelles'));
        $stats['total_maj'] = array_sum(array_column($stats, 'mises_a_jour'));

        Log::info('Génération automatique des alertes terminée', $stats);

        return $stats;
    }

    /**
     * Génère les alertes de péremption (J-90, J-60, J-30)
     *
     * @return array
     */
    public function genererAlertesPeremption(): array
    {
        $nouvelles = 0;
        $misesAJour = 0;
        $paliers = [90, 60, 30];

        foreach ($paliers as $jours) {
            $dateLimit = Carbon::now()->addDays($jours);

            $lots = Lot::with('produit')
                ->where('quantite_actuelle', '>', 0)
                ->where('statut', 'valide')
                ->where('date_peremption', '<=', $dateLimit)
                ->where('date_peremption', '>', Carbon::now())
                ->get();

            foreach ($lots as $lot) {
                $joursRestants = Carbon::now()->diffInDays($lot->date_peremption, false);

                // Vérifier s'il faut créer/mettre à jour l'alerte pour ce palier
                if ($joursRestants <= $jours) {
                    $alerte = $this->creerOuMettreAJourAlertePeremption($lot, $joursRestants);

                    if ($alerte->wasRecentlyCreated) {
                        $nouvelles++;
                    } else {
                        $misesAJour++;
                    }
                }
            }
        }

        return ['nouvelles' => $nouvelles, 'mises_a_jour' => $misesAJour];
    }

    /**
     * Génère les alertes de stock bas
     *
     * @return array
     */
    public function genererAlertesStockBas(): array
    {
        $nouvelles = 0;
        $misesAJour = 0;

        $produits = Produit::with('lots')->get();

        foreach ($produits as $produit) {
            $stockTotal = $produit->lots()
                ->where('statut', 'valide')
                ->sum('quantite_actuelle');

            if ($stockTotal <= $produit->seuil_minimum && $stockTotal >= 0) {
                $alerte = $this->creerOuMettreAJourAlerteStockBas($produit, $stockTotal);

                if ($alerte->wasRecentlyCreated) {
                    $nouvelles++;
                } else {
                    $misesAJour++;
                }
            } else {
                // Désactiver les alertes de stock bas si le stock est redevenu suffisant
                $this->desactiverAlertesStockBas($produit);
            }
        }

        return ['nouvelles' => $nouvelles, 'mises_a_jour' => $misesAJour];
    }

    /**
     * Génère les alertes pour produits expirés
     *
     * @return array
     */
    public function genererAlertesProduitExpires(): array
    {
        $nouvelles = 0;
        $misesAJour = 0;

        $lotsExpires = Lot::with('produit')
            ->where('quantite_actuelle', '>', 0)
            ->where('statut', 'valide')
            ->where('date_peremption', '<', Carbon::now())
            ->get();

        foreach ($lotsExpires as $lot) {
            $alerte = $this->creerOuMettreAJourAlerteProduitExpire($lot);

            if ($alerte->wasRecentlyCreated) {
                $nouvelles++;
            } else {
                $misesAJour++;
            }
        }

        return ['nouvelles' => $nouvelles, 'mises_a_jour' => $misesAJour];
    }

    /**
     * Génère les alertes pour lots en quarantaine
     *
     * @return array
     */
    public function genererAlertesQuarantaine(): array
    {
        $nouvelles = 0;
        $misesAJour = 0;

        $lotsQuarantaine = Lot::with('produit')
            ->where('statut', 'quarantaine')
            ->get();

        foreach ($lotsQuarantaine as $lot) {
            $alerte = $this->creerOuMettreAJourAlerteQuarantaine($lot);

            if ($alerte->wasRecentlyCreated) {
                $nouvelles++;
            } else {
                $misesAJour++;
            }
        }

        return ['nouvelles' => $nouvelles, 'mises_a_jour' => $misesAJour];
    }

    /**
     * Crée ou met à jour une alerte de péremption
     */
    private function creerOuMettreAJourAlertePeremption(Lot $lot, int $joursRestants): Alerte
    {
        $niveauUrgence = Alerte::determinerNiveauUrgencePeremption($joursRestants);

        $alerte = Alerte::updateOrCreate(
            [
                'type_alerte' => 'peremption',
                'lot_id' => $lot->id,
                'statut' => 'active'
            ],
            [
                'produit_id' => $lot->produit_id,
                'titre' => Alerte::genererTitre('peremption', [
                    'produit' => $lot->produit->nom,
                    'lot' => $lot->numero_lot
                ]),
                'message' => (function() use ($lot, $joursRestants) {
                    $datePeremption = $lot->getAttribute('date_peremption');
                    if ($datePeremption instanceof \DateTimeInterface) {
                        $dateFormatee = $datePeremption->format('d/m/Y');
                    } else {
                        $dateFormatee = (string) $datePeremption;
                    }
                    return "Le lot {$lot->numero_lot} du produit {$lot->produit->nom} expire dans {$joursRestants} jour(s) le {$dateFormatee}. Quantité restante: {$lot->quantite_actuelle}";
                })(),
                'niveau_urgence' => $niveauUrgence,
                'date_echeance' => $lot->date_peremption,
                'jours_restants' => $joursRestants
            ]
        );

        event(new AlerteUpdated($alerte));

        return $alerte;
    }

    /**
     * Crée ou met à jour une alerte de stock bas
     */
    private function creerOuMettreAJourAlerteStockBas(Produit $produit, int $stockActuel): Alerte
    {
        $niveauUrgence = $stockActuel == 0 ? 'critical' : ($stockActuel <= ($produit->seuil_minimum / 2) ? 'danger' : 'warning');

        $alerte = Alerte::updateOrCreate(
            [
                'type_alerte' => 'stock_bas',
                'produit_id' => $produit->id,
                'statut' => 'active'
            ],
            [
                'lot_id' => null,
                'titre' => Alerte::genererTitre('stock_bas', [
                    'produit' => $produit->nom
                ]),
                'message' => "Stock bas pour {$produit->nom}: {$stockActuel} unité(s) restante(s) (seuil: {$produit->seuil_minimum})",
                'niveau_urgence' => $niveauUrgence,
                'date_echeance' => null,
                'jours_restants' => null
            ]
        );

        event(new AlerteUpdated($alerte));

        return $alerte;
    }

    /**
     * Crée ou met à jour une alerte de produit expiré
     */
    private function creerOuMettreAJourAlerteProduitExpire(Lot $lot): Alerte
    {
        $joursExpire = Carbon::now()->diffInDays($lot->date_peremption);

        $alerte = Alerte::updateOrCreate(
            [
                'type_alerte' => 'produit_expire',
                'lot_id' => $lot->id,
                'statut' => 'active'
            ],
            [
                'produit_id' => $lot->produit_id,
                'titre' => Alerte::genererTitre('produit_expire', [
                    'produit' => $lot->produit->nom,
                    'lot' => $lot->numero_lot
                ]),
                'message' => "Le lot {$lot->numero_lot} du produit {$lot->produit->nom} a expiré depuis {$joursExpire} jour(s). Quantité à traiter: {$lot->quantite_actuelle}. MISE EN QUARANTAINE REQUISE!",
                'niveau_urgence' => 'critical',
                'date_echeance' => $lot->date_peremption,
                'jours_restants' => -$joursExpire
            ]
        );

        return $alerte;
    }

    /**
     * Crée ou met à jour une alerte de quarantaine
     */
    private function creerOuMettreAJourAlerteQuarantaine(Lot $lot): Alerte
    {
        $joursQuarantaine = Carbon::now()->diffInDays($lot->updated_at);

        $alerte = Alerte::updateOrCreate(
            [
                'type_alerte' => 'lot_quarantaine',
                'lot_id' => $lot->id,
                'statut' => 'active'
            ],
            [
                'produit_id' => $lot->produit_id,
                'titre' => Alerte::genererTitre('lot_quarantaine', [
                    'produit' => $lot->produit->nom,
                    'lot' => $lot->numero_lot
                ]),
                'message' => "Le lot {$lot->numero_lot} du produit {$lot->produit->nom} est en quarantaine depuis {$joursQuarantaine} jour(s). Quantité: {$lot->quantite_actuelle}",
                'niveau_urgence' => 'warning',
                'date_echeance' => null,
                'jours_restants' => null
            ]
        );

        event(new AlerteUpdated($alerte));

        return $alerte;
    }

    /**
     * Désactive les alertes de stock bas pour un produit
     */
    private function desactiverAlertesStockBas(Produit $produit): void
    {
        Alerte::where('type_alerte', 'stock_bas')
            ->where('produit_id', $produit->id)
            ->where('statut', 'active')
            ->update([
                'statut' => 'traitee',
                'date_traitement' => now()
            ]);
    }

    /**
     * Récupère toutes les alertes actives avec pagination
     *
     * @param array $filtres
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getAlertesActives(array $filtres = [], int $perPage = 20)
    {
        $query = Alerte::with(['lot.produit', 'produit', 'traitePar'])
            ->actives()
            ->orderByRaw("FIELD(niveau_urgence, 'critical', 'danger', 'warning', 'info')")
            ->orderBy('created_at', 'desc');

        // Filtrage par type
        if (!empty($filtres['type'])) {
            $query->where('type_alerte', $filtres['type']);
        }

        // Filtrage par niveau d'urgence
        if (!empty($filtres['urgence'])) {
            $query->where('niveau_urgence', $filtres['urgence']);
        }

        // Recherche par texte
        if (!empty($filtres['search'])) {
            $search = $filtres['search'];
            $query->where(function($q) use ($search) {
                $q->where('titre', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%")
                  ->orWhereHas('produit', function($pq) use ($search) {
                      $pq->where('nom', 'like', "%{$search}%");
                  });
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Récupère les statistiques des alertes
     *
     * @return array
     */
    public function getStatistiquesAlertes(): array
    {
        $stats = [
            'total_actives' => Alerte::actives()->count(),
            'par_type' => Alerte::actives()
                ->selectRaw('type_alerte, COUNT(*) as count')
                ->groupBy('type_alerte')
                ->pluck('count', 'type_alerte')
                ->toArray(),
            'par_urgence' => Alerte::actives()
                ->selectRaw('niveau_urgence, COUNT(*) as count')
                ->groupBy('niveau_urgence')
                ->pluck('count', 'niveau_urgence')
                ->toArray(),
            'critiques' => Alerte::actives()->where('niveau_urgence', 'critical')->count(),
            'recentes_24h' => Alerte::actives()
                ->where('created_at', '>=', Carbon::now()->subDay())
                ->count()
        ];

        // Ajouter des valeurs par défaut
        $stats['par_type'] = array_merge([
            'peremption' => 0,
            'stock_bas' => 0,
            'lot_quarantaine' => 0,
            'produit_expire' => 0
        ], $stats['par_type']);

        $stats['par_urgence'] = array_merge([
            'critical' => 0,
            'danger' => 0,
            'warning' => 0,
            'info' => 0
        ], $stats['par_urgence']);

        return $stats;
    }

    /**
     * Traite une alerte (marque comme traitée)
     *
     * @param int $alerteId
     * @param User|null $user
     * @return bool
     */
    public function traiterAlerte(int $alerteId, User $user = null): bool
    {
        $alerte = Alerte::find($alerteId);

        if (!$alerte || $alerte->statut !== 'active') {
            return false;
        }

        $alerte->marquerCommeTraitee($user);

        Log::info("Alerte {$alerteId} traitée", [
            'type' => $alerte->type_alerte,
            'utilisateur' => $user?->name ?? 'Système'
        ]);

        return true;
    }

    /**
     * Ignore une alerte
     *
     * @param int $alerteId
     * @param User|null $user
     * @return bool
     */
    public function ignorerAlerte(int $alerteId, User $user = null): bool
    {
        $alerte = Alerte::find($alerteId);

        if (!$alerte || $alerte->statut !== 'active') {
            return false;
        }

        $alerte->ignorer($user);

        Log::info("Alerte {$alerteId} ignorée", [
            'type' => $alerte->type_alerte,
            'utilisateur' => $user?->name ?? 'Système'
        ]);

        return true;
    }

    /**
     * Supprime les anciennes alertes traitées/ignorées
     *
     * @param int $joursAGarder
     * @return int Nombre d'alertes supprimées
     */
    public function nettoyerAnciennesAlertes(int $joursAGarder = 30): int
    {
        $dateLimit = Carbon::now()->subDays($joursAGarder);

        $count = Alerte::whereIn('statut', ['traitee', 'ignoree'])
            ->where('date_traitement', '<', $dateLimit)
            ->count();

        Alerte::whereIn('statut', ['traitee', 'ignoree'])
            ->where('date_traitement', '<', $dateLimit)
            ->delete();

        Log::info("Nettoyage automatique: {$count} alertes supprimées");

        return $count;
    }

    /**
     * Récupère le résumé des alertes pour le dashboard
     *
     * @return array
     */
    public function getResumeAlertes(): array
    {
        $stats = $this->getStatistiquesAlertes();

        $alertesCritiques = Alerte::with(['lot.produit', 'produit'])
            ->critiques()
            ->actives()
            ->limit(5)
            ->get();

        return [
            'statistiques' => $stats,
            'alertes_critiques' => $alertesCritiques,
            'necessiteAction' => $stats['critiques'] > 0 || $stats['par_type']['produit_expire'] > 0
        ];
    }

    /**
     * Méthodes de compatibilité avec l'ancien code (dashboard)
     */
    public function getProduitsEnAlerteDeStock()
    {
        return Produit::whereHas('alertes', function($q) {
            $q->where('type_alerte', 'stock_bas')->where('statut', 'active');
        })->with('alertes')->get();
    }

    public function getLotsEnAlerteDePeremption()
    {
        return Lot::whereHas('alertes', function($q) {
            $q->where('type_alerte', 'peremption')->where('statut', 'active');
        })->with(['produit', 'alertes'])->get();
    }
}
