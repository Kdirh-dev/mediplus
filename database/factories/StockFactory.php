<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StockFactory extends Factory
{
    public function definition(): array
    {
        return [
            'pharmacie_id' => \App\Models\Pharmacie::factory(),
            'medicament_id' => \App\Models\Medicament::factory(),
            'quantite' => $this->faker->numberBetween(0, 100),
            'prix_vente' => $this->faker->randomFloat(2, 500, 10000),
            'date_expiration' => $this->faker->dateTimeBetween('+6 months', '+3 years'),
            'seuil_alerte' => $this->faker->numberBetween(5, 15),
        ];
    }
}
