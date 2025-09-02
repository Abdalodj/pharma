<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produit;
use App\Models\Category;

class ProduitsPharmaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer une catégorie "Médicaments" si elle n'existe pas
        $category = Category::firstOrCreate([
            'nom' => 'Médicaments'
        ], [
            'code' => 'MED',
            'description' => 'Produits pharmaceutiques',
            'actif' => true
        ]);

        // Données pharmaceutiques réelles
        $produitsPharma = [
            [
                'nom' => 'Doliprane',
                'dci' => 'Paracétamol',
                'forme' => 'Comprimé',
                'dosage' => '500mg',
                'code_produit' => 'DOLI500',
                'description' => 'Antalgique et antipyrétique',
                'prix_achat' => 1200.00,
                'prix_vente' => 1500.00,
                'unite_mesure' => 'boîte',
                'seuil_minimum' => 50,
                'prescription_obligatoire' => false
            ],
            [
                'nom' => 'Amoxicilline Biogaran',
                'dci' => 'Amoxicilline',
                'forme' => 'Gélule',
                'dosage' => '500mg',
                'code_produit' => 'AMOX500',
                'description' => 'Antibiotique béta-lactamine',
                'prix_achat' => 2500.00,
                'prix_vente' => 3200.00,
                'unite_mesure' => 'boîte',
                'seuil_minimum' => 30,
                'prescription_obligatoire' => true
            ],
            [
                'nom' => 'Efferalgan',
                'dci' => 'Paracétamol',
                'forme' => 'Comprimé effervescent',
                'dosage' => '1000mg',
                'code_produit' => 'EFFE1000',
                'description' => 'Antalgique et antipyrétique',
                'prix_achat' => 1800.00,
                'prix_vente' => 2200.00,
                'unite_mesure' => 'boîte',
                'seuil_minimum' => 40,
                'prescription_obligatoire' => false
            ],
            [
                'nom' => 'Ibuprofène Mylan',
                'dci' => 'Ibuprofène',
                'forme' => 'Comprimé pelliculé',
                'dosage' => '400mg',
                'code_produit' => 'IBU400',
                'description' => 'Anti-inflammatoire non stéroïdien',
                'prix_achat' => 1600.00,
                'prix_vente' => 2000.00,
                'unite_mesure' => 'boîte',
                'seuil_minimum' => 35,
                'prescription_obligatoire' => false
            ],
            [
                'nom' => 'Aspegic',
                'dci' => 'Acide acétylsalicylique',
                'forme' => 'Poudre pour solution buvable',
                'dosage' => '100mg',
                'code_produit' => 'ASP100',
                'description' => 'Antiagrégant plaquettaire',
                'prix_achat' => 1400.00,
                'prix_vente' => 1800.00,
                'unite_mesure' => 'boîte',
                'seuil_minimum' => 25,
                'prescription_obligatoire' => true
            ],
            [
                'nom' => 'Augmentin',
                'dci' => 'Amoxicilline + Acide clavulanique',
                'forme' => 'Comprimé pelliculé',
                'dosage' => '500mg/125mg',
                'code_produit' => 'AUG500',
                'description' => 'Antibiotique associé',
                'prix_achat' => 3500.00,
                'prix_vente' => 4200.00,
                'unite_mesure' => 'boîte',
                'seuil_minimum' => 20,
                'prescription_obligatoire' => true
            ],
            [
                'nom' => 'Ventoline',
                'dci' => 'Salbutamol',
                'forme' => 'Solution pour inhalation',
                'dosage' => '100µg/dose',
                'code_produit' => 'VENT100',
                'description' => 'Bronchodilatateur',
                'prix_achat' => 2800.00,
                'prix_vente' => 3500.00,
                'unite_mesure' => 'flacon',
                'seuil_minimum' => 15,
                'prescription_obligatoire' => true
            ],
            [
                'nom' => 'Smecta',
                'dci' => 'Diosmectite',
                'forme' => 'Poudre pour suspension buvable',
                'dosage' => '3g',
                'code_produit' => 'SME3G',
                'description' => 'Antidiarrhéique',
                'prix_achat' => 1200.00,
                'prix_vente' => 1600.00,
                'unite_mesure' => 'boîte',
                'seuil_minimum' => 45,
                'prescription_obligatoire' => false
            ]
        ];

        foreach ($produitsPharma as $produit) {
            $produit['category_id'] = $category->id;
            $produit['actif'] = true;
            
            Produit::firstOrCreate([
                'code_produit' => $produit['code_produit']
            ], $produit);
        }

        $this->command->info('Produits pharmaceutiques créés avec succès !');
    }
}
