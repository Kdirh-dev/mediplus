<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Stock;
use App\Models\Pharmacie;
use App\Models\Medicament;

class StockSeeder extends Seeder
{
    public function run(): void
    {
        $pharmacies = Pharmacie::all();
        $medicaments = Medicament::all();

        foreach ($pharmacies as $pharmacie) {
            foreach ($medicaments as $medicament) {
                // 80% de chance d'avoir le médicament en stock
                if (rand(1, 100) <= 80) {
                    Stock::create([
                        'pharmacie_id' => $pharmacie->id,
                        'medicament_id' => $medicament->id,
                        'quantite' => rand(0, 50),
                        'prix_vente' => rand(500, 5000),
                        'date_expiration' => now()->addMonths(rand(6, 36)),
                        'seuil_alerte' => 10,
                    ]);
                }
            }
        }
    }
}
