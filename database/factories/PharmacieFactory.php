<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PharmacieFactory extends Factory
{
    public function definition(): array
    {
        $villes = ['Lomé', 'Kara', 'Sokodé', 'Kpalimé', 'Atakpamé', 'Dapaong', 'Tsévié'];
        $quartiers = [
            'Lomé' => ['Bè', 'Tokoin', 'Adidogomé', 'Agoè', 'Nyékonakpoè'],
            'Kara' => ['Kara-Centre', 'Kologou', 'Baga'],
            'Sokodé' => ['Sokodé-Centre', 'Kparatao', 'Tchamba'],
             'Atakpamé' => ['Atakpamé-Centre', 'Ogou'],
            'Dapaong' => ['Dapaong-Centre', 'Naki-Est'],
            'Tsévié' => ['Tsévié-Centre', 'Gbatopé'],
            'Kpalimé' => ['Kpalimé-Centre', 'Agou', 'Badou']
        ];

        $ville = $this->faker->randomElement($villes);
        $quartier = $quartiers[$ville] ? $this->faker->randomElement($quartiers[$ville]) : null;

        return [
            'nom' => 'Pharmacie ' . $this->faker->lastName(),
            'adresse' => $this->faker->streetAddress(),
            'ville' => $ville,
            'quartier' => $quartier,
            'telephone' => $this->faker->regexify('9[0-9]{7}'),
            'email' => $this->faker->unique()->companyEmail(),
            'latitude' => $this->faker->latitude(6.0, 6.3),
            'longitude' => $this->faker->longitude(1.0, 1.4),
            'heure_ouverture' => '08:00:00',
            'heure_fermeture' => '20:00:00',
            'est_actif' => $this->faker->boolean(90), // 90% de chance d'être actif
        ];
    }
}
