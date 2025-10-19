<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Garde;
use App\Models\Pharmacie;

class GardeSeeder extends Seeder
{
    public function run(): void
    {
        $pharmacies = Pharmacie::all();

        foreach ($pharmacies as $index => $pharmacie) {
            // Une pharmacie sur 3 est de garde cette semaine
            if ($index % 3 === 0) {
                Garde::create([
                    'pharmacie_id' => $pharmacie->id,
                    'date_debut' => now()->startOfWeek(),
                    'date_fin' => now()->endOfWeek(),
                    'notes' => 'Garde de semaine',
                    'est_active' => true,
                ]);
            }
        }
    }
}
