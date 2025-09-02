<?php

namespace App\Services;

use App\Models\Lot;
use App\Models\RegistrePerime;
use App\Models\Bordereau;
use App\Models\BordereauDetail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class PerimeService
{
    /**
     * Détecte tous les lots expirés et les enregistre dans le registre
     */
    public function detecterEtEnregistrerLotsPérimes(User $responsable): Collection
    {
        $lotsExpires = Lot::where('date_peremption', '<=', now())
            ->where('quantite_actuelle', '>', 0)
            ->whereNotIn('statut', ['quarantaine', 'detruit', 'retourne'])
            ->get();

        $registresCreed = collect();

        foreach ($lotsExpires as $lot) {
            // Vérifier si le lot n'est pas déjà enregistré
            $existant = RegistrePerime::where('lot_id', $lot->id)->first();

            if (!$existant) {
                $registre = RegistrePerime::creerDepuisLotExpire($lot, $responsable);
                $registresCreed->push($registre);

                // Mettre le lot en quarantaine automatique
                $lot->update(['statut' => 'quarantaine']);
            }
        }

        return $registresCreed;
    }

    /**
     * Détecte les lots proches de l'expiration (alertes préventives)
     */
    public function detecterLotsProchesExpiration(int $joursAvant = 30): Collection
    {
        $dateLimit = now()->addDays($joursAvant);

        return Lot::where('date_peremption', '<=', $dateLimit)
            ->where('date_peremption', '>', now())
            ->where('quantite_actuelle', '>', 0)
            ->whereNotIn('statut', ['quarantaine', 'detruit', 'retourne'])
            ->with(['produit', 'fournisseur'])
            ->get();
    }

    /**
     * Met un lot périmé en quarantaine
     */
    public function mettreEnQuarantaine(RegistrePerime $registre, User $responsable, string $observations = null): bool
    {
        try {
            $registre->mettreEnQuarantaine($responsable, $observations);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Créé un bordereau de destruction pour les produits périmés
     */
    public function creerBordereauDestruction(array $registreIds, User $responsable, string $motif = null): Bordereau
    {
        $bordereau = Bordereau::create([
            'numero_bordereau' => Bordereau::genererNumero('destruction'),
            'type_operation' => 'destruction',
            'date_bordereau' => now(),
            'responsable_id' => $responsable->id,
            'motif' => $motif ?? 'Destruction de produits périmés',
            'statut' => 'en_preparation'
        ]);

        foreach ($registreIds as $registreId) {
            $registre = RegistrePerime::find($registreId);
            if ($registre && $registre->action_realisee === 'quarantaine') {

                $bordereau->ajouterProduit(
                    $registre->lot,
                    $registre->quantite_perimee,
                    "Lot périmé depuis le {$registre->date_peremption->format('d/m/Y')}"
                );

                // Marquer le registre pour destruction
                $registre->marquerPourDestruction($responsable);
            }
        }

        $bordereau->calculerValeurTotale();
        return $bordereau;
    }

    /**
     * Créé un bordereau de retour fournisseur pour les produits périmés
     */
    public function creerBordereauRetour(array $registreIds, User $responsable, int $fournisseurId, string $motif = null): Bordereau
    {
        $bordereau = Bordereau::create([
            'numero_bordereau' => Bordereau::genererNumero('retour_fournisseur'),
            'type_operation' => 'retour_fournisseur',
            'date_bordereau' => now(),
            'responsable_id' => $responsable->id,
            'fournisseur_id' => $fournisseurId,
            'motif' => $motif ?? 'Retour de produits périmés',
            'statut' => 'en_preparation'
        ]);

        foreach ($registreIds as $registreId) {
            $registre = RegistrePerime::find($registreId);
            if ($registre && $registre->action_realisee === 'quarantaine') {

                $bordereau->ajouterProduit(
                    $registre->lot,
                    $registre->quantite_perimee,
                    "Lot périmé depuis le {$registre->date_peremption->format('d/m/Y')}"
                );

                // Marquer le registre pour retour
                $registre->marquerPourRetour($responsable);
            }
        }

        $bordereau->calculerValeurTotale();
        return $bordereau;
    }

    /**
     * Valide un bordereau et met à jour les statuts
     */
    public function validerBordereau(Bordereau $bordereau, User $validateur, string $observations = null): bool
    {
        try {
            $bordereau->valider($validateur, $observations);

            // Associer le numéro de bordereau aux registres concernés
            foreach ($bordereau->details as $detail) {
                $registre = RegistrePerime::where('lot_id', $detail->lot_id)->first();
                if ($registre) {
                    $registre->associerBordereau($bordereau->numero_bordereau);
                }
            }

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Calcule les statistiques des périmés pour une période
     */
    public function calculerStatistiquesPeriode(Carbon $dateDebut, Carbon $dateFin): array
    {
        $registres = RegistrePerime::periode($dateDebut, $dateFin)->get();

        return [
            'total_enregistrements' => $registres->count(),
            'valeur_totale_perimee' => $registres->sum('valeur_perimee'),
            'en_attente' => $registres->where('action_realisee', 'en_attente')->count(),
            'en_quarantaine' => $registres->where('action_realisee', 'quarantaine')->count(),
            'retournes' => $registres->where('action_realisee', 'retour_fournisseur')->count(),
            'detruits' => $registres->where('action_realisee', 'destruction')->count(),
            'repartition_par_action' => RegistrePerime::statistiquesParAction($dateDebut, $dateFin),
            'bordereaux_crees' => Bordereau::periode($dateDebut, $dateFin)->count(),
            'bordereaux_executes' => Bordereau::periode($dateDebut, $dateFin)->executes()->count()
        ];
    }

    /**
     * Génère un rapport des lots proches de l'expiration
     */
    public function genererRapportProchesExpiration(int $joursAvant = 30): array
    {
        $lots = $this->detecterLotsProchesExpiration($joursAvant);

        $rapport = [
            'total_lots' => $lots->count(),
            'valeur_totale' => $lots->sum(function($lot) {
                return $lot->quantite_actuelle * $lot->prix_achat;
            }),
            'lots_par_urgence' => [
                'critique' => $lots->filter(function($lot) {
                    return Carbon::now()->diffInDays($lot->date_peremption) <= 7;
                })->count(),
                'urgent' => $lots->filter(function($lot) {
                    $jours = Carbon::now()->diffInDays($lot->date_peremption);
                    return $jours > 7 && $jours <= 15;
                })->count(),
                'attention' => $lots->filter(function($lot) {
                    $jours = Carbon::now()->diffInDays($lot->date_peremption);
                    return $jours > 15 && $jours <= 30;
                })->count(),
            ],
            'lots_par_categorie' => $lots->groupBy('produit.category.nom')->map->count(),
            'lots_par_fournisseur' => $lots->groupBy('fournisseur.nom')->map->count(),
            'details' => $lots
        ];

        return $rapport;
    }

    /**
     * Traite automatiquement les lots périmés selon des règles prédéfinies
     */
    public function traiterAutomatiquementLotsPérimes(User $responsable): array
    {
        $resultats = [
            'lots_detectes' => 0,
            'lots_quarantaine' => 0,
            'bordereaux_crees' => 0,
            'erreurs' => []
        ];

        try {
            // Détecter et enregistrer les nouveaux lots périmés
            $nouveauxRegistres = $this->detecterEtEnregistrerLotsPérimes($responsable);
            $resultats['lots_detectes'] = $nouveauxRegistres->count();
            $resultats['lots_quarantaine'] = $nouveauxRegistres->count();

            // Créer des bordereaux pour les lots en quarantaine depuis plus de 7 jours
            $registresAnciens = RegistrePerime::enQuarantaine()
                ->where('date_action', '<=', now()->subDays(7))
                ->whereNull('numero_bordereau')
                ->get();

            if ($registresAnciens->isNotEmpty()) {
                // Grouper par fournisseur pour les retours
                $parFournisseur = $registresAnciens->groupBy('lot.fournisseur_id');

                foreach ($parFournisseur as $fournisseurId => $registres) {
                    if ($fournisseurId) {
                        // Créer bordereau de retour
                        $this->creerBordereauRetour(
                            $registres->pluck('id')->toArray(),
                            $responsable,
                            $fournisseurId,
                            'Traitement automatique - retour fournisseur'
                        );
                        $resultats['bordereaux_crees']++;
                    } else {
                        // Créer bordereau de destruction pour les lots sans fournisseur
                        $this->creerBordereauDestruction(
                            $registres->pluck('id')->toArray(),
                            $responsable,
                            'Traitement automatique - destruction'
                        );
                        $resultats['bordereaux_crees']++;
                    }
                }
            }

        } catch (\Exception $e) {
            $resultats['erreurs'][] = $e->getMessage();
        }

        return $resultats;
    }

    /**
     * Exporte les données de périmés en CSV
     */
    public function exporterCSV(Carbon $dateDebut, Carbon $dateFin): string
    {
        $registres = RegistrePerime::periode($dateDebut, $dateFin)
            ->with(['produit', 'lot', 'responsable'])
            ->orderBy('date_peremption', 'desc')
            ->get();

        $csv = "Numéro Lot,Produit,Date Péremption,Quantité Périmée,Valeur Périmée,Action Réalisée,Date Action,Responsable,Numéro Bordereau,Observations\n";

        foreach ($registres as $registre) {
            $csv .= sprintf(
                "\"%s\",\"%s\",\"%s\",\"%s\",\"%s\",\"%s\",\"%s\",\"%s\",\"%s\",\"%s\"\n",
                $registre->numero_lot,
                $registre->produit->nom ?? 'N/A',
                $registre->date_peremption->format('d/m/Y'),
                $registre->quantite_perimee,
                number_format($registre->valeur_perimee, 2, ',', ' '),
                $registre->libelle_action,
                $registre->date_action ? $registre->date_action->format('d/m/Y') : 'N/A',
                $registre->responsable->name ?? 'N/A',
                $registre->numero_bordereau ?? 'N/A',
                $registre->observations ?? ''
            );
        }

        return $csv;
    }
}
