<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            MedicamentSeeder::class,
            PharmacieSeeder::class,
            UserSeeder::class,
            StockSeeder::class,
            GardeSeeder::class,
        ]);
    }
}
