<?php

namespace Database\Seeders;

use App\Models\Parametre;
use Illuminate\Database\Seeder;

class ParametreSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Paramètres d'alertes
        $alertes = [
            [
                'cle' => 'alerte.peremption.j90',
                'valeur' => '90',
                'type' => 'int',
                'categorie' => 'alertes',
                'libelle' => 'Alerte péremption - 90 jours',
                'description' => 'Nombre de jours avant péremption pour déclencher une alerte de niveau Info',
                'validation' => ['min:1', 'max:365'],
                'ordre' => 1
            ],
            [
                'cle' => 'alerte.peremption.j60',
                'valeur' => '60',
                'type' => 'int',
                'categorie' => 'alertes',
                'libelle' => 'Alerte péremption - 60 jours',
                'description' => 'Nombre de jours avant péremption pour déclencher une alerte de niveau Warning',
                'validation' => ['min:1', 'max:365'],
                'ordre' => 2
            ],
            [
                'cle' => 'alerte.peremption.j30',
                'valeur' => '30',
                'type' => 'int',
                'categorie' => 'alertes',
                'libelle' => 'Alerte péremption - 30 jours',
                'description' => 'Nombre de jours avant péremption pour déclencher une alerte de niveau Danger',
                'validation' => ['min:1', 'max:365'],
                'ordre' => 3
            ],
            [
                'cle' => 'alerte.peremption.critique',
                'valeur' => '15',
                'type' => 'int',
                'categorie' => 'alertes',
                'libelle' => 'Alerte péremption - Critique',
                'description' => 'Nombre de jours avant péremption pour déclencher une alerte critique',
                'validation' => ['min:1', 'max:60'],
                'ordre' => 4
            ],
            [
                'cle' => 'alerte.stock.seuil_critique',
                'valeur' => '0.5',
                'type' => 'float',
                'categorie' => 'alertes',
                'libelle' => 'Multiplicateur seuil critique',
                'description' => 'Multiplicateur du seuil minimum pour alerte critique (ex: 0.5 = 50% du seuil)',
                'validation' => ['numeric', 'min:0', 'max:1'],
                'ordre' => 5
            ],
            [
                'cle' => 'alerte.nettoyage.jours',
                'valeur' => '30',
                'type' => 'int',
                'categorie' => 'alertes',
                'libelle' => 'Nettoyage automatique',
                'description' => 'Nombre de jours après lesquels les alertes traitées sont supprimées',
                'validation' => ['min:1', 'max:365'],
                'ordre' => 6
            ],
        ];

        // Paramètres généraux
        $generaux = [
            [
                'cle' => 'general.nom_pharmacie',
                'valeur' => 'Pharmacie Oumy',
                'type' => 'string',
                'categorie' => 'general',
                'libelle' => 'Nom de la pharmacie',
                'description' => 'Nom affiché dans les rapports et documents',
                'ordre' => 1
            ],
            [
                'cle' => 'general.adresse_pharmacie',
                'valeur' => 'Dakar, Sénégal',
                'type' => 'string',
                'categorie' => 'general',
                'libelle' => 'Adresse de la pharmacie',
                'description' => 'Adresse complète pour les documents officiels',
                'ordre' => 2
            ],
            [
                'cle' => 'general.telephone',
                'valeur' => '+221 XX XXX XX XX',
                'type' => 'string',
                'categorie' => 'general',
                'libelle' => 'Téléphone',
                'description' => 'Numéro de téléphone principal',
                'ordre' => 3
            ],
            [
                'cle' => 'general.email',
                'valeur' => 'contact@pharmacieoumy.sn',
                'type' => 'string',
                'categorie' => 'general',
                'libelle' => 'Email',
                'description' => 'Adresse email principale',
                'validation' => ['email'],
                'ordre' => 4
            ],
            [
                'cle' => 'general.devise',
                'valeur' => 'FCFA',
                'type' => 'string',
                'categorie' => 'general',
                'libelle' => 'Devise',
                'description' => 'Devise utilisée pour les prix',
                'options' => ['FCFA', 'EUR', 'USD'],
                'ordre' => 5
            ],
        ];

        // Paramètres de rapports
        $rapports = [
            [
                'cle' => 'rapport.pagination.limite',
                'valeur' => '50',
                'type' => 'int',
                'categorie' => 'rapports',
                'libelle' => 'Éléments par page',
                'description' => 'Nombre d\'éléments par page dans les rapports',
                'options' => [20, 50, 100, 200],
                'validation' => ['min:10', 'max:500'],
                'ordre' => 1
            ],
            [
                'cle' => 'rapport.logo_url',
                'valeur' => '/images/logo-pharmacie.png',
                'type' => 'string',
                'categorie' => 'rapports',
                'libelle' => 'Logo pour rapports',
                'description' => 'URL ou chemin vers le logo affiché dans les rapports PDF',
                'ordre' => 2
            ],
            [
                'cle' => 'rapport.footer_texte',
                'valeur' => 'Document généré automatiquement par le système de gestion',
                'type' => 'string',
                'categorie' => 'rapports',
                'libelle' => 'Texte de pied de page',
                'description' => 'Texte affiché en pied de page des rapports',
                'ordre' => 3
            ],
        ];

        // Paramètres système
        $systeme = [
            [
                'cle' => 'systeme.debug_mode',
                'valeur' => '0',
                'type' => 'bool',
                'categorie' => 'systeme',
                'libelle' => 'Mode debug',
                'description' => 'Active les logs détaillés et informations de debug',
                'ordre' => 1,
                'modifiable' => true
            ],
            [
                'cle' => 'systeme.maintenance_mode',
                'valeur' => '0',
                'type' => 'bool',
                'categorie' => 'systeme',
                'libelle' => 'Mode maintenance',
                'description' => 'Active le mode maintenance du système',
                'ordre' => 2,
                'modifiable' => true
            ],
            [
                'cle' => 'systeme.backup_auto',
                'valeur' => '1',
                'type' => 'bool',
                'categorie' => 'systeme',
                'libelle' => 'Sauvegarde automatique',
                'description' => 'Active les sauvegardes automatiques quotidiennes',
                'ordre' => 3,
                'modifiable' => true
            ],
            [
                'cle' => 'systeme.version',
                'valeur' => '1.0.0',
                'type' => 'string',
                'categorie' => 'systeme',
                'libelle' => 'Version du système',
                'description' => 'Version actuelle du logiciel',
                'ordre' => 4,
                'modifiable' => false,
                'visible' => true
            ],
        ];

        // Insérer tous les paramètres
        foreach (array_merge($alertes, $generaux, $rapports, $systeme) as $parametre) {
            Parametre::updateOrCreate(
                ['cle' => $parametre['cle']],
                $parametre
            );
        }

        $this->command->info('✅ Paramètres système initialisés avec succès');
        $this->command->info('   - ' . count($alertes) . ' paramètres d\'alertes');
        $this->command->info('   - ' . count($generaux) . ' paramètres généraux');
        $this->command->info('   - ' . count($rapports) . ' paramètres de rapports');
        $this->command->info('   - ' . count($systeme) . ' paramètres système');
    }
}
