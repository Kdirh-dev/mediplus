<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Medicament;
use App\Models\Category;

class MedicamentSeeder extends Seeder
{
    public function run(): void
    {
        $medicaments = [
            // Antibiotiques
            ['nom' => 'Amoxicilline 500mg', 'forme_galenique' => 'Comprimé', 'dosage' => '500mg', 'category_id' => 1, 'est_prescription' => true],
            ['nom' => 'Ciprofloxacine 500mg', 'forme_galenique' => 'Comprimé', 'dosage' => '500mg', 'category_id' => 1, 'est_prescription' => true],

            // Antalgiques
            ['nom' => 'Paracétamol 500mg', 'forme_galenique' => 'Comprimé', 'dosage' => '500mg', 'category_id' => 2, 'est_prescription' => false],
            ['nom' => 'Ibuprofène 400mg', 'forme_galenique' => 'Comprimé', 'dosage' => '400mg', 'category_id' => 2, 'est_prescription' => false],
            ['nom' => 'Doliprane 1000mg', 'forme_galenique' => 'Comprimé', 'dosage' => '1000mg', 'category_id' => 2, 'est_prescription' => false],

            // Anti-inflammatoires
            ['nom' => 'Voltarène 50mg', 'forme_galenique' => 'Comprimé', 'dosage' => '50mg', 'category_id' => 3, 'est_prescription' => true],
            ['nom' => 'Aspirine 500mg', 'forme_galenique' => 'Comprimé', 'dosage' => '500mg', 'category_id' => 3, 'est_prescription' => false],

            // Vitamines
            ['nom' => 'Vitamine C 500mg', 'forme_galenique' => 'Comprimé', 'dosage' => '500mg', 'category_id' => 4, 'est_prescription' => false],
            ['nom' => 'Multivitamines', 'forme_galenique' => 'Gélule', 'dosage' => 'Complexe', 'category_id' => 4, 'est_prescription' => false],

            // Cardiologie
            ['nom' => 'Amlor 5mg', 'forme_galenique' => 'Comprimé', 'dosage' => '5mg', 'category_id' => 5, 'est_prescription' => true],

            // Dermatologie
            ['nom' => 'Crème hydratante', 'forme_galenique' => 'Crème', 'dosage' => '50mg/g', 'category_id' => 6, 'est_prescription' => false],

            // Digestif
            ['nom' => 'Smecta', 'forme_galenique' => 'Sachet', 'dosage' => '3g', 'category_id' => 7, 'est_prescription' => false],

            // Pédiatrie
            ['nom' => 'Paracétamol Sirop', 'forme_galenique' => 'Sirop', 'dosage' => '100mg/5ml', 'category_id' => 8, 'est_prescription' => false],
        ];

        foreach ($medicaments as $medicament) {
            Medicament::create($medicament);
        }
    }
}
