<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nom' => 'Antibiotiques', 'description' => 'Médicaments antibactériens'],
            ['nom' => 'Antalgiques', 'description' => 'Médicaments contre la douleur'],
            ['nom' => 'Anti-inflammatoires', 'description' => 'Médicaments contre l\'inflammation'],
            ['nom' => 'Vitamines', 'description' => 'Compléments vitaminiques'],
            ['nom' => 'Cardiologie', 'description' => 'Médicaments pour le cœur'],
            ['nom' => 'Dermatologie', 'description' => 'Soins pour la peau'],
            ['nom' => 'Digestif', 'description' => 'Médicaments pour le système digestif'],
            ['nom' => 'Pédiatrie', 'description' => 'Médicaments pour enfants'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
