<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pharmacie;

class PharmacieSeeder extends Seeder
{
    public function run(): void
    {
        $pharmacies = [
            [
                'nom' => 'Pharmacie du Centenaire',
                'adresse' => 'Rue du Commerce',
                'ville' => 'Lomé',
                'quartier' => 'Tokoin',
                'telephone' => '90000001',
                'email' => 'centenaire@medipharm.tg',
                'latitude' => '6.1263',
                'longitude' => '1.2209',
                'heure_ouverture' => '07:30:00',
                'heure_fermeture' => '21:00:00',
                'est_actif' => true,
            ],
            [
                'nom' => 'Pharmacie Saint Joseph',
                'adresse' => 'Avenue de la Paix',
                'ville' => 'Lomé',
                'quartier' => 'Bè',
                'telephone' => '90000002',
                'email' => 'stjoseph@medipharm.tg',
                'latitude' => '6.1305',
                'longitude' => '1.2123',
                'heure_ouverture' => '08:00:00',
                'heure_fermeture' => '20:00:00',
                'est_actif' => true,
            ],
            [
                'nom' => 'Pharmacie de la Concorde',
                'adresse' => 'Boulevard du Mono',
                'ville' => 'Kpalimé',
                'quartier' => 'Centre-ville',
                'telephone' => '90000003',
                'email' => 'concorde@medipharm.tg',
                'latitude' => '6.9000',
                'longitude' => '0.6300',
                'heure_ouverture' => '08:00:00',
                'heure_fermeture' => '19:00:00',
                'est_actif' => true,
            ],
            [
                'nom' => 'Pharmacie du Nord',
                'adresse' => 'Avenue des Martyrs',
                'ville' => 'Kara',
                'quartier' => 'Kara-Centre',
                'telephone' => '90000004',
                'email' => 'nord@medipharm.tg',
                'latitude' => '9.5513',
                'longitude' => '1.1866',
                'heure_ouverture' => '07:00:00',
                'heure_fermeture' => '20:00:00',
                'est_actif' => true,
            ],
        ];

        foreach ($pharmacies as $pharmacie) {
            Pharmacie::create($pharmacie);
        }

        // Créer 6 pharmacies supplémentaires avec la factory
        Pharmacie::factory()->count(6)->create();
    }
}
