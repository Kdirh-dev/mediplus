<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MedicamentFactory extends Factory
{
    public function definition(): array
    {
        $formes = ['Comprimé', 'Gélule', 'Sirop', 'Injectable', 'Pommade', 'Crème', 'Suppositoire'];
        $dosages = ['500mg', '250mg', '100mg', '50mg', '1g', '5mg/ml', '10mg/g'];

        return [
            'nom' => $this->faker->word() . ' ' . $this->faker->randomElement(['500', '250', '100']),
            'description' => $this->faker->sentence(),
            'forme_galenique' => $this->faker->randomElement($formes),
            'dosage' => $this->faker->randomElement($dosages),
            'category_id' => \App\Models\Category::factory(),
            'est_prescription' => $this->faker->boolean(30), // 30% nécessitent une prescription
        ];
    }
}
