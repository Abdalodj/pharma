<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProduitsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $produits = [
            [
                'nom' => 'Paracétamol 500mg',
                'code_produit' => 'PARA500',
                'description' => 'Antalgique et antipyrétique',
                'category_id' => 2, // OTC
                'unite_mesure' => 'comprimé',
                'prix_achat' => 0.05,
                'prix_vente' => 0.08,
                'seuil_minimum' => 100,
                'prescription_obligatoire' => false,
                'actif' => true,
            ],
            [
                'nom' => 'Amoxicilline 1g',
                'code_produit' => 'AMOX1G',
                'description' => 'Antibiotique à large spectre',
                'category_id' => 1, // RX
                'unite_mesure' => 'comprimé',
                'prix_achat' => 0.45,
                'prix_vente' => 0.75,
                'seuil_minimum' => 50,
                'prescription_obligatoire' => true,
                'actif' => true,
            ],
            [
                'nom' => 'Ibuprofène 400mg',
                'code_produit' => 'IBU400',
                'description' => 'Anti-inflammatoire non stéroïdien',
                'category_id' => 2, // OTC
                'unite_mesure' => 'comprimé',
                'prix_achat' => 0.08,
                'prix_vente' => 0.12,
                'seuil_minimum' => 75,
                'prescription_obligatoire' => false,
                'actif' => true,
            ],
            [
                'nom' => 'Aspirine 500mg',
                'code_produit' => 'ASP500',
                'description' => 'Antalgique et antipyrétique',
                'category_id' => 2, // OTC
                'unite_mesure' => 'comprimé',
                'prix_achat' => 0.03,
                'prix_vente' => 0.05,
                'seuil_minimum' => 150,
                'prescription_obligatoire' => false,
                'actif' => true,
            ],
            [
                'nom' => 'Vitamine C 1000mg',
                'code_produit' => 'VITC1000',
                'description' => 'Complément alimentaire vitamine C',
                'category_id' => 5, // COMP
                'unite_mesure' => 'comprimé',
                'prix_achat' => 0.15,
                'prix_vente' => 0.25,
                'seuil_minimum' => 30,
                'prescription_obligatoire' => false,
                'actif' => true,
            ],
            [
                'nom' => 'Thermomètre digital',
                'code_produit' => 'THERMO01',
                'description' => 'Thermomètre médical électronique',
                'category_id' => 4, // MAT
                'unite_mesure' => 'unité',
                'prix_achat' => 8.50,
                'prix_vente' => 12.90,
                'seuil_minimum' => 5,
                'prescription_obligatoire' => false,
                'actif' => true,
            ],
        ];

        foreach ($produits as $produit) {
            \App\Models\Produit::create($produit);
        }
    }
}
