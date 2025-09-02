<?php

namespace App\Services;

use App\Models\Parametre;
use Illuminate\Support\Facades\Cache;

class ParametreService
{
    /**
     * Cache TTL en secondes (1 heure)
     */
    const CACHE_TTL = 3600;

    /**
     * Récupère tous les paramètres d'alertes
     */
    public function getParametresAlertes(): array
    {
        return Cache::remember('parametres.alertes', self::CACHE_TTL, function () {
            return [
                'peremption_j90' => (int) Parametre::get('alerte.peremption.j90', 90),
                'peremption_j60' => (int) Parametre::get('alerte.peremption.j60', 60),
                'peremption_j30' => (int) Parametre::get('alerte.peremption.j30', 30),
                'peremption_critique' => (int) Parametre::get('alerte.peremption.critique', 15),
                'stock_seuil_critique' => (float) Parametre::get('alerte.stock.seuil_critique', 0.5),
                'nettoyage_jours' => (int) Parametre::get('alerte.nettoyage.jours', 30),
            ];
        });
    }

    /**
     * Récupère les seuils de péremption configurés
     */
    public function getSeuilsPeremption(): array
    {
        $params = $this->getParametresAlertes();

        return [
            $params['peremption_j90'],
            $params['peremption_j60'],
            $params['peremption_j30'],
            $params['peremption_critique']
        ];
    }

    /**
     * Détermine le niveau d'urgence selon les jours restants et la configuration
     */
    public function determinerNiveauUrgencePeremption(int $joursRestants): string
    {
        $params = $this->getParametresAlertes();

        return match(true) {
            $joursRestants <= $params['peremption_critique'] => 'critical',
            $joursRestants <= $params['peremption_j30'] => 'danger',
            $joursRestants <= $params['peremption_j60'] => 'warning',
            $joursRestants <= $params['peremption_j90'] => 'info',
            default => 'info'
        };
    }

    /**
     * Calcule le seuil critique pour un produit
     */
    public function getSeuilCritiqueProduit(int $seuilMinimum): int
    {
        $params = $this->getParametresAlertes();
        return (int) floor($seuilMinimum * $params['stock_seuil_critique']);
    }

    /**
     * Récupère le nombre de jours pour le nettoyage automatique
     */
    public function getJoursNettoyage(): int
    {
        return $this->getParametresAlertes()['nettoyage_jours'];
    }

    /**
     * Récupère tous les paramètres généraux
     */
    public function getParametresGeneraux(): array
    {
        return Cache::remember('parametres.generaux', self::CACHE_TTL, function () {
            return [
                'nom_pharmacie' => Parametre::get('general.nom_pharmacie', 'Pharmacie Oumy'),
                'adresse_pharmacie' => Parametre::get('general.adresse_pharmacie', 'Dakar, Sénégal'),
                'telephone' => Parametre::get('general.telephone', '+221 XX XXX XX XX'),
                'email' => Parametre::get('general.email', 'contact@pharmacieoumy.sn'),
                'devise' => Parametre::get('general.devise', 'FCFA'),
            ];
        });
    }

    /**
     * Récupère tous les paramètres de rapports
     */
    public function getParametresRapports(): array
    {
        return Cache::remember('parametres.rapports', self::CACHE_TTL, function () {
            return [
                'pagination_limite' => (int) Parametre::get('rapport.pagination.limite', 50),
                'logo_url' => Parametre::get('rapport.logo_url', '/images/logo-pharmacie.png'),
                'footer_texte' => Parametre::get('rapport.footer_texte', 'Document généré automatiquement par le système de gestion'),
            ];
        });
    }

    /**
     * Récupère tous les paramètres système
     */
    public function getParametresSysteme(): array
    {
        return Cache::remember('parametres.systeme', self::CACHE_TTL, function () {
            return [
                'debug_mode' => (bool) Parametre::get('systeme.debug_mode', false),
                'maintenance_mode' => (bool) Parametre::get('systeme.maintenance_mode', false),
                'backup_auto' => (bool) Parametre::get('systeme.backup_auto', true),
                'version' => Parametre::get('systeme.version', '1.0.0'),
            ];
        });
    }

    /**
     * Met à jour un paramètre et vide le cache correspondant
     */
    public function updateParametre(string $cle, $valeur): bool
    {
        $success = Parametre::set($cle, $valeur);

        if ($success) {
            // Vider les caches par catégorie
            $categorie = explode('.', $cle)[0];
            Cache::forget("parametres.{$categorie}");

            // Si c'est un paramètre d'alerte, vider aussi le cache des alertes
            if ($categorie === 'alerte') {
                Cache::forget('parametres.alertes');
            }
        }

        return $success;
    }

    /**
     * Vide tous les caches de paramètres
     */
    public function viderTousLesCaches(): void
    {
        Cache::forget('parametres.alertes');
        Cache::forget('parametres.generaux');
        Cache::forget('parametres.rapports');
        Cache::forget('parametres.systeme');

        // Vider aussi le cache global des paramètres
        Parametre::viderCache();
    }

    /**
     * Vérifie si le système est en mode maintenance
     */
    public function estEnMaintenance(): bool
    {
        return $this->getParametresSysteme()['maintenance_mode'];
    }

    /**
     * Vérifie si le mode debug est activé
     */
    public function estEnModeDebug(): bool
    {
        return $this->getParametresSysteme()['debug_mode'];
    }

    /**
     * Récupère la configuration complète pour les vues
     */
    public function getConfigurationComplete(): array
    {
        return [
            'alertes' => $this->getParametresAlertes(),
            'general' => $this->getParametresGeneraux(),
            'rapports' => $this->getParametresRapports(),
            'systeme' => $this->getParametresSysteme(),
        ];
    }

    /**
     * Valide et applique une configuration importée
     */
    public function appliquerConfiguration(array $configuration): array
    {
        $resultats = [
            'succes' => 0,
            'erreurs' => 0,
            'messages' => []
        ];

        foreach ($configuration as $cle => $valeur) {
            $parametre = Parametre::where('cle', $cle)->first();

            if (!$parametre) {
                $resultats['erreurs']++;
                $resultats['messages'][] = "Paramètre inexistant: {$cle}";
                continue;
            }

            if (!$parametre->modifiable) {
                $resultats['erreurs']++;
                $resultats['messages'][] = "Paramètre non modifiable: {$cle}";
                continue;
            }

            if (!$parametre->validerValeur($valeur)) {
                $resultats['erreurs']++;
                $resultats['messages'][] = "Valeur invalide pour {$cle}: {$valeur}";
                continue;
            }

            if ($this->updateParametre($cle, $valeur)) {
                $resultats['succes']++;
                $resultats['messages'][] = "✅ {$parametre->libelle} mis à jour";
            } else {
                $resultats['erreurs']++;
                $resultats['messages'][] = "Erreur lors de la mise à jour de {$cle}";
            }
        }

        return $resultats;
    }
}
