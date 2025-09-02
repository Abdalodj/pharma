<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['nom' => 'Médicaments sur ordonnance', 'code' => 'RX', 'description' => 'Médicaments nécessitant une prescription médicale'],
            ['nom' => 'Médicaments en vente libre', 'code' => 'OTC', 'description' => 'Médicaments disponibles sans ordonnance'],
            ['nom' => 'Parapharmacie', 'code' => 'PARA', 'description' => 'Produits de beauté, hygiène et bien-être'],
            ['nom' => 'Matériel médical', 'code' => 'MAT', 'description' => 'Dispositifs médicaux et matériel de soins'],
            ['nom' => 'Compléments alimentaires', 'code' => 'COMP', 'description' => 'Vitamines, minéraux et suppléments nutritionnels'],
            ['nom' => 'Homéopathie', 'code' => 'HOMEO', 'description' => 'Médicaments homéopathiques'],
            ['nom' => 'Phytothérapie', 'code' => 'PHYTO', 'description' => 'Médicaments à base de plantes'],
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
    }
}
