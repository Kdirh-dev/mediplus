<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GardeFactory extends Factory
{
    public function definition(): array
    {
        $dateDebut = $this->faker->dateTimeBetween('-1 month', '+1 month');
        $dateFin = $this->faker->dateTimeBetween($dateDebut, '+2 months');

        return [
            'pharmacie_id' => \App\Models\Pharmacie::factory(),
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin,
            'notes' => $this->faker->optional()->sentence(),
            'est_active' => $this->faker->boolean(80),
        ];
    }
}
