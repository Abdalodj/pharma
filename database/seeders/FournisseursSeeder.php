<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FournisseursSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fournisseurs = [
            [
                'nom' => 'Laboratoires Servier',
                'contact_principal' => 'Jean Dupont',
                'email' => 'commandes@servier.fr',
                'telephone' => '01 55 72 60 00',
                'adresse' => '50 rue Carnot, 92284 Suresnes Cedex',
                'code_fournisseur' => 'SERV001',
                'statut' => 'actif',
                'notes' => 'Fournisseur principal pour les médicaments cardiovasculaires.',
            ],
            [
                'nom' => 'Sanofi-Aventis',
                'contact_principal' => 'Marie Martin',
                'email' => 'pharmacie@sanofi.com',
                'telephone' => '01 53 77 40 00',
                'adresse' => '54 rue La Boétie, 75008 Paris',
                'code_fournisseur' => 'SANO001',
                'statut' => 'actif',
                'notes' => 'Spécialiste des vaccins et médicaments génériques.',
            ],
            [
                'nom' => 'Laboratoires Pfizer',
                'contact_principal' => 'Pierre Moreau',
                'email' => 'orders@pfizer.fr',
                'telephone' => '01 58 07 34 40',
                'adresse' => '23-25 avenue du Dr Lannelongue, 75014 Paris',
                'code_fournisseur' => 'PFIZ001',
                'statut' => 'actif',
                'notes' => 'Fournisseur fiable avec délais de livraison courts.',
            ],
            [
                'nom' => 'Novartis Pharma',
                'contact_principal' => 'Sophie Leroy',
                'email' => 'commandes@novartis.fr',
                'telephone' => '01 55 47 60 00',
                'adresse' => '2-4 rue Lionel Terray, 92500 Rueil-Malmaison',
                'code_fournisseur' => 'NOVA001',
                'statut' => 'actif',
                'notes' => 'Excellent service client et support technique.',
            ],
            [
                'nom' => 'Laboratoires Roche',
                'contact_principal' => 'Antoine Bernard',
                'email' => 'pharma@roche.fr',
                'telephone' => '01 46 40 50 00',
                'adresse' => '30 cours de l\'Île Seguin, 92650 Boulogne-Billancourt',
                'code_fournisseur' => 'ROCH001',
                'statut' => 'inactif',
                'notes' => 'Temporairement inactif - problèmes de livraison.',
            ],
        ];

        foreach ($fournisseurs as $fournisseur) {
            \App\Models\Fournisseur::create($fournisseur);
        }
    }
}
